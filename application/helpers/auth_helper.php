<?php
defined('BASEPATH') or exit('No direct script access allowed');

function is_logged_in()
{
    $ci = get_instance();
    if (!$ci->session->userdata('id_admin') && !$ci->session->userdata('id_member') && !$ci->session->userdata('id_dinas')
        && !hx_remember_restore()) {
        redirect('Blocked');
    }
}

/**
 * Cek akses menu berdasar segmen URL (Admin/<Controller>). Superadmin (role_id 1) lolos semua.
 * Role lain: harus ada baris tab_access (access=1) pada menu dengan url_menu cocok.
 * Segmen tak terdaftar di tab_menu dianggap bebas (mis. endpoint pendukung).
 */
function check_role_access()
{
    $ci = get_instance();
    $role = (int) $ci->session->userdata('role_id');
    if ($role === 1) {
        return;
    }
    $url = $ci->uri->segment(1) . '/' . $ci->uri->segment(2);
    $menu = $ci->db->get_where('tab_menu', ['url_menu' => $url])->row_array();
    if (!$menu || $url === 'Admin/Panel') {
        return;
    }
    $ok = $ci->db->where(['role_id' => $role, 'menu_access' => $menu['id_menu'], 'access' => 1])->count_all_results('tab_access');
    if (!$ok) {
        redirect('Blocked');
    }
}

function check_role($role)
{
    $ci = get_instance();
    if ($ci->session->userdata('role') != $role) {
        redirect('Blocked'); 
    }
}
/* ================= Sesi admin & "Ingat saya" =================
 * Cookie remember stateless: base64url(payload).hmac(payload|hash password, secret|remember).
 * Otomatis batal bila password berubah; domain HMAC berbeda dari token reset agar tidak bisa saling dipakai.
 */
const HX_REMEMBER_COOKIE = 'hseo_remember';
const HX_REMEMBER_TTL = 2592000; // 30 hari

function hx_auth_secret()
{
    $s = (string) getenv('HSEO_RESET_SECRET');
    if ($s === '') {
        $ci = get_instance();
        $ci->config->load('hseo_secret', TRUE, TRUE);
        $s = (string) $ci->config->item('reset_secret', 'hseo_secret');
    }
    return strlen($s) >= 32 ? $s : '';
}

function hx_b64($s) { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }
function hx_unb64($s) { return base64_decode(strtr($s, '-_', '+/')); }

/** Set data sesi admin + regenerasi ID sesi (cegah session fixation). */
function hx_auth_start_session($id, $username, $nama, $foto, $roleId = 1)
{
    $ci = get_instance();
    $ci->session->sess_regenerate(TRUE);
    $ci->session->set_userdata([
        'id_admin'  => $id,
        'role_id'   => (int) $roleId,
        'username'  => $username,
        'nama'      => $nama,
        'foto'      => $foto,
        'role'      => 'admin',
        'logged_in' => TRUE
    ]);
}

function hx_remember_issue($tipe, $id, $passwordHash)
{
    $secret = hx_auth_secret();
    if ($secret === '') {
        return false;
    }
    $exp = time() + HX_REMEMBER_TTL;
    $payload = hx_b64(json_encode(['k' => $tipe, 'i' => (int) $id, 'e' => $exp]));
    $sig = hx_b64(hash_hmac('sha256', $payload . '|' . $passwordHash, $secret . '|remember', true));
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    return setcookie(HX_REMEMBER_COOKIE, $payload . '.' . $sig, [
        'expires' => $exp, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax',
    ]);
}

function hx_remember_clear()
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    setcookie(HX_REMEMBER_COOKIE, '', ['expires' => time() - 3600, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    unset($_COOKIE[HX_REMEMBER_COOKIE]);
}

/** Pulihkan sesi admin dari cookie remember. @return bool */
function hx_remember_restore()
{
    $token = isset($_COOKIE[HX_REMEMBER_COOKIE]) ? (string) $_COOKIE[HX_REMEMBER_COOKIE] : '';
    $secret = hx_auth_secret();
    if ($token === '' || $secret === '' || !preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/', $token)) {
        return false;
    }
    list($payload, $sig) = explode('.', $token, 2);
    $d = json_decode((string) hx_unb64($payload), true);
    if (!is_array($d) || empty($d['k']) || empty($d['i']) || empty($d['e']) || (int) $d['e'] < time()) {
        hx_remember_clear();
        return false;
    }
    $ci = get_instance();
    if ($d['k'] === 'user') {
        $row = $ci->db->where('id_user', (int) $d['i'])->get('tab_user')->row_array();
        $ok = $row && ((int) $row['role_id'] === 1
            || $ci->db->where(['role_id' => (int) $row['role_id'], 'access' => 1])->count_all_results('tab_access') > 0);
        $akun = $ok ? [$row['id_user'], $row['username'], $row['nama'], $row['foto'], (int) $row['role_id'], $row['password']] : null;
    } else {
        $akun = null;
    }
    $expect = $akun ? hx_b64(hash_hmac('sha256', $payload . '|' . $akun[5], $secret . '|remember', true)) : '';
    if (!$akun || !hash_equals($expect, $sig)) {
        hx_remember_clear();
        return false;
    }
    hx_auth_start_session($akun[0], $akun[1], $akun[2], $akun[3], $akun[4]);
    return true;
}

/* ================= Token bertanda tangan & rate limit (dipakai portal peserta) =================
 * Token: base64url(json payload + e=expiry).hmac(payload|bindKey, secret|domain).
 * bindKey = hash password saat ini -> token otomatis mati setelah password berubah.
 * domain membedakan pemakaian (remember vs reset) agar token tidak bisa dipakai silang.
 */
function hx_token_make(array $data, $ttl, $bindKey, $domain)
{
    $secret = hx_auth_secret();
    if ($secret === '') {
        return '';
    }
    $data['e'] = time() + (int) $ttl;
    $payload = hx_b64(json_encode($data));
    return $payload . '.' . hx_b64(hash_hmac('sha256', $payload . '|' . $bindKey, $secret . '|' . $domain, true));
}

/** Decode payload token (format + kedaluwarsa saja, BELUM verifikasi tanda tangan). @return array|null */
function hx_token_payload($token)
{
    if (!is_string($token) || strlen($token) > 512 || !preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/', $token)) {
        return null;
    }
    $d = json_decode((string) hx_unb64(explode('.', $token, 2)[0]), true);
    return is_array($d) && !empty($d['e']) && (int) $d['e'] >= time() ? $d : null;
}

function hx_token_verify($token, $bindKey, $domain)
{
    $secret = hx_auth_secret();
    if ($secret === '' || !hx_token_payload($token)) {
        return false;
    }
    list($payload, $sig) = explode('.', $token, 2);
    return hash_equals(hx_b64(hash_hmac('sha256', $payload . '|' . $bindKey, $secret . '|' . $domain, true)), $sig);
}

/** Rate limit berbasis file cache (tidak bisa di-bypass dengan membuang cookie sesi). */
function hx_rate_blocked($kunci, $max)
{
    $ci = get_instance();
    $ci->load->driver('cache', ['adapter' => 'file']);
    return (int) $ci->cache->get('hx_rl_' . hash('sha256', $kunci)) >= $max;
}

function hx_rate_hit($kunci, $window)
{
    $ci = get_instance();
    $ci->load->driver('cache', ['adapter' => 'file']);
    $k = 'hx_rl_' . hash('sha256', $kunci);
    $ci->cache->save($k, (int) $ci->cache->get($k) + 1, (int) $window);
}

function hx_rate_reset($kunci)
{
    $ci = get_instance();
    $ci->load->driver('cache', ['adapter' => 'file']);
    $ci->cache->delete('hx_rl_' . hash('sha256', $kunci));
}

/** URL tepercaya untuk tautan email (base_url() berasal dari Host header yang bisa dipalsukan). */
function hx_app_url($path)
{
    $u = (string) getenv('HSEO_APP_URL');
    if ($u === '') {
        $ci = get_instance();
        $ci->config->load('hseo_secret', TRUE, TRUE);
        $u = (string) $ci->config->item('app_url', 'hseo_secret');
    }
    if ($u === '' || !filter_var($u, FILTER_VALIDATE_URL)) {
        log_message('error', 'HSEO_APP_URL/app_url belum diset, tautan email memakai Host header.');
        return base_url($path);
    }
    return rtrim($u, '/') . '/' . ltrim($path, '/');
}

function hx_set_cookie($name, $value, $expires)
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    setcookie($name, $value, ['expires' => $expires, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    if ($expires < time()) {
        unset($_COOKIE[$name]);
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

function is_logged_in()
{
    $ci = get_instance();
    if (!$ci->session->userdata('id_admin') && !$ci->session->userdata('id_member') && !$ci->session->userdata('id_dinas')) {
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
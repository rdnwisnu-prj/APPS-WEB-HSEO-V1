<?php
defined('BASEPATH') or exit('No direct script access allowed');
// Email keluar (akun peserta). Isi lewat environment variable agar kredensial tidak masuk repo:
// HSEO_SMTP_HOST, HSEO_SMTP_USER, HSEO_SMTP_PASS, HSEO_SMTP_PORT, HSEO_SMTP_CRYPTO (ssl|tls)
$smtp = getenv('HSEO_SMTP_HOST');
$config['protocol'] = $smtp ? 'smtp' : 'mail';
if ($smtp) {
    $config['smtp_host'] = ($c = getenv('HSEO_SMTP_CRYPTO')) ? $c . '://' . $smtp : $smtp;
    $config['smtp_user'] = (string) getenv('HSEO_SMTP_USER');
    $config['smtp_pass'] = (string) getenv('HSEO_SMTP_PASS');
    $config['smtp_port'] = (int) (getenv('HSEO_SMTP_PORT') ?: 587);
}
$config['mailtype'] = 'html';
$config['charset'] = 'utf-8';
$config['newline'] = "\r\n";
$config['crlf'] = "\r\n";

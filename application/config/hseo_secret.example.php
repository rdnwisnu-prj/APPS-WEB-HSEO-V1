<?php
defined('BASEPATH') or exit('No direct script access allowed');
// Salin menjadi hseo_secret.php lalu isi dengan nilai acak, mis.: php7.4 -r 'echo bin2hex(random_bytes(32));'
// Atau set environment variable HSEO_RESET_SECRET (diprioritaskan).
$config['reset_secret'] = '';

// URL publik aplikasi untuk tautan di email reset (cegah reset-link poisoning via header Host).
// Atau set environment variable HSEO_APP_URL. Contoh: 'https://hseo.example.com/'
$config['app_url'] = '';

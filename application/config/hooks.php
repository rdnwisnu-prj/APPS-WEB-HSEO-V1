<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/userguide3/general/hooks.html
|
*/

// Kirim daftar kategori training ke semua view agar menu navbar terisi di setiap halaman.
$hook['post_controller_constructor'][] = array(
    'class'    => 'MenuTrainingHook',
    'function' => 'shareKategori',
    'filename' => 'MenuTrainingHook.php',
    'filepath' => 'hooks',
);

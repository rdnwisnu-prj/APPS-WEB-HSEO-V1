<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


$route['Admin/Foto/(:any)/store'] = 'Admin/Foto/store/$1';

// Halaman publik training (kategori didaftar sebelum (:any))
$route['training'] = 'Training/index';
$route['program/(:any)'] = 'Training/program/$1';
$route['akun'] = 'Akun/index';
$route['akun/masuk'] = 'Akun/masuk';
$route['akun/keluar'] = 'Akun/keluar';
$route['akun/([a-z]+)/(.+)'] = 'Akun/$1/$2';
$route['akun/([a-z]+)'] = 'Akun/$1';
$route['training/kategori/(:any)'] = 'Training/kategori/$1';
$route['training/(:any)'] = 'Training/detail/$1';
$route['jadwal'] = 'Jadwal/index';
$route['daftar'] = 'Daftar/index';
$route['daftar/submit'] = 'Daftar/submit';
$route['daftar/sukses/(:any)'] = 'Daftar/sukses/$1';
$route['tentang-kami'] = 'About/index';
$route['kontak'] = 'Kontak/index';


// $route['Admin/Galeri/(:any)/editsubmenu/(:num)'] = 'Admin/Galeri/editsubmenu/$1/$2';
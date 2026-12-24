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
$route['default_controller'] = 'SmartSiram/akun_lokal';
$route['dashboard'] = 'SmartSiram/dashboard';
$route['akun_lokal'] = 'SmartSiram/akun_lokal';
$route['login'] = 'Auth/login';
$route['daftar'] = 'Auth/daftar';
$route['logout'] = 'Auth/logout';
$route['auth/login'] = 'Auth/login';
$route['auth/daftar'] = 'Auth/daftar';
$route['auth/guest'] = 'Auth/guest';
$route['auth/logout'] = 'Auth/logout';
$route['auth/guest_trial_expired'] = 'Auth/guest_trial_expired';
$route['tanaman'] = 'Tanaman/index';
$route['tanaman/tambah'] = 'Tanaman/tambah';
$route['tanaman/edit/(:num)'] = 'Tanaman/edit/$1';
$route['tanaman/hapus/(:num)'] = 'Tanaman/hapus/$1';
$route['area_tanaman'] = 'AreaTanaman/index';
$route['areatanaman'] = 'AreaTanaman/index';
$route['areatanaman/tambah'] = 'AreaTanaman/tambah';
$route['areatanaman/edit/(:num)'] = 'AreaTanaman/edit/$1';
$route['areatanaman/hapus/(:num)'] = 'AreaTanaman/hapus/$1';
$route['sistem-waktu'] = 'SistemWaktu/index';
$route['sistemwaktu'] = 'SistemWaktu/index';
$route['sistemwaktu/tambah'] = 'SistemWaktu/tambah';
$route['sistemwaktu/edit/(:num)'] = 'SistemWaktu/edit/$1';
$route['sistemwaktu/hapus/(:num)'] = 'SistemWaktu/hapus/$1';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

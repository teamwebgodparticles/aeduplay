<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['admin'] = 'admin/index';

$route['default_controller'] = 'welcome';
$route['(:any)'] = 'welcome/$1';
$route['welcome/assets/img/logo.png'] = 'redirect_handler/logo_redirect';


$route['404_override'] = '';
$route['translate_uri_dashes'] = true;
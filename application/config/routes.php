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

$route['default_controller'] = 'auth';
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';


// Admin Routes
$route['admin'] = 'admin/index';
$route['admin/epaper_edit'] = 'admin/epaper_edit';
$route['admin/epaper_list'] = 'admin/epaper_list';

$route['admin/approvals'] = 'admin/approvals';
$route['admin/edit_news/(:num)'] = 'admin/edit_news/$1';
$route['admin/approve_news/(:num)'] = 'admin/approve_news/$1';

$route['admin/add_reporter'] = 'admin/add_reporter';
$route['admin/export_pdf/(:num)'] = 'admin/export_pdf/$1';

// Reporter Routes
$route['reporter'] = 'reporter/index';
$route['reporter/add_news'] = 'reporter/create';
$route['reporter/my_news'] = 'reporter/my_news';
$route['reporter/save_news'] = 'reporter/save_news';

$route['reporter/edit_news/(:num)'] = 'reporter/edit_news/$1';
$route['reporter/delete_news/(:num)'] = 'reporter/delete_news/$1';
$route['reporter/profile'] = 'reporter/profile';



// API Routes
$route['api/get_news/(:num)'] = 'api/get_news/$1';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Add these routes in your routes.php
$route['admin/get_cities_by_state'] = 'admin/get_cities_by_state';
$route['admin/apply_planner_filters'] = 'admin/apply_planner_filters';
$route['admin/save_modal_news'] = 'admin/save_modal_news';
$route['admin/get_reporters_dropdown'] = 'admin/get_reporters_dropdown';

//editor
$route['editor'] = 'editor/index';
$route['editor/load_theme'] = 'editor/load_theme';
// $route['editor/save_draft'] = 'editor/save_draft';
$route['editor/export'] = 'editor/export';
$route['editor/ajax_get_editor'] = 'editor/ajax_get_editor';
$route['editor/update_status'] = 'editor/update_status';
$route['editor/delete_editor'] = 'editor/delete_editor';
$route['editor/get_categories'] = 'editor/get_categories';
$route['editor/header/t_header_5.php'] = 'editor/t_header_5';
$route['editor/header/t_header_5'] = 'editor/t_header_5';

$route['editor/header/t_header_6.php'] = 'editor/t_header_6';
$route['editor/header/t_header_6'] = 'editor/t_header_6';
$route['editor/header/t_header_7'] = 'editor/t_header_7';
$route['editor/header/t_header_8'] = 'editor/t_header_8';
$route['editor/header/t_header_10'] = 'editor/t_header_10';
$route['editor/header/t_header_11'] = 'editor/t_header_11';
$route['editor/header/t_header_12'] = 'editor/t_header_12';
$route['editor/header/t_header_14'] = 'editor/t_header_14';
$route['editor/header/t_header_15'] = 'editor/t_header_15';
$route['editor/header/t_header_16'] = 'editor/t_header_16';
$route['editor/header/t_header_17'] = 'editor/t_header_17';
$route['editor/header/t_header_18'] = 'editor/t_header_18';
$route['editor/header/t_header_19'] = 'editor/t_header_19';
$route['editor/header/t_header_20'] = 'editor/t_header_20';
$route['editor/header/t_header_21'] = 'editor/t_header_21';
$route['editor/header/t_header_22'] = 'editor/t_header_22';

$route['editor/footer/f_footer_1'] = 'editor/f_footer_1';
$route['editor/footer/f_footer_2'] = 'editor/f_footer_2';
$route['editor/footer/f_footer_3'] = 'editor/f_footer_3';
$route['editor/footer/f_footer_4'] = 'editor/f_footer_4';
$route['editor/footer/f_footer_5'] = 'editor/f_footer_5';
$route['editor/footer/f_footer_6'] = 'editor/f_footer_6';

$route['editor/column/col_2_4_4_2'] = 'editor/col_2_4_4_2';
$route['editor/column/col_2_5_5'] = 'editor/col_2_5_5';
$route['editor/column/col_2_8_2'] = 'editor/col_2_8_2';
$route['editor/column/col_3_3_3_3'] = 'editor/col_3_3_3_3';
$route['editor/column/col_3_9'] = 'editor/col_3_9';
$route['editor/column/col_4_4_4'] = 'editor/col_4_4_4';
$route['editor/column/col_4_8'] = 'editor/col_4_8';
$route['editor/column/col_12'] = 'editor/col_12';
$route['editor/column/col_98'] = 'editor/col_98';


$route['editor/save_draft'] = 'editor/save_draft';
$route['editor/t104'] = 'editor/t104';



// Or use a wildcard for all .php files
$route['editor/header/(.+)\.php'] = 'editor/header/$1';
$route['editor/header/(:any)'] = 'editor/header/$1';

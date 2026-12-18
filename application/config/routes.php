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
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['forgotPassword'] = 'auth/forgotPassword';
$route['forgot_username'] = 'auth/forgot_username';
$route['logout'] = 'auth/logout';
$route['resetPassword/(:any)'] = 'auth/resetPassword/$1';

$route['approveDesign/(:any)/(:any)/(:any)'] = 'welcome/approveDesign/$1/$2/$3';

//Front end
$route['about'] = 'home/about';
$route['why_printadors'] = 'home/why_printadors';
$route['how_it_works'] = 'home/how_it_works';
$route['our_works'] = 'home/our_works';
$route['faq'] = 'home/faq';
$route['price'] = 'home/price';
$route['contact'] = 'home/contact';
$route['policy'] = 'home/policy';
$route['terms_conditions'] = 'home/terms_conditions';
$route['faq'] = 'home/faq';
$route['price1'] = 'home/price1';
$route['other_products'] = 'home/other_products';
$route['portfolio'] = 'home/portfolio';
$route['dtg_dtf_portfolio'] = 'home/dtg_dtf_portfolio';
$route['logo_portfolio'] = 'home/logo_portfolio';
$route['business_portfolio'] = 'home/business_portfolio';
$route['banner_portfolio'] = 'home/banner_portfolio';
$route['caricature_portfolio'] = 'home/caricature_portfolio';
$route['embroidery_portfolio'] = 'home/embroidery_portfolio';
$route['screen_portfolio'] = 'home/screen_portfolio';

$route['review'] = 'welcome/review';
$route['homepage'] = 'home/homepage';

$route['api/shopify/file-info/(:num)'] =
    'api/shopify/file_info/$1';

$route['api/shopify/order-files/(:num)'] =
    'api/shopify/order_files/$1';

$route['api/shopify/download/(:num)'] =
    'api/shopify/download/$1';


$route['shopify/connect'] = 'shopify/connect';
$route['shopify/callback'] = 'shopify/callback';
$route['shopify/disconnect'] = 'shopify/disconnect';
$route['shopify/test-connection'] = 'shopify/test_connection';

$route['shopify/create-product'] = 'shopify/create_product_from_design';

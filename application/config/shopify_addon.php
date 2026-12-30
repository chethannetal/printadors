<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| One-time "Shopify store setup" add-on, offered with Shopify subscription plans (USD).
| Used on the sign-up page (Auth::register, views/stripe_payment_data_new.php) and on the
| customer "Choose your plan" page (Customer::checkout, views/customer_v2/register_type.php).
| Set to 0 to stop offering it.
*/
$config['shopify_store_setup_fee'] = 500;

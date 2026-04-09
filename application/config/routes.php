<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller']   = 'auth';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

/* ================== CUSTOM ROUTES ================== */

// Auth
$route['auth']          = 'auth/index';
$route['auth/login']    = 'auth/login';
$route['auth/logout']   = 'auth/logout';
$route['auth/register'] = 'auth/register';
// forgot password
$route['auth/forgot-password'] = 'auth/forgot_password';
$route['auth/reset-password/(:any)'] = 'auth/reset_password/$1';

// Dashboard
$route['dashboard'] = 'dashboard/index';

// Ink routes
$route['ink'] = 'ink/index';
$route['ink/add'] = 'ink/add';
$route['ink/edit'] = 'ink/edit';
$route['ink/delete'] = 'ink/delete';
$route['ink/update_stock'] = 'ink/update_stock';
$route['ink/history'] = 'ink/history';
$route['ink/history_detail/(:num)'] = 'ink/history_detail/$1';
$route['ink/history_stats'] = 'ink/history_stats';

// Master Toner routes
$route['master/toner'] = 'master/toner';
$route['master/add_toner'] = 'master/add_toner';
$route['master/edit_toner/(:num)'] = 'master/edit_toner/$1';
$route['master/delete_toner/(:num)'] = 'master/delete_toner/$1';
$route['master/get_toner_json/(:num)'] = 'master/get_toner_json/$1';

// Price routes
$route['price'] = 'price/index';
$route['price/update_price'] = 'price/update_price';
$route['price/bulk_update'] = 'price/bulk_update';

// Printer routes
$route['printer'] = 'printer/index';
$route['printer/add'] = 'printer/add';
$route['printer/edit'] = 'printer/edit';
$route['printer/delete'] = 'printer/delete';

// Personnel routes
$route['personnel'] = 'personnel/index';
$route['personnel/add'] = 'personnel/add';
$route['personnel/edit'] = 'personnel/edit';
$route['personnel/delete'] = 'personnel/delete';

// PO Routes
$route['ink/update_by_po'] = 'ink/update_by_po';
$route['ink/get_Inks_by_printer/(:num)'] = 'ink/get_Inks_by_printer/$1';
$route['ink/po_history'] = 'ink/po_history';
$route['ink/po_detail/(:num)'] = 'ink/po_detail/$1';

// AJAX Routes 
$route['ajax/get_Inks_by_printer_type/(:any)'] = 'ajax/get_Inks_by_printer_type/$1';
$route['ajax/get_unique_printers'] = 'ajax/get_unique_printers';

// Tambahkan juga route untuk Ink controller
$route['ink/get_Inks_by_printer_type/(:any)'] = 'ink/get_Inks_by_printer_type/$1';

$route['tonerstatus'] = 'tonerstatus/index';
$route['tonerstatus/export_pdf'] = 'tonerstatus/export_pdf';
$route['tonerstatus/get_toner_data'] = 'tonerstatus/get_toner_data';

$route['tonerstatus/delete_history/(:num)'] = 'tonerstatus/delete_history/$1';

/* Monthly Verification Routes */
$route['monthly-verification'] = 'MonthlyVerification/index';
$route['monthly-verification/detail/(:num)'] = 'MonthlyVerification/detail/$1';
$route['monthly-verification/approve'] = 'MonthlyVerification/approve';
$route['monthly-verification/reject'] = 'MonthlyVerification/reject';
$route['monthly-verification/history'] = 'MonthlyVerification/history';

$route['monthly-verification/combined'] = 'MonthlyVerification/combined_verification';
$route['monthly-verification/combined/(:any)/(:any)'] = 'MonthlyVerification/combined_detail/$1/$2';

// Add after existing routes
$route['daily-verification'] = 'DailyVerification/index';
$route['daily-verification/(:any)'] = 'DailyVerification/$1';
$route['monthly-verification'] = 'MonthlyVerification/index';
$route['monthly-verification/(:any)'] = 'MonthlyVerification/$1';
$route['verification/history'] = 'Verification/history';

// ============================================
// VERIFICATION ROUTES - LENGKAP
// ============================================

$route['daily-verification'] = 'DailyVerification/index';
$route['daily-verification/detail/(:num)'] = 'DailyVerification/detail/$1';
$route['daily-verification/approve'] = 'DailyVerification/approve';
$route['daily-verification/reject'] = 'DailyVerification/reject';
$route['daily-verification/history'] = 'DailyVerification/history';
$route['daily-verification/(:any)'] = 'DailyVerification/$1';

$route['monthly-verification'] = 'MonthlyVerification/index';
$route['monthly-verification/detail/(:num)'] = 'MonthlyVerification/detail/$1';
$route['monthly-verification/approve'] = 'MonthlyVerification/approve';
$route['monthly-verification/reject'] = 'MonthlyVerification/reject';
$route['monthly-verification/history'] = 'MonthlyVerification/history';
$route['monthly-verification/(:any)'] = 'MonthlyVerification/$1';

$route['verification/history'] = 'Verification/history';
$route['verification/get_statistics'] = 'Verification/get_statistics';

<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

DEBUG - 2024-05-23 06:54:05 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 06:54:05 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:24:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 06:54:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 06:54:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:24:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:24:07 --> Total execution time: 0.0645
DEBUG - 2024-05-23 06:54:20 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 06:54:20 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:24:20 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 10:24:20 --> Severity: Warning --> Undefined variable $rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2024-05-23 10:24:20 --> Severity: Warning --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2024-05-23 06:54:20 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 06:54:20 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:24:20 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:24:20 --> Total execution time: 0.0744
DEBUG - 2024-05-23 06:55:10 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 06:55:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:25:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:25:10 --> Total execution time: 0.1117
DEBUG - 2024-05-23 06:55:17 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 06:55:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 06:55:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 06:55:17 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 255
ERROR - 2024-05-23 06:55:17 --> Severity: Warning --> Undefined property: stdClass::$project_location C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 255
DEBUG - 2024-05-23 06:55:17 --> Total execution time: 0.0693
DEBUG - 2024-05-23 06:56:11 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 06:56:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:26:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 10:26:11 --> Query error: Unknown column 'q.project_start_date' in 'field list' - Invalid query:  select j.*, q.revision, q.project_start_date, q.project_end_date, c.cust_name, q.quotation_date, quotation_code, eq.project_name, concat(em.user_name)as created_name from job_card j,  sales_quotation_master q, customer_master c, users em, enquiry_master eq where j.quot_master_id=q.quote_id and q.customer_id=c.customer_id and q.enq_master_id=eq.enquiry_id and j.created_by=em.user_id
ERROR - 2024-05-23 10:26:11 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 1865
DEBUG - 2024-05-23 06:58:09 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 06:58:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:28:09 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 10:28:09 --> Query error: Unknown column 'q.project_start_date' in 'field list' - Invalid query:  select j.*, q.revision, q.project_start_date, q.project_end_date, c.cust_name, q.quotation_date, quotation_code, eq.project_name, concat(em.user_name)as created_name from job_card j,  sales_quotation_master q, customer_master c, users em, enquiry_master eq where j.quot_master_id=q.quote_id and q.customer_id=c.customer_id and q.enq_master_id=eq.enquiry_id and j.created_by=em.user_id
DEBUG - 2024-05-23 07:04:53 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:04:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:34:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:34:53 --> Total execution time: 0.0970
DEBUG - 2024-05-23 07:04:55 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:04:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:34:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:34:55 --> Total execution time: 0.0868
DEBUG - 2024-05-23 07:05:16 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:05:16 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:35:16 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 10:35:16 --> Severity: error --> Exception: Call to undefined method Sales_model::get_feasible_enquiry_list() C:\xampp\htdocs\Catalyst\application\controllers\Sales.php 151
DEBUG - 2024-05-23 07:05:28 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:05:28 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:35:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:35:28 --> Total execution time: 0.0648
DEBUG - 2024-05-23 07:14:11 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:14:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:44:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 10:44:11 --> Severity: error --> Exception: Call to undefined method Sales_model::get_feasible_enquiry_list() C:\xampp\htdocs\Catalyst\application\controllers\Sales.php 151
DEBUG - 2024-05-23 07:18:57 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:18:57 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:48:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:48:57 --> Total execution time: 0.1294
DEBUG - 2024-05-23 07:22:32 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:22:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:52:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:52:32 --> Total execution time: 0.0780
DEBUG - 2024-05-23 07:31:31 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:31:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:01:31 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:01:31 --> Total execution time: 0.1005
DEBUG - 2024-05-23 07:32:04 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:32:04 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:02:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 11:02:04 --> Severity: Warning --> Undefined variable $enq_records C:\xampp\htdocs\Catalyst\application\views\sales\cost_sheet.php 16
ERROR - 2024-05-23 11:02:04 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\sales\cost_sheet.php 16
DEBUG - 2024-05-23 11:02:04 --> Total execution time: 0.1473
DEBUG - 2024-05-23 07:36:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:36:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:06:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> Undefined variable $enq_records C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 8
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 8
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> Undefined variable $code C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 26
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> Undefined variable $vat_percent C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 81
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> Undefined variable $vat_percent C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 85
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> Undefined variable $currency_list C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 106
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 106
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> Undefined variable $bank_details C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 157
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 157
ERROR - 2024-05-23 11:06:38 --> Severity: Warning --> Undefined variable $vat_percent C:\xampp\htdocs\Catalyst\application\views\sales\estimate_add.php 388
DEBUG - 2024-05-23 11:06:38 --> Total execution time: 0.1319
DEBUG - 2024-05-23 07:45:46 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:45:46 --> Global POST, GET and COOKIE data sanitized
ERROR - 2024-05-23 11:15:46 --> 404 Page Not Found: Sales/get_estimation
DEBUG - 2024-05-23 07:46:50 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:46:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:16:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:16:50 --> Total execution time: 0.0885
DEBUG - 2024-05-23 07:46:55 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:46:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:16:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:16:55 --> Total execution time: 0.1581
DEBUG - 2024-05-23 07:46:58 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:46:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:46:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:46:58 --> Total execution time: 0.0748
DEBUG - 2024-05-23 07:46:59 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:46:59 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:46:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:46:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:46:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:46:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:46:59 --> Total execution time: 0.0771
DEBUG - 2024-05-23 07:46:59 --> Total execution time: 0.0925
DEBUG - 2024-05-23 07:47:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:47:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:47:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:47:07 --> Total execution time: 0.0760
DEBUG - 2024-05-23 07:47:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:47:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:47:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:47:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:47:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:47:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:47:07 --> Total execution time: 0.0793
DEBUG - 2024-05-23 07:47:07 --> Total execution time: 0.0887
DEBUG - 2024-05-23 07:48:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:48:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:18:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:18:43 --> Total execution time: 0.0999
DEBUG - 2024-05-23 07:49:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:49:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:19:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:19:38 --> Total execution time: 0.1164
DEBUG - 2024-05-23 07:49:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:49:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:49:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:49:43 --> Total execution time: 0.0729
DEBUG - 2024-05-23 07:49:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:49:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:49:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:49:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 07:49:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:49:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 07:49:43 --> Total execution time: 0.0799
DEBUG - 2024-05-23 07:49:43 --> Total execution time: 0.0857
DEBUG - 2024-05-23 07:49:53 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 07:49:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:19:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:19:53 --> Total execution time: 0.1220
DEBUG - 2024-05-23 08:11:15 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:15 --> Total execution time: 0.0840
DEBUG - 2024-05-23 08:11:31 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:41:31 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:31 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:41:31 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:41:31 --> Total execution time: 0.0920
DEBUG - 2024-05-23 08:11:35 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:35 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:41:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:41:35 --> Total execution time: 0.1058
DEBUG - 2024-05-23 08:11:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:39 --> Total execution time: 0.0791
DEBUG - 2024-05-23 08:11:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:39 --> Total execution time: 0.0714
DEBUG - 2024-05-23 08:11:39 --> Total execution time: 0.0958
DEBUG - 2024-05-23 08:11:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:44 --> Total execution time: 0.0668
DEBUG - 2024-05-23 08:11:44 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:44 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:44 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:44 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:44 --> Total execution time: 0.0752
DEBUG - 2024-05-23 08:11:44 --> Total execution time: 0.0788
DEBUG - 2024-05-23 08:11:46 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:46 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:46 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:46 --> Total execution time: 0.0799
DEBUG - 2024-05-23 08:11:46 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:46 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:46 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:46 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:46 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:46 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:46 --> Total execution time: 0.0876
DEBUG - 2024-05-23 08:11:46 --> Total execution time: 0.1095
DEBUG - 2024-05-23 08:11:50 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:50 --> Total execution time: 0.0783
DEBUG - 2024-05-23 08:11:50 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:50 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:50 --> Total execution time: 0.0762
DEBUG - 2024-05-23 08:11:50 --> Total execution time: 0.0843
DEBUG - 2024-05-23 08:11:52 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:52 --> Total execution time: 0.0723
DEBUG - 2024-05-23 08:11:52 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:52 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:11:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:11:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:52 --> Total execution time: 0.0671
DEBUG - 2024-05-23 08:11:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:11:52 --> Total execution time: 0.0846
DEBUG - 2024-05-23 08:13:25 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:13:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:13:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:13:25 --> Total execution time: 0.0714
DEBUG - 2024-05-23 08:13:25 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:13:25 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:13:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:13:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:13:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:13:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:13:25 --> Total execution time: 0.0722
DEBUG - 2024-05-23 08:13:25 --> Total execution time: 0.0814
DEBUG - 2024-05-23 08:35:34 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:35:34 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:05:34 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:05:34 --> Total execution time: 0.1211
DEBUG - 2024-05-23 08:35:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:35:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:35:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:35:38 --> Total execution time: 0.0667
DEBUG - 2024-05-23 08:35:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:35:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:35:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:35:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:35:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:35:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:35:38 --> Total execution time: 0.0774
DEBUG - 2024-05-23 08:35:38 --> Total execution time: 0.0848
DEBUG - 2024-05-23 08:35:40 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:35:40 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:35:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:35:40 --> Total execution time: 0.0853
DEBUG - 2024-05-23 08:35:40 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:35:40 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:35:40 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:35:40 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:35:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:35:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:35:40 --> Total execution time: 0.0740
DEBUG - 2024-05-23 08:35:40 --> Total execution time: 0.0778
DEBUG - 2024-05-23 08:38:44 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:38:44 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:08:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:08:44 --> Total execution time: 0.1269
DEBUG - 2024-05-23 08:38:47 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:38:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:38:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:38:47 --> Total execution time: 0.0655
DEBUG - 2024-05-23 08:38:47 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:38:47 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:38:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:38:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:38:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:38:47 --> Total execution time: 0.0708
DEBUG - 2024-05-23 08:38:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:38:48 --> Total execution time: 0.1014
DEBUG - 2024-05-23 08:51:44 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:51:44 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:21:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:21:44 --> Total execution time: 0.1098
DEBUG - 2024-05-23 08:51:52 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:51:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:51:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:51:52 --> Total execution time: 0.0735
DEBUG - 2024-05-23 08:51:52 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:51:52 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:51:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:51:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:51:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:51:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:51:52 --> Total execution time: 0.0839
DEBUG - 2024-05-23 08:51:52 --> Total execution time: 0.0931
DEBUG - 2024-05-23 08:55:36 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:55:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:25:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:25:36 --> Total execution time: 0.1163
DEBUG - 2024-05-23 08:55:42 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:55:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:55:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:55:42 --> Total execution time: 0.0704
DEBUG - 2024-05-23 08:55:42 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:55:42 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:55:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:55:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:55:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:55:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:55:42 --> Total execution time: 0.0770
DEBUG - 2024-05-23 08:55:42 --> Total execution time: 0.0868
DEBUG - 2024-05-23 08:56:55 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:56:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:26:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:26:56 --> Total execution time: 0.1026
DEBUG - 2024-05-23 08:56:59 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:56:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:56:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:56:59 --> Total execution time: 0.0756
DEBUG - 2024-05-23 08:56:59 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:56:59 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:56:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:56:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:56:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:56:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:56:59 --> Total execution time: 0.0815
DEBUG - 2024-05-23 08:56:59 --> Total execution time: 0.1043
DEBUG - 2024-05-23 08:59:11 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:59:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:29:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:29:11 --> Total execution time: 0.1303
DEBUG - 2024-05-23 08:59:17 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:59:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:59:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:59:17 --> Total execution time: 0.0902
DEBUG - 2024-05-23 08:59:17 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:59:17 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 08:59:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:59:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 08:59:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:59:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 08:59:17 --> Total execution time: 0.0798
DEBUG - 2024-05-23 08:59:17 --> Total execution time: 0.0882
DEBUG - 2024-05-23 09:00:58 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:00:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:30:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:30:58 --> Total execution time: 0.1080
DEBUG - 2024-05-23 09:01:02 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:01:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:01:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:01:02 --> Total execution time: 0.0601
DEBUG - 2024-05-23 09:01:02 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:01:02 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:01:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:01:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:01:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:01:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:01:02 --> Total execution time: 0.0696
DEBUG - 2024-05-23 09:01:03 --> Total execution time: 0.0886
DEBUG - 2024-05-23 09:05:11 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:05:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:35:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:35:11 --> Total execution time: 0.1321
DEBUG - 2024-05-23 09:05:15 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:05:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:05:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:05:15 --> Total execution time: 0.0634
DEBUG - 2024-05-23 09:05:15 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:05:15 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:05:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:05:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:05:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:05:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:05:15 --> Total execution time: 0.0671
DEBUG - 2024-05-23 09:05:15 --> Total execution time: 0.0832
DEBUG - 2024-05-23 09:07:17 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:07:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:37:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:37:17 --> Total execution time: 0.1460
DEBUG - 2024-05-23 09:07:21 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:07:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:07:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:07:21 --> Total execution time: 0.0668
DEBUG - 2024-05-23 09:07:21 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:07:21 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:07:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:07:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:07:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:07:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:07:21 --> Total execution time: 0.0766
DEBUG - 2024-05-23 09:07:21 --> Total execution time: 0.0774
DEBUG - 2024-05-23 09:08:37 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:08:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:38:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:38:37 --> Total execution time: 0.1045
DEBUG - 2024-05-23 09:08:42 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:08:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:08:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:08:42 --> Total execution time: 0.0729
DEBUG - 2024-05-23 09:08:42 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:08:42 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:08:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:08:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:08:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:08:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:08:42 --> Total execution time: 0.0841
DEBUG - 2024-05-23 09:08:42 --> Total execution time: 0.0910
DEBUG - 2024-05-23 09:09:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:09:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:39:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:39:38 --> Total execution time: 0.1275
DEBUG - 2024-05-23 09:09:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:09:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:09:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:09:43 --> Total execution time: 0.0701
DEBUG - 2024-05-23 09:09:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:09:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:09:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:09:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:09:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:09:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:09:43 --> Total execution time: 0.0827
DEBUG - 2024-05-23 09:09:43 --> Total execution time: 0.0907
DEBUG - 2024-05-23 09:10:26 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:10:26 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:40:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:40:26 --> Total execution time: 0.1264
DEBUG - 2024-05-23 09:10:30 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:10:30 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:10:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:10:30 --> Total execution time: 0.0621
DEBUG - 2024-05-23 09:10:30 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:10:30 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:10:30 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:10:30 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:10:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:10:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:10:30 --> Total execution time: 0.0674
DEBUG - 2024-05-23 09:10:30 --> Total execution time: 0.0829
DEBUG - 2024-05-23 09:24:01 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:01 --> Total execution time: 0.1423
DEBUG - 2024-05-23 09:24:01 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:01 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:01 --> Total execution time: 0.0850
DEBUG - 2024-05-23 09:24:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:01 --> Total execution time: 0.1544
DEBUG - 2024-05-23 09:24:03 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:03 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:03 --> Total execution time: 0.0930
DEBUG - 2024-05-23 09:24:03 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:03 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:03 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:03 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:04 --> Total execution time: 0.0787
DEBUG - 2024-05-23 09:24:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:04 --> Total execution time: 0.1279
DEBUG - 2024-05-23 09:24:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:07 --> Total execution time: 0.0981
DEBUG - 2024-05-23 09:24:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:08 --> Total execution time: 0.0974
DEBUG - 2024-05-23 09:24:08 --> Total execution time: 0.1071
DEBUG - 2024-05-23 09:24:10 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:10 --> Total execution time: 0.1493
DEBUG - 2024-05-23 09:24:10 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:10 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:11 --> Total execution time: 0.1012
DEBUG - 2024-05-23 09:24:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:11 --> Total execution time: 0.1309
DEBUG - 2024-05-23 09:24:12 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:12 --> Total execution time: 0.1151
DEBUG - 2024-05-23 09:24:12 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:12 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:13 --> Total execution time: 0.0903
DEBUG - 2024-05-23 09:24:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:13 --> Total execution time: 0.1333
DEBUG - 2024-05-23 09:24:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:45 --> Total execution time: 0.1400
DEBUG - 2024-05-23 09:24:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:24:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:24:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:24:45 --> Total execution time: 0.1771
DEBUG - 2024-05-23 09:24:45 --> Total execution time: 0.2058
DEBUG - 2024-05-23 09:26:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:26:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:56:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:56:08 --> Total execution time: 0.3214
DEBUG - 2024-05-23 09:26:13 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:26:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:26:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 09:26:13 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 277
ERROR - 2024-05-23 09:26:13 --> Severity: Warning --> Undefined property: stdClass::$project_location C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 277
DEBUG - 2024-05-23 09:26:13 --> Total execution time: 0.1206
DEBUG - 2024-05-23 09:29:29 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:29:29 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:59:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:59:29 --> Total execution time: 0.2015
DEBUG - 2024-05-23 09:29:33 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:29:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:59:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:59:33 --> Total execution time: 0.1513
DEBUG - 2024-05-23 09:29:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:29:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:59:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:59:39 --> Total execution time: 0.2529
DEBUG - 2024-05-23 09:29:57 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:29:57 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:59:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:59:57 --> Total execution time: 0.1577
DEBUG - 2024-05-23 09:30:02 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:30:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:30:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:30:02 --> Total execution time: 0.0959
DEBUG - 2024-05-23 09:30:02 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:30:02 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:30:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:30:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 09:30:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:30:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:30:02 --> Total execution time: 0.1198
DEBUG - 2024-05-23 09:30:02 --> Total execution time: 0.1249
DEBUG - 2024-05-23 09:30:10 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:30:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:00:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:00:10 --> Total execution time: 0.1296
DEBUG - 2024-05-23 09:30:42 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:30:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:00:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:00:42 --> Total execution time: 0.1532
DEBUG - 2024-05-23 09:30:46 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:30:46 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:00:46 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:00:46 --> Total execution time: 0.1296
DEBUG - 2024-05-23 09:30:55 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:30:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:00:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 09:31:44 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 09:31:44 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:01:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:01:44 --> Total execution time: 0.1518
DEBUG - 2024-05-23 10:13:47 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:13:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:43:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:43:47 --> Total execution time: 0.1727
DEBUG - 2024-05-23 10:14:00 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:00 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:44:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:44:00 --> Total execution time: 0.1147
DEBUG - 2024-05-23 10:14:10 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:44:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:14:10 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:44:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:44:10 --> Total execution time: 0.1226
DEBUG - 2024-05-23 10:14:18 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:18 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:44:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:44:18 --> Total execution time: 0.1353
DEBUG - 2024-05-23 10:14:22 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:22 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:14:22 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 10:14:22 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 277
ERROR - 2024-05-23 10:14:22 --> Severity: Warning --> Undefined property: stdClass::$project_location C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 277
DEBUG - 2024-05-23 10:14:22 --> Total execution time: 0.0944
DEBUG - 2024-05-23 10:14:52 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 13:44:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 13:44:52 --> Total execution time: 0.1446
DEBUG - 2024-05-23 10:14:56 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:56 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:14:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:14:56 --> Total execution time: 0.0830
DEBUG - 2024-05-23 10:14:56 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:56 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:14:56 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:14:56 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 10:14:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:14:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:14:56 --> Total execution time: 0.1165
DEBUG - 2024-05-23 10:14:56 --> Total execution time: 0.1283
DEBUG - 2024-05-23 10:45:34 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:45:34 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:15:34 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:15:34 --> Total execution time: 0.1443
DEBUG - 2024-05-23 10:45:41 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:45:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:15:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:15:42 --> Total execution time: 0.1623
DEBUG - 2024-05-23 10:45:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:45:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:15:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:15:45 --> Query error: Table 'catalyst_erp.sales_estimation_master' doesn't exist - Invalid query: select max(substr(quotation_code,9))as count from sales_estimation_master where quotation_code like '%CAC/EST/%'
ERROR - 2024-05-23 14:15:45 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Setup_model.php 7
DEBUG - 2024-05-23 10:45:49 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:45:49 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:15:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:15:49 --> Total execution time: 0.1322
DEBUG - 2024-05-23 10:45:53 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:45:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:15:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:15:53 --> Query error: Table 'catalyst_erp.sales_estimation_master' doesn't exist - Invalid query: select max(substr(quotation_code,9))as count from sales_estimation_master where quotation_code like '%CAC/EST/%'
ERROR - 2024-05-23 14:15:53 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Setup_model.php 7
DEBUG - 2024-05-23 10:46:08 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:46:08 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:16:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:16:08 --> Total execution time: 0.1312
DEBUG - 2024-05-23 10:46:58 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:46:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:16:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:47:02 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:17:02 --> Total execution time: 0.1222
DEBUG - 2024-05-23 10:47:06 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:06 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:17:06 --> Query error: Table 'catalyst_erp.sales_estimation_master' doesn't exist - Invalid query: select max(substr(quotation_code,9))as count from sales_estimation_master where quotation_code like '%CAC/EST/%'
DEBUG - 2024-05-23 10:47:15 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:47:19 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:19 --> No URI present. Default controller set.
DEBUG - 2024-05-23 10:47:19 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:19 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:17:19 --> Total execution time: 0.1031
DEBUG - 2024-05-23 10:47:27 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:27 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:27 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:17:27 --> Severity: Warning --> Undefined variable $rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2024-05-23 14:17:27 --> Severity: Warning --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2024-05-23 10:47:27 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:27 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:27 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:17:27 --> Total execution time: 0.1007
DEBUG - 2024-05-23 10:47:33 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:17:33 --> Total execution time: 0.2106
DEBUG - 2024-05-23 10:47:36 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:17:36 --> Query error: Table 'catalyst_erp.sales_estimation_master' doesn't exist - Invalid query: select max(substr(quotation_code,9))as count from sales_estimation_master where quotation_code like '%CAC/EST/%'
DEBUG - 2024-05-23 10:47:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:17:39 --> Total execution time: 0.1221
DEBUG - 2024-05-23 10:47:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 10:47:51 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:51 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:17:52 --> Total execution time: 0.1779
DEBUG - 2024-05-23 10:47:55 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:17:55 --> Query error: Table 'catalyst_erp.sales_estimation_master' doesn't exist - Invalid query: select max(substr(quotation_code,9))as count from sales_estimation_master where quotation_code like '%CAC/EST/%'
ERROR - 2024-05-23 14:17:55 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Setup_model.php 7
DEBUG - 2024-05-23 10:47:57 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:47:57 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:17:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:17:57 --> Total execution time: 0.1995
DEBUG - 2024-05-23 10:48:00 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:48:00 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:18:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:18:01 --> Total execution time: 0.1200
DEBUG - 2024-05-23 10:48:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:48:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:18:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:18:07 --> Total execution time: 0.1348
DEBUG - 2024-05-23 10:48:11 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:48:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:18:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:18:11 --> Query error: Table 'catalyst_erp.sales_estimation_master' doesn't exist - Invalid query: select max(substr(quotation_code,9))as count from sales_estimation_master where quotation_code like '%CAC/EST/%'
ERROR - 2024-05-23 14:18:11 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Setup_model.php 7
DEBUG - 2024-05-23 10:48:33 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 10:48:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:18:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:18:33 --> Query error: Table 'catalyst_erp.sales_estimation_master' doesn't exist - Invalid query: select max(substr(quotation_code,9))as count from sales_estimation_master where quotation_code like '%CAC/EST/%'
DEBUG - 2024-05-23 11:29:06 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:29:06 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:59:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:40:57 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:40:57 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:10:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:42:32 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:42:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:12:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:42:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:42:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:12:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:12:43 --> Total execution time: 0.1033
DEBUG - 2024-05-23 11:45:51 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:45:51 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:15:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:15:51 --> Total execution time: 0.1124
DEBUG - 2024-05-23 11:45:54 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:45:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:15:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:15:55 --> Query error: Unknown column 'estimation_code' in 'field list' - Invalid query: select max(substr(estimation_code,9))as count from sales_estimation_master where estimation_code like '%CAC/EST/%'
ERROR - 2024-05-23 15:15:55 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Setup_model.php 8
DEBUG - 2024-05-23 11:45:57 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:45:57 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:15:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:15:57 --> Total execution time: 0.1046
DEBUG - 2024-05-23 11:45:59 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:45:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:15:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:16:00 --> Total execution time: 0.0941
DEBUG - 2024-05-23 11:46:02 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:46:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:16:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:16:02 --> Query error: Unknown column 'estimation_code' in 'field list' - Invalid query: select max(substr(estimation_code,9))as count from sales_estimation_master where estimation_code like '%CAC/EST/%'
ERROR - 2024-05-23 15:16:02 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Setup_model.php 8
DEBUG - 2024-05-23 11:46:07 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:46:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:16:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:16:07 --> Total execution time: 0.0943
DEBUG - 2024-05-23 11:46:09 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:46:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:16:09 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:16:09 --> Total execution time: 0.0940
DEBUG - 2024-05-23 11:46:12 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:46:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:16:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:16:12 --> Total execution time: 0.1036
DEBUG - 2024-05-23 11:46:15 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:46:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:16:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:16:15 --> Query error: Unknown column 'estimation_code' in 'field list' - Invalid query: select max(substr(estimation_code,9))as count from sales_estimation_master where estimation_code like '%CAC/EST/%'
ERROR - 2024-05-23 15:16:15 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Setup_model.php 8
DEBUG - 2024-05-23 11:46:26 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:46:26 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:16:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:16:26 --> Query error: Unknown column 'estimation_code' in 'field list' - Invalid query: select max(substr(estimation_code,9))as count from sales_estimation_master where estimation_code like '%CAC/EST/%'
DEBUG - 2024-05-23 11:47:42 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:47:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:17:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:48:04 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:48:04 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:18:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:18:04 --> Total execution time: 0.1120
DEBUG - 2024-05-23 11:48:09 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:48:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:48:09 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:48:09 --> Total execution time: 0.0765
DEBUG - 2024-05-23 11:48:09 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:48:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:48:09 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:48:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 11:48:09 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:48:09 --> Total execution time: 0.0695
DEBUG - 2024-05-23 11:48:09 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 11:48:09 --> Total execution time: 0.0967
DEBUG - 2024-05-23 11:48:19 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:48:19 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:18:19 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:18:19 --> Severity: Warning --> Undefined array key "dis_per" C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 826
ERROR - 2024-05-23 15:18:19 --> Severity: Warning --> Trying to access array offset on value of type null C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 826
ERROR - 2024-05-23 15:18:19 --> Severity: Warning --> Undefined array key "dis_val" C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 827
ERROR - 2024-05-23 15:18:19 --> Severity: Warning --> Trying to access array offset on value of type null C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 827
ERROR - 2024-05-23 15:18:19 --> Query error: Column 'dis_per' cannot be null - Invalid query: INSERT INTO `sales_quotation_transaction` (`quote_master_id`, `product_id`, `manf_length`, `manf_height`, `manf_color`, `quantity`, `price`, `dis_per`, `dis_val`, `total`) VALUES (45, '5', '22', '222', 'red', '2.00', '43.00', NULL, NULL, '86')
DEBUG - 2024-05-23 15:18:19 --> Total execution time: 0.0980
DEBUG - 2024-05-23 11:50:14 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:50:14 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:20:14 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:20:14 --> Query error: Duplicate entry 'CAC/EST/0001' for key 'key1' - Invalid query: INSERT INTO `sales_quotation_master` (`quotation_code`, `quotation_date`, `revision_date`, `enq_master_id`, `customer_id`, `sub_total`, `vat_amt`, `vat_percent`, `discount_percent`, `discount`, `currency_id`, `currency_rate`, `grand_total`, `payment_term`, `delivery_term`, `validity`, `billing_addr`, `billing_city`, `billing_state`, `billing_pincode`, `billing_country`, `shipping_addr`, `shipping_city`, `shipping_state`, `shipping_pincode`, `shipping_country`, `bank_id`, `cp_name`, `cp_mobile`, `cp_email`, `sales_person`, `created_by`, `created_date`) VALUES ('CAC/EST/0001', '2024-05-23', '2024-05-23', '29', '1', '86.00', '4.51', '5.00', NULL, NULL, '1', '1.0000', '94.81', '100% Advance', 'To Site', '15 days from quotation date', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2024-05-23 15:20:14')
DEBUG - 2024-05-23 15:20:14 --> Total execution time: 0.0775
DEBUG - 2024-05-23 11:50:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 11:50:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:20:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:20:38 --> Total execution time: 0.1011
DEBUG - 2024-05-23 12:09:12 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:09:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:09:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:09:12 --> Total execution time: 0.0782
DEBUG - 2024-05-23 12:09:12 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:09:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:09:12 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:09:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:09:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:09:12 --> Total execution time: 0.0873
DEBUG - 2024-05-23 12:09:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:09:12 --> Total execution time: 0.1096
DEBUG - 2024-05-23 12:09:16 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:09:16 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:39:16 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:39:16 --> Query error: Duplicate entry 'CAC/EST/0001' for key 'key1' - Invalid query: INSERT INTO `sales_quotation_master` (`quotation_code`, `quotation_date`, `revision_date`, `enq_master_id`, `customer_id`, `sub_total`, `vat_amt`, `vat_percent`, `discount_percent`, `discount`, `currency_id`, `currency_rate`, `grand_total`, `payment_term`, `delivery_term`, `validity`, `billing_addr`, `billing_city`, `billing_state`, `billing_pincode`, `billing_country`, `shipping_addr`, `shipping_city`, `shipping_state`, `shipping_pincode`, `shipping_country`, `bank_id`, `cp_name`, `cp_mobile`, `cp_email`, `sales_person`, `created_by`, `created_date`) VALUES ('CAC/EST/0001', '2024-05-23', '2024-05-23', '20', '1', '258.00', '12.90', '5.00', NULL, NULL, '1', '1.0000', '270.90', '100% Advance', 'To Site', '15 days from quotation date', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2024-05-23 15:39:16')
DEBUG - 2024-05-23 15:39:16 --> Total execution time: 0.0769
DEBUG - 2024-05-23 12:09:23 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:09:23 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:39:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:39:23 --> Total execution time: 0.1099
DEBUG - 2024-05-23 12:10:24 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:10:24 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:10:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:10:24 --> Total execution time: 0.0667
DEBUG - 2024-05-23 12:10:24 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:10:24 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:10:24 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:10:24 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:10:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:10:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:10:24 --> Total execution time: 0.0783
DEBUG - 2024-05-23 12:10:24 --> Total execution time: 0.0871
DEBUG - 2024-05-23 12:10:28 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:10:28 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:40:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:40:28 --> Query error: Duplicate entry 'CAC/EST/0001' for key 'key1' - Invalid query: INSERT INTO `sales_quotation_master` (`quotation_code`, `quotation_date`, `revision_date`, `enq_master_id`, `customer_id`, `sub_total`, `vat_amt`, `vat_percent`, `discount_percent`, `discount`, `currency_id`, `currency_rate`, `grand_total`, `payment_term`, `delivery_term`, `validity`, `billing_addr`, `billing_city`, `billing_state`, `billing_pincode`, `billing_country`, `shipping_addr`, `shipping_city`, `shipping_state`, `shipping_pincode`, `shipping_country`, `bank_id`, `cp_name`, `cp_mobile`, `cp_email`, `sales_person`, `created_by`, `created_date`) VALUES ('CAC/EST/0001', '2024-05-23', '2024-05-23', '24', '1', '0.00', '0.00', '5.00', NULL, NULL, '1', '1.0000', '0.00', '100% Advance', 'To Site', '15 days from quotation date', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2024-05-23 15:40:28')
DEBUG - 2024-05-23 15:40:28 --> Total execution time: 0.0855
DEBUG - 2024-05-23 12:23:30 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:23:30 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:53:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:53:30 --> Total execution time: 0.1276
DEBUG - 2024-05-23 12:23:36 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:23:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:53:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:53:36 --> Total execution time: 0.1128
DEBUG - 2024-05-23 12:23:41 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:23:41 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:23:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:23:41 --> Total execution time: 0.0611
DEBUG - 2024-05-23 12:23:41 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:23:41 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:23:41 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:23:41 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 12:23:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:23:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 12:23:41 --> Total execution time: 0.0902
DEBUG - 2024-05-23 12:23:41 --> Total execution time: 0.0988
DEBUG - 2024-05-23 12:23:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:23:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:53:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:53:45 --> Query error: Unknown column 'estimation_code' in 'field list' - Invalid query: INSERT INTO `sales_estimation_master` (`estimation_code`, `estimation_date`, `revision_date`, `enq_master_id`, `customer_id`, `sub_total`, `vat_amt`, `vat_percent`, `margin_percent`, `margin`, `currency_id`, `currency_rate`, `grand_total`, `payment_term`, `delivery_term`, `validity`, `billing_addr`, `billing_city`, `billing_state`, `billing_pincode`, `billing_country`, `shipping_addr`, `shipping_city`, `shipping_state`, `shipping_pincode`, `shipping_country`, `bank_id`, `cp_name`, `cp_mobile`, `cp_email`, `sales_person`, `created_by`, `created_date`) VALUES ('CAC/EST/0001', '2024-05-23', '2024-05-23', '21', '1', '86.00', '4.30', '5.00', '0', NULL, '1', '1.0000', '90.30', '100% Advance', 'To Site', '15 days from quotation date', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2024-05-23 15:53:45')
DEBUG - 2024-05-23 12:23:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:23:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:53:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 15:53:45 --> Total execution time: 0.0925
DEBUG - 2024-05-23 12:24:49 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:24:49 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:54:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:54:49 --> Query error: Unknown column 'quotation_date' in 'order clause' - Invalid query: select e.*, c.cust_code, c.cust_name,i.enquiry_code, i.enq_date, i.client_ref, i.enq_type from sales_estimation_master  e, customer_master c,enquiry_master i  where e.customer_id=c.customer_id and e.enq_master_id=i.enquiry_id and approval=0 order by quotation_date desc, quotation_code desc
ERROR - 2024-05-23 15:54:49 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 746
DEBUG - 2024-05-23 12:25:15 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 12:25:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 15:55:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 15:55:15 --> Query error: Unknown column 'quotation_date' in 'order clause' - Invalid query: select e.*, c.cust_code, c.cust_name,i.enquiry_code, i.enq_date, i.client_ref, i.enq_type from sales_estimation_master  e, customer_master c,enquiry_master i  where e.customer_id=c.customer_id and e.enq_master_id=i.enquiry_id and approval=0 order by quotation_date desc, quotation_code desc
DEBUG - 2024-05-23 13:44:54 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 13:44:54 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:14:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 17:14:54 --> Severity: error --> Exception: syntax error, unexpected token "return" C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 746
DEBUG - 2024-05-23 13:45:26 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 13:45:26 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:15:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:15:26 --> Total execution time: 0.1532
DEBUG - 2024-05-23 13:45:36 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 13:45:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:15:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:15:36 --> Total execution time: 0.1869
DEBUG - 2024-05-23 13:46:06 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 13:46:06 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:16:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:16:06 --> Total execution time: 0.1500
DEBUG - 2024-05-23 14:02:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:02:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:32:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:32:43 --> Total execution time: 0.3756
DEBUG - 2024-05-23 14:02:47 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:02:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:32:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:32:47 --> Total execution time: 0.1816
DEBUG - 2024-05-23 14:03:18 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:03:18 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:33:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:33:18 --> Total execution time: 0.1354
DEBUG - 2024-05-23 14:06:10 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:10 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:36:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:36:11 --> Total execution time: 0.1231
DEBUG - 2024-05-23 14:06:13 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:36:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:36:13 --> Total execution time: 0.1509
DEBUG - 2024-05-23 14:06:17 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:06:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:06:17 --> Total execution time: 0.0981
DEBUG - 2024-05-23 14:06:17 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:06:17 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:06:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:06:17 --> Total execution time: 0.0986
DEBUG - 2024-05-23 14:06:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:06:17 --> Total execution time: 0.1733
DEBUG - 2024-05-23 14:06:21 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:06:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:06:21 --> Total execution time: 0.0792
DEBUG - 2024-05-23 14:06:21 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:21 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:06:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:06:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:06:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:06:21 --> Total execution time: 0.0881
DEBUG - 2024-05-23 14:06:21 --> Total execution time: 0.1118
DEBUG - 2024-05-23 14:06:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:36:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 17:36:45 --> Query error: Unknown column 'estimation_code' in 'field list' - Invalid query: INSERT INTO `sales_estimation_master` (`estimation_code`, `estimation_date`, `revision_date`, `enq_master_id`, `customer_id`, `sub_total`, `vat_amt`, `vat_percent`, `margin_percent`, `margin`, `currency_id`, `currency_rate`, `grand_total`, `payment_term`, `delivery_term`, `validity`, `billing_addr`, `billing_city`, `billing_state`, `billing_pincode`, `billing_country`, `shipping_addr`, `shipping_city`, `shipping_state`, `shipping_pincode`, `shipping_country`, `bank_id`, `cp_name`, `cp_mobile`, `cp_email`, `sales_person`, `created_by`, `created_date`) VALUES ('CAC/EST/0001', '2024-05-23', '2024-05-23', '22', '1', '45.15', '2.26', '5.00', '0', NULL, '1', '1.0000', '47.41', '100% Advance', 'To Site', '15 days from quotation date', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2024-05-23 17:36:45')
DEBUG - 2024-05-23 14:06:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:36:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:36:45 --> Total execution time: 0.1606
DEBUG - 2024-05-23 14:06:50 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:06:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:36:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:36:50 --> Total execution time: 0.1254
DEBUG - 2024-05-23 14:10:33 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:10:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:40:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:40:33 --> Total execution time: 0.2202
DEBUG - 2024-05-23 14:10:37 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:10:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:10:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:10:37 --> Total execution time: 0.0943
DEBUG - 2024-05-23 14:10:37 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:10:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:10:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:10:37 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:10:37 --> Total execution time: 0.0830
DEBUG - 2024-05-23 14:10:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:10:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:10:37 --> Total execution time: 0.1092
DEBUG - 2024-05-23 14:10:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:10:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:10:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:10:39 --> Total execution time: 0.0826
DEBUG - 2024-05-23 14:10:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:10:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:10:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:10:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:10:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:10:39 --> Total execution time: 0.0828
DEBUG - 2024-05-23 14:10:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:10:39 --> Total execution time: 0.1307
DEBUG - 2024-05-23 14:10:45 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:10:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:40:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 17:40:45 --> Query error: Unknown column 'estimation_code' in 'field list' - Invalid query: INSERT INTO `sales_estimation_master` (`estimation_code`, `estimation_date`, `revision_date`, `enq_master_id`, `customer_id`, `sub_total`, `vat_amt`, `vat_percent`, `margin_percent`, `margin`, `currency_id`, `currency_rate`, `grand_total`, `payment_term`, `delivery_term`, `validity`, `billing_addr`, `billing_city`, `billing_state`, `billing_pincode`, `billing_country`, `shipping_addr`, `shipping_city`, `shipping_state`, `shipping_pincode`, `shipping_country`, `bank_id`, `cp_name`, `cp_mobile`, `cp_email`, `sales_person`, `created_by`, `created_date`) VALUES ('CAC/EST/0001', '2024-05-23', '2024-05-23', '21', '1', '86.00', '4.30', '5.00', '0', NULL, '1', '1.0000', '90.30', '100% Advance', 'To Site', '15 days from quotation date', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2024-05-23 17:40:45')
DEBUG - 2024-05-23 14:13:34 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:13:34 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:43:34 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 17:43:34 --> Query error: Duplicate entry 'CAC/EST/0001' for key 'key1' - Invalid query: INSERT INTO `sales_estimation_master` (`estimate_code`, `estimate_date`, `revision_date`, `enq_master_id`, `customer_id`, `sub_total`, `vat_amt`, `vat_percent`, `margin_percent`, `margin`, `currency_id`, `currency_rate`, `grand_total`, `payment_term`, `delivery_term`, `validity`, `billing_addr`, `billing_city`, `billing_state`, `billing_pincode`, `billing_country`, `shipping_addr`, `shipping_city`, `shipping_state`, `shipping_pincode`, `shipping_country`, `bank_id`, `cp_name`, `cp_mobile`, `cp_email`, `sales_person`, `created_by`, `created_date`) VALUES ('CAC/EST/0001', '2024-05-23', '2024-05-23', '21', '1', '86.00', '4.30', '5.00', '0', NULL, '1', '1.0000', '90.30', '100% Advance', 'To Site', '15 days from quotation date', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2024-05-23 17:43:34')
DEBUG - 2024-05-23 17:43:34 --> Total execution time: 0.0866
DEBUG - 2024-05-23 14:20:36 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:20:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:50:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:50:36 --> Total execution time: 0.1137
DEBUG - 2024-05-23 14:20:55 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:20:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:50:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:50:55 --> Total execution time: 0.1272
DEBUG - 2024-05-23 14:20:59 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:20:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:20:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:21:00 --> Total execution time: 0.0675
DEBUG - 2024-05-23 14:21:00 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:21:00 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:21:00 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:21:00 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:21:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:21:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:21:00 --> Total execution time: 0.1003
DEBUG - 2024-05-23 14:21:00 --> Total execution time: 0.1105
DEBUG - 2024-05-23 14:21:03 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:21:03 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:51:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:22:35 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:22:35 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:52:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:52:35 --> Total execution time: 0.1012
DEBUG - 2024-05-23 14:22:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:22:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:22:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:22:39 --> Total execution time: 0.0597
DEBUG - 2024-05-23 14:22:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:22:39 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:22:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:22:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:22:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:22:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:22:40 --> Total execution time: 0.0685
DEBUG - 2024-05-23 14:22:40 --> Total execution time: 0.0872
DEBUG - 2024-05-23 14:22:43 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:22:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:52:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:24:28 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:24:28 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:54:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:54:28 --> Total execution time: 0.1051
DEBUG - 2024-05-23 14:24:32 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:24:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:24:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:24:32 --> Total execution time: 0.0646
DEBUG - 2024-05-23 14:24:32 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:24:32 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:24:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:24:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:24:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:24:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 14:24:32 --> Total execution time: 0.0769
DEBUG - 2024-05-23 14:24:32 --> Total execution time: 0.0871
DEBUG - 2024-05-23 14:24:36 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:24:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:54:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:54:36 --> Total execution time: 0.0930
DEBUG - 2024-05-23 14:25:11 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:25:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:55:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:55:11 --> Total execution time: 0.1169
DEBUG - 2024-05-23 14:25:14 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:25:14 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:55:14 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quotation_code C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 19
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quotation_date C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 21
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 28
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 44
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 45
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 47
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 48
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 50
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quotation_code C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 19
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quotation_date C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 21
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 28
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 44
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 45
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 47
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 48
ERROR - 2024-05-23 17:55:14 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 50
DEBUG - 2024-05-23 17:55:14 --> Total execution time: 0.1195
DEBUG - 2024-05-23 14:26:53 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:26:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:56:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 28
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 44
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 45
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 47
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 48
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 50
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 28
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 44
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 45
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 47
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 48
ERROR - 2024-05-23 17:56:53 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 50
DEBUG - 2024-05-23 17:56:53 --> Total execution time: 0.1537
DEBUG - 2024-05-23 14:27:27 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:27:27 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:57:27 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 44
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 45
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 47
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 48
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 50
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 44
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 45
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 47
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 48
ERROR - 2024-05-23 17:57:27 --> Severity: Warning --> Undefined property: stdClass::$quote_id C:\xampp\htdocs\Catalyst\application\views\sales\estimation_list.php 50
DEBUG - 2024-05-23 17:57:27 --> Total execution time: 0.1512
DEBUG - 2024-05-23 14:27:55 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:27:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:57:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:57:55 --> Total execution time: 0.1092
DEBUG - 2024-05-23 14:28:04 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:28:04 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:58:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:58:04 --> Total execution time: 0.1103
DEBUG - 2024-05-23 14:28:12 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:28:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:58:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:58:12 --> Total execution time: 0.1135
DEBUG - 2024-05-23 14:28:27 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:28:27 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:58:27 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:58:27 --> Total execution time: 0.1036
DEBUG - 2024-05-23 14:28:38 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:28:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:58:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:58:39 --> Total execution time: 0.1029
DEBUG - 2024-05-23 14:29:37 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:29:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:59:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:59:37 --> Total execution time: 0.2310
DEBUG - 2024-05-23 14:29:56 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:29:57 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 17:59:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 17:59:57 --> Total execution time: 0.1418
DEBUG - 2024-05-23 14:31:29 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:31:29 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:31:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:31:30 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 277
ERROR - 2024-05-23 14:31:30 --> Severity: Warning --> Undefined property: stdClass::$project_location C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 277
DEBUG - 2024-05-23 14:31:30 --> Total execution time: 0.0666
DEBUG - 2024-05-23 14:36:01 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:36:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 18:06:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 18:06:01 --> Total execution time: 0.2413
DEBUG - 2024-05-23 14:36:15 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:36:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 14:36:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 14:36:15 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 277
ERROR - 2024-05-23 14:36:15 --> Severity: Warning --> Undefined property: stdClass::$project_location C:\xampp\htdocs\Catalyst\application\controllers\Ajax.php 277
DEBUG - 2024-05-23 14:36:15 --> Total execution time: 0.1099
DEBUG - 2024-05-23 14:36:47 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:36:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 18:06:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 18:06:48 --> Total execution time: 0.1911
DEBUG - 2024-05-23 14:37:09 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:37:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 18:07:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 18:07:10 --> Total execution time: 0.1650
DEBUG - 2024-05-23 14:38:51 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:38:51 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 18:08:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 18:08:51 --> Total execution time: 0.1192
DEBUG - 2024-05-23 14:39:09 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 14:39:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 18:09:09 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 18:09:09 --> Total execution time: 0.1217
DEBUG - 2024-05-23 15:10:26 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 15:10:26 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 18:40:27 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 18:40:27 --> Total execution time: 0.1045
DEBUG - 2024-05-23 15:11:01 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 15:11:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 18:41:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 18:41:01 --> Total execution time: 0.0992
DEBUG - 2024-05-23 15:11:32 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 15:11:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 18:41:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-05-23 18:41:32 --> Total execution time: 0.1024
DEBUG - 2024-05-23 15:46:08 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 15:46:08 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 19:16:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Undefined variable $i C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 112
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Undefined variable $r C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 112
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Attempt to read property "srn" on null C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 112
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Undefined variable $i C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 113
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Undefined variable $r C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 113
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Attempt to read property "job_desc" on null C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 113
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Undefined variable $i C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 114
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Undefined variable $r C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 114
ERROR - 2024-05-23 19:16:08 --> Severity: Warning --> Attempt to read property "job_qty" on null C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 114
DEBUG - 2024-05-23 19:16:08 --> Total execution time: 0.1256
DEBUG - 2024-05-23 15:46:33 --> UTF-8 Support Enabled
DEBUG - 2024-05-23 15:46:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-05-23 19:16:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Undefined variable $i C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 112
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Undefined variable $r C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 112
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Attempt to read property "srn" on null C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 112
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Undefined variable $i C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 113
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Undefined variable $r C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 113
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Attempt to read property "job_desc" on null C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 113
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Undefined variable $i C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 114
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Undefined variable $r C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 114
ERROR - 2024-05-23 19:16:33 --> Severity: Warning --> Attempt to read property "job_qty" on null C:\xampp\htdocs\Catalyst\application\views\sales\job_card_add.php 114
DEBUG - 2024-05-23 19:16:33 --> Total execution time: 0.1423

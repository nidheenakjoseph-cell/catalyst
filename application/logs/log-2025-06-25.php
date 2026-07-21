<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

DEBUG - 2025-06-25 07:22:37 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 07:22:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 10:52:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 07:22:39 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 07:22:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 10:52:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 10:52:39 --> Total execution time: 0.0663
DEBUG - 2025-06-25 07:23:12 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 07:23:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 10:53:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 10:53:12 --> Severity: Notice --> Undefined variable: rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2025-06-25 10:53:12 --> Severity: Notice --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2025-06-25 07:23:12 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 07:23:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 10:53:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 10:53:12 --> Total execution time: 0.2623
DEBUG - 2025-06-25 07:27:35 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 07:27:35 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 10:57:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 10:57:35 --> Total execution time: 0.1294
DEBUG - 2025-06-25 07:28:52 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 07:28:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 10:58:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 10:58:52 --> Total execution time: 0.2030
DEBUG - 2025-06-25 07:41:06 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 07:41:06 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 11:11:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 11:11:06 --> Total execution time: 0.1520
DEBUG - 2025-06-25 07:43:09 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 07:43:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 11:13:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 11:13:10 --> Total execution time: 0.1440
DEBUG - 2025-06-25 08:25:35 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 08:25:35 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 11:55:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 11:55:35 --> Query error: Table 'catalyst_erp.amc_invoice_master' doesn't exist in engine - Invalid query: SELECT cm.cust_name,DATE_FORMAT(am.amc_start_date, '%Y-%m-%d') as amc_start_date,DATE_FORMAT(am.amc_end_date, '%Y-%m-%d') as amc_end_date,am.grand_total,am.project_name FROM amc_invoice_master am, customer_master cm WHERE am.customer_id = cm.customer_id and am.amc_end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 100 DAY) limit 5;
ERROR - 2025-06-25 11:55:35 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Amc_model.php 687
DEBUG - 2025-06-25 08:39:23 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 08:39:23 --> No URI present. Default controller set.
DEBUG - 2025-06-25 08:39:23 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 12:09:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 12:09:23 --> Total execution time: 0.0604
DEBUG - 2025-06-25 08:39:29 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 08:39:29 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 12:09:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 12:09:29 --> Query error: Table 'catalyst_erp.users' doesn't exist in engine - Invalid query: select * from users where email_id='admin@gmail.com' and password='admin@123' and active='0' 
ERROR - 2025-06-25 12:09:29 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Login_model.php 15
DEBUG - 2025-06-25 08:47:48 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 08:47:48 --> No URI present. Default controller set.
DEBUG - 2025-06-25 08:47:48 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 12:17:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 12:17:48 --> Total execution time: 0.0491
DEBUG - 2025-06-25 08:47:53 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 08:47:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 12:17:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 12:17:53 --> Query error: Table 'catalyst_erp.users' doesn't exist in engine - Invalid query: select * from users where email_id='admin@gmail.com' and password='admin@123' and active='0' 
ERROR - 2025-06-25 12:17:53 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Login_model.php 15
DEBUG - 2025-06-25 08:51:50 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 08:51:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 12:21:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 12:21:51 --> Total execution time: 0.1142
DEBUG - 2025-06-25 08:52:19 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 08:52:19 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 12:22:19 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 12:22:19 --> Severity: Notice --> Undefined variable: rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2025-06-25 12:22:20 --> Severity: Notice --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2025-06-25 08:52:20 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 08:52:20 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 12:22:20 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 12:22:20 --> Total execution time: 0.5167
DEBUG - 2025-06-25 11:22:13 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:22:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 14:52:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 11:22:16 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:22:16 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 14:52:16 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 14:52:16 --> Total execution time: 0.1139
DEBUG - 2025-06-25 11:22:26 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:22:26 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 14:52:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 14:52:26 --> Severity: Notice --> Undefined variable: rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2025-06-25 14:52:26 --> Severity: Notice --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2025-06-25 11:22:26 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:22:26 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 14:52:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 14:52:26 --> Total execution time: 0.1971
DEBUG - 2025-06-25 11:28:41 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:28:41 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 14:58:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 14:58:41 --> Total execution time: 0.1558
DEBUG - 2025-06-25 11:29:01 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:29:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 14:59:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 14:59:01 --> Total execution time: 0.1178
DEBUG - 2025-06-25 11:29:34 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:29:34 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 14:59:34 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 14:59:34 --> Total execution time: 0.1578
DEBUG - 2025-06-25 11:32:08 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:32:08 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 15:02:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 15:02:08 --> Total execution time: 0.1004
DEBUG - 2025-06-25 11:32:29 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:32:29 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 15:02:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 15:02:29 --> Total execution time: 0.1194
DEBUG - 2025-06-25 11:32:51 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 11:32:51 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 15:02:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 15:02:51 --> Total execution time: 0.1006
DEBUG - 2025-06-25 13:27:21 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:27:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 16:57:22 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 16:57:22 --> Total execution time: 1.5305
DEBUG - 2025-06-25 13:27:26 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:27:26 --> No URI present. Default controller set.
DEBUG - 2025-06-25 13:27:26 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 16:57:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 16:57:26 --> Total execution time: 0.1102
DEBUG - 2025-06-25 13:27:42 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:27:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 16:57:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 16:57:43 --> Severity: Notice --> Undefined variable: rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2025-06-25 16:57:43 --> Severity: Notice --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2025-06-25 13:27:43 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:27:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 16:57:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 16:57:43 --> Total execution time: 0.0912
DEBUG - 2025-06-25 13:29:35 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:29:35 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 16:59:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 16:59:35 --> Total execution time: 0.1511
DEBUG - 2025-06-25 13:29:57 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:29:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 16:59:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 16:59:59 --> Total execution time: 1.8472
DEBUG - 2025-06-25 13:30:38 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:30:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 17:00:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 17:00:38 --> Total execution time: 0.0929
DEBUG - 2025-06-25 13:30:48 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:30:48 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 17:00:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 17:00:48 --> Total execution time: 0.0969
DEBUG - 2025-06-25 13:31:33 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:31:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 17:01:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 17:01:33 --> Total execution time: 0.0897
DEBUG - 2025-06-25 13:31:56 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:31:56 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 17:01:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 17:01:56 --> Total execution time: 0.0990
DEBUG - 2025-06-25 13:51:32 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 13:51:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 17:21:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 17:21:32 --> Total execution time: 0.2263
DEBUG - 2025-06-25 18:19:44 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:19:44 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:49:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 18:19:46 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:19:46 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:49:46 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 21:49:46 --> Total execution time: 0.0662
DEBUG - 2025-06-25 18:19:53 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:19:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:49:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 21:49:53 --> Severity: Notice --> Undefined variable: rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2025-06-25 21:49:53 --> Severity: Notice --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2025-06-25 18:19:53 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:19:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:49:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 21:49:54 --> Query error: Unknown column 'enq_date' in 'where clause' - Invalid query: SELECT COUNT(*) as cnt
FROM `sales_quotation_master`
WHERE `enq_date` >= '2025-01-01'
AND `enq_type` = 3
ERROR - 2025-06-25 21:49:54 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 2869
DEBUG - 2025-06-25 18:20:27 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:20:27 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:50:27 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 21:50:27 --> Query error: Unknown column 'enq_date' in 'where clause' - Invalid query: SELECT COUNT(*) as cnt
FROM `sales_quotation_master`
WHERE `enq_date` >= '2025-01-01'
AND `enq_type` = 3
DEBUG - 2025-06-25 18:21:54 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:21:54 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:51:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 21:51:54 --> Query error: Unknown column 'enq_date' in 'where clause' - Invalid query: SELECT COUNT(*) as cnt
FROM `sales_quotation_master`
WHERE `enq_date` >= '2025-01-01'
AND `approval` = 1
ERROR - 2025-06-25 21:51:54 --> Severity: error --> Exception: Call to a member function row() on bool C:\xampp\htdocs\Catalyst\application\models\Sales_model.php 2877
DEBUG - 2025-06-25 18:22:06 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:22:06 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:52:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 21:52:06 --> Total execution time: 0.4026
DEBUG - 2025-06-25 18:22:43 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:22:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:52:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 21:52:43 --> Total execution time: 0.2827
DEBUG - 2025-06-25 18:23:23 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:23:23 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:53:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 21:53:23 --> Total execution time: 0.1716
DEBUG - 2025-06-25 18:23:25 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:23:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:53:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 21:53:25 --> Total execution time: 0.1596
DEBUG - 2025-06-25 18:25:01 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:25:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 21:55:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 21:55:01 --> Total execution time: 0.2212
DEBUG - 2025-06-25 18:33:05 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:33:05 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 22:03:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 22:03:06 --> Total execution time: 0.1839
DEBUG - 2025-06-25 18:33:07 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:33:07 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 22:03:07 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 22:03:08 --> Total execution time: 0.1492
DEBUG - 2025-06-25 18:33:25 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:33:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 22:03:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 22:03:25 --> Severity: Notice --> Array to string conversion C:\xampp\htdocs\Catalyst\application\views\dashboard_md.php 77
DEBUG - 2025-06-25 22:03:25 --> Total execution time: 0.2429
DEBUG - 2025-06-25 18:34:01 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:34:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 22:04:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 22:04:01 --> Total execution time: 0.2253
DEBUG - 2025-06-25 18:35:08 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:35:08 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 22:05:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 22:05:09 --> Severity: Notice --> Undefined index: cmp_count C:\xampp\htdocs\Catalyst\application\views\dashboard_md.php 92
DEBUG - 2025-06-25 22:05:09 --> Total execution time: 0.2244
DEBUG - 2025-06-25 18:35:18 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:35:18 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 22:05:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2025-06-25 22:05:19 --> Severity: Notice --> Undefined index: count C:\xampp\htdocs\Catalyst\application\views\dashboard_md.php 92
DEBUG - 2025-06-25 22:05:19 --> Total execution time: 0.2609
DEBUG - 2025-06-25 18:36:31 --> UTF-8 Support Enabled
DEBUG - 2025-06-25 18:36:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2025-06-25 22:06:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2025-06-25 22:06:32 --> Total execution time: 0.2595

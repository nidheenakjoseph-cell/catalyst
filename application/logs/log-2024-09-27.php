<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

DEBUG - 2024-09-27 07:11:46 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:11:46 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:41:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 07:11:48 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:11:48 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:41:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 10:41:48 --> Total execution time: 0.1694
DEBUG - 2024-09-27 07:11:51 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:11:51 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:41:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 10:41:51 --> Severity: Warning --> Undefined variable $rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2024-09-27 10:41:51 --> Severity: Warning --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2024-09-27 07:11:51 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:11:51 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:41:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 10:41:51 --> Total execution time: 0.2401
DEBUG - 2024-09-27 07:12:00 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:12:00 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:42:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 07:12:01 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:12:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:42:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 10:42:01 --> Total execution time: 0.3001
DEBUG - 2024-09-27 10:42:01 --> Total execution time: 0.2497
DEBUG - 2024-09-27 07:12:13 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:12:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:42:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 07:14:48 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:14:48 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:44:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 10:44:48 --> Severity: Warning --> Undefined variable $amc_project_list C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 65
ERROR - 2024-09-27 10:44:48 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 65
DEBUG - 2024-09-27 10:44:48 --> Total execution time: 0.1559
DEBUG - 2024-09-27 07:40:38 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:40:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:10:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:10:38 --> Severity: error --> Exception: syntax error, unexpected token ";", expecting "function" or "const" C:\xampp\htdocs\Catalyst\application\models\Amc_model.php 1142
DEBUG - 2024-09-27 07:41:23 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:41:24 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:11:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:11:24 --> Query error: Unknown table 'catalyst_erp.p' - Invalid query: SELECT i.invoice_id, i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date, c.cust_name, i.grand_total,i.project_name,p.*
				FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE i.invoice_date BETWEEN '2024-09-01' AND '2024-09-27' ORDER BY i.invoice_date DESC
DEBUG - 2024-09-27 07:42:00 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:42:00 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:12:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 11:12:00 --> Total execution time: 0.1456
DEBUG - 2024-09-27 07:42:16 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:42:16 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:12:16 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:12:16 --> Query error: Unknown table 'catalyst_erp.p' - Invalid query: SELECT i.invoice_id, i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date, c.cust_name, i.grand_total,i.project_name,p.*
				FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE i.invoice_date BETWEEN '2024-08-01' AND '2024-09-27' AND i.project_name = 'test' ORDER BY i.invoice_date DESC
DEBUG - 2024-09-27 07:42:49 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:42:49 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:12:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 07:52:31 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:52:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:22:31 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:22:31 --> Severity: Warning --> Undefined variable $amc_project_list C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 65
ERROR - 2024-09-27 11:22:31 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 65
ERROR - 2024-09-27 11:22:31 --> Severity: Warning --> Undefined property: stdClass::$ins_name C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 171
ERROR - 2024-09-27 11:22:31 --> Severity: Warning --> Undefined property: stdClass::$pay_date C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 172
ERROR - 2024-09-27 11:22:31 --> Severity: Warning --> Undefined property: stdClass::$installment_amount C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 173
DEBUG - 2024-09-27 11:22:31 --> Total execution time: 0.1695
DEBUG - 2024-09-27 07:54:02 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:54:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:24:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:24:02 --> Severity: Warning --> Undefined variable $amc_project_list C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 65
ERROR - 2024-09-27 11:24:02 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 65
DEBUG - 2024-09-27 11:24:02 --> Total execution time: 0.1451
DEBUG - 2024-09-27 07:57:18 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:57:18 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:27:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:27:18 --> Severity: Warning --> Undefined variable $amc_project_list C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 65
ERROR - 2024-09-27 11:27:18 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\amc_reports.php 65
DEBUG - 2024-09-27 11:27:18 --> Total execution time: 0.1513
DEBUG - 2024-09-27 07:57:33 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 07:57:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:27:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:27:33 --> Query error: Unknown column 'p.pay_date' in 'field list' - Invalid query: SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE p.pay_date BETWEEN '2024-08-01' AND '2024-09-27' ORDER BY i.invoice_date DESC
ERROR - 2024-09-27 11:27:33 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Amc_model.php 693
DEBUG - 2024-09-27 08:02:08 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 08:02:08 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:32:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 11:32:08 --> Total execution time: 0.1471
DEBUG - 2024-09-27 08:10:39 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 08:10:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:40:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:40:39 --> Query error: Unknown column 'p.pay_date' in 'field list' - Invalid query: SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE i.invoice_date BETWEEN '2024-07-01' AND '2024-07-31' AND i.project_name = 'test' ORDER BY i.invoice_date DESC
ERROR - 2024-09-27 11:40:39 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Amc_model.php 688
DEBUG - 2024-09-27 08:10:51 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 08:10:51 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:40:51 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 11:40:51 --> Total execution time: 0.1535
DEBUG - 2024-09-27 08:11:03 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 08:11:03 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:41:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:41:03 --> Query error: Unknown column 'p.pay_date' in 'field list' - Invalid query: SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE i.project_name = 'test' ORDER BY i.invoice_date DESC
ERROR - 2024-09-27 11:41:03 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Amc_model.php 688
DEBUG - 2024-09-27 08:11:12 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 08:11:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:41:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:41:12 --> Query error: Unknown column 'p.pay_date' in 'field list' - Invalid query: SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE i.project_name = 'test' ORDER BY i.invoice_date DESC
DEBUG - 2024-09-27 08:11:34 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 08:11:34 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:41:34 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 11:41:34 --> Total execution time: 0.1232
DEBUG - 2024-09-27 08:23:48 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 08:23:48 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 11:53:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 11:53:49 --> Query error: Unknown column 'p.pay_date' in 'field list' - Invalid query: SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE i.project_name = 'test' ORDER BY i.invoice_date DESC
DEBUG - 2024-09-27 08:30:02 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 08:30:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 12:00:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 12:00:02 --> Total execution time: 0.1492
DEBUG - 2024-09-27 09:52:30 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 09:52:30 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 09:52:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 09:52:30 --> Total execution time: 0.3691
DEBUG - 2024-09-27 09:52:41 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 09:52:41 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 09:52:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 09:52:41 --> Total execution time: 0.2136
DEBUG - 2024-09-27 09:53:47 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 09:53:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 09:53:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 09:53:47 --> Total execution time: 0.1831
DEBUG - 2024-09-27 09:55:24 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 09:55:24 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 09:55:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 09:56:35 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 09:56:35 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 09:56:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 09:56:35 --> Total execution time: 0.1336
DEBUG - 2024-09-27 10:02:31 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 10:02:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:02:31 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 10:02:31 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*, i.invoice_date, i.invoice_code, i.status as inv_status, i.invoice_type,i.received_amount, customer_name, concat(m.employee_code,' ',m.first_name,' ',m.last_name)as created_name from invoice_master i, sales_quotation_master e, customer_master c, employee_master m where i.quote_master_id=e.quot_id  and e.customer_id=c.customer_id and approval=1 and e.created_by=m.employee_id and invoice_date between '2024-08-06' and '2024-09-27'     order by quotation_date desc
DEBUG - 2024-09-27 10:05:20 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 10:05:20 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:05:20 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 10:05:20 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*, i.invoice_date, i.invoice_code, i.status as inv_status, i.invoice_type,i.received_amount, customer_name, concat(m.employee_code,' ',m.first_name,' ',m.last_name)as created_name from invoice_master i, sales_quotation_master e, customer_master c, employee_master m where i.quote_master_id=e.quot_id  and e.customer_id=c.customer_id and approval=1 and e.created_by=m.employee_id and invoice_date between '2024-08-06' and '2024-09-27'     order by quotation_date desc
ERROR - 2024-09-27 10:05:20 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 401
DEBUG - 2024-09-27 10:06:05 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 10:06:05 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:06:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 10:07:15 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 10:07:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:07:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 10:07:15 --> Total execution time: 0.1561
DEBUG - 2024-09-27 10:09:47 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 10:09:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:09:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 10:09:47 --> Total execution time: 0.1533
DEBUG - 2024-09-27 10:09:56 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 10:09:56 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 10:09:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 10:09:56 --> Total execution time: 0.5840
DEBUG - 2024-09-27 13:31:32 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:31:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:01:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 13:31:35 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:31:35 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:01:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 17:01:35 --> Total execution time: 0.1111
DEBUG - 2024-09-27 13:31:38 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:31:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:01:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-09-27 17:01:38 --> Severity: Warning --> Undefined variable $rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2024-09-27 17:01:38 --> Severity: Warning --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2024-09-27 13:31:38 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:31:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:01:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 17:01:38 --> Total execution time: 0.1826
DEBUG - 2024-09-27 13:31:50 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:31:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:01:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 17:01:50 --> Total execution time: 0.1928
DEBUG - 2024-09-27 13:31:58 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:31:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:01:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 17:01:58 --> Total execution time: 0.1856
DEBUG - 2024-09-27 13:32:05 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:32:05 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:02:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 17:02:06 --> Total execution time: 0.2210
DEBUG - 2024-09-27 13:32:31 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:32:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:02:31 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 17:02:31 --> Total execution time: 0.1652
DEBUG - 2024-09-27 13:33:16 --> UTF-8 Support Enabled
DEBUG - 2024-09-27 13:33:16 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-09-27 17:03:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-09-27 17:03:17 --> Total execution time: 0.1955

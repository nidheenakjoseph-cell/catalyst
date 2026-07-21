<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

DEBUG - 2024-11-07 06:35:09 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:35:09 --> No URI present. Default controller set.
DEBUG - 2024-11-07 06:35:09 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:05:10 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-11-07 11:05:10 --> Total execution time: 0.7682
DEBUG - 2024-11-07 06:35:30 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:35:30 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:05:31 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-11-07 11:05:31 --> Severity: Warning --> Undefined variable $rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2024-11-07 11:05:31 --> Severity: Warning --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2024-11-07 06:35:31 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:35:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:05:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-11-07 11:05:32 --> Total execution time: 0.4709
DEBUG - 2024-11-07 06:35:38 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:35:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:05:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-11-07 11:05:39 --> Total execution time: 0.6168
DEBUG - 2024-11-07 06:35:42 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:35:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:05:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-11-07 11:05:42 --> Total execution time: 0.2161
DEBUG - 2024-11-07 06:51:12 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:51:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:21:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-11-07 11:21:13 --> Severity: Warning --> Undefined property: stdClass::$enq_master_id C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 60
ERROR - 2024-11-07 11:21:13 --> Severity: Warning --> Undefined variable $currency_list C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 162
ERROR - 2024-11-07 11:21:13 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 162
ERROR - 2024-11-07 11:21:13 --> Severity: Warning --> Undefined property: stdClass::$validity C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 175
ERROR - 2024-11-07 11:21:13 --> Severity: Warning --> Undefined variable $user_records C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 255
ERROR - 2024-11-07 11:21:13 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 255
DEBUG - 2024-11-07 11:21:13 --> Total execution time: 0.6037
DEBUG - 2024-11-07 06:51:21 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:51:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:21:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-11-07 11:21:21 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '' at line 1 - Invalid query: delete from amc_invoice_transaction where invoice_id= 
ERROR - 2024-11-07 11:21:21 --> Query error: Column 'inv_master_id' cannot be null - Invalid query: INSERT INTO `amc_payment_terms` (`inv_master_id`, `ins_name`, `from_date`, `to_date`, `pay_date`, `installment_amount`) VALUES (NULL, '1st Installment', '2024-11-05', '2025-05-06', '2024-11-05', '3905.05')
ERROR - 2024-11-07 11:21:21 --> Query error: Column 'inv_master_id' cannot be null - Invalid query: INSERT INTO `amc_payment_terms` (`inv_master_id`, `ins_name`, `from_date`, `to_date`, `pay_date`, `installment_amount`) VALUES (NULL, '2nd Installment', '2025-05-07', '2025-11-06', '2025-05-07', '3905.05')
ERROR - 2024-11-07 11:21:21 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '<div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">
...' at line 2 - Invalid query: update amc_enquiry_master set order_status=2 where amc_enq_id=
<div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">

<h4>A PHP Error was encountered</h4>

<p>Severity: Warning</p>
<p>Message:  Undefined property: stdClass::$enq_master_id</p>
<p>Filename: amc/invoice_edit.php</p>
<p>Line Number: 60</p>


	<p>Backtrace:</p>
	
		
	
		
	
		
			<p style="margin-left:10px">
			File: C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php<br />
			Line: 60<br />
			Function: _error_handler			</p>

		
	
		
	
		
	
		
			<p style="margin-left:10px">
			File: C:\xampp\htdocs\Catalyst\application\views\includes\template.php<br />
			Line: 7<br />
			Function: view			</p>

		
	
		
	
		
	
		
			<p style="margin-left:10px">
			File: C:\xampp\htdocs\Catalyst\application\controllers\AMC.php<br />
			Line: 257<br />
			Function: view			</p>

		
	
		
	
		
			<p style="margin-left:10px">
			File: C:\xampp\htdocs\Catalyst\index.php<br />
			Line: 315<br />
			Function: require_once			</p>

		
	

</div>
DEBUG - 2024-11-07 06:51:52 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:51:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:21:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-11-07 06:55:37 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:55:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:25:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-11-07 06:55:42 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:55:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:25:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-11-07 11:25:43 --> Severity: Warning --> Undefined property: stdClass::$enq_master_id C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 61
ERROR - 2024-11-07 11:25:43 --> Severity: Warning --> Undefined variable $currency_list C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 163
ERROR - 2024-11-07 11:25:43 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 163
ERROR - 2024-11-07 11:25:43 --> Severity: Warning --> Undefined property: stdClass::$validity C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 176
ERROR - 2024-11-07 11:25:43 --> Severity: Warning --> Undefined variable $user_records C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 256
ERROR - 2024-11-07 11:25:43 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 256
DEBUG - 2024-11-07 11:25:43 --> Total execution time: 0.2631
DEBUG - 2024-11-07 06:56:02 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 06:56:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:26:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-11-07 11:26:02 --> Severity: Warning --> Undefined property: stdClass::$enq_master_id C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 61
ERROR - 2024-11-07 11:26:02 --> Severity: Warning --> Undefined variable $currency_list C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 163
ERROR - 2024-11-07 11:26:02 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 163
ERROR - 2024-11-07 11:26:02 --> Severity: Warning --> Undefined property: stdClass::$validity C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 176
ERROR - 2024-11-07 11:26:02 --> Severity: Warning --> Undefined variable $user_records C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 256
ERROR - 2024-11-07 11:26:02 --> Severity: Warning --> foreach() argument must be of type array|object, null given C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php 256
DEBUG - 2024-11-07 11:26:03 --> Total execution time: 0.6607
DEBUG - 2024-11-07 07:00:20 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 07:00:20 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:30:20 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-11-07 07:00:39 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 07:00:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:30:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-11-07 11:30:39 --> Query error: Unknown column 'invoice_id' in 'where clause' - Invalid query: delete from amc_invoice_transaction where invoice_id=66 
ERROR - 2024-11-07 11:30:39 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near '<div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">
...' at line 2 - Invalid query: update amc_enquiry_master set order_status=2 where amc_enq_id=
<div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">

<h4>A PHP Error was encountered</h4>

<p>Severity: Warning</p>
<p>Message:  Undefined property: stdClass::$enq_master_id</p>
<p>Filename: amc/invoice_edit.php</p>
<p>Line Number: 61</p>


	<p>Backtrace:</p>
	
		
	
		
	
		
			<p style="margin-left:10px">
			File: C:\xampp\htdocs\Catalyst\application\views\amc\invoice_edit.php<br />
			Line: 61<br />
			Function: _error_handler			</p>

		
	
		
	
		
	
		
			<p style="margin-left:10px">
			File: C:\xampp\htdocs\Catalyst\application\views\includes\template.php<br />
			Line: 7<br />
			Function: view			</p>

		
	
		
	
		
	
		
			<p style="margin-left:10px">
			File: C:\xampp\htdocs\Catalyst\application\controllers\AMC.php<br />
			Line: 257<br />
			Function: view			</p>

		
	
		
	
		
			<p style="margin-left:10px">
			File: C:\xampp\htdocs\Catalyst\index.php<br />
			Line: 315<br />
			Function: require_once			</p>

		
	

</div>
DEBUG - 2024-11-07 07:00:40 --> UTF-8 Support Enabled
DEBUG - 2024-11-07 07:00:40 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-11-07 11:30:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-11-07 11:30:40 --> Total execution time: 0.1574

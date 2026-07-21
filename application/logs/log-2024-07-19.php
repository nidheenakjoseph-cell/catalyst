<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

DEBUG - 2024-07-19 08:25:33 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:25:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 11:55:34 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 08:25:36 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:25:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 11:55:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 11:55:36 --> Total execution time: 0.1732
DEBUG - 2024-07-19 08:25:49 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:25:49 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 11:55:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 11:55:49 --> Total execution time: 0.3088
DEBUG - 2024-07-19 08:25:58 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:25:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 11:55:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 11:55:58 --> Severity: Warning --> Undefined variable $rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2024-07-19 11:55:58 --> Severity: Warning --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2024-07-19 08:25:58 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:25:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 11:55:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 11:55:58 --> Total execution time: 0.4903
DEBUG - 2024-07-19 08:36:33 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:36:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:36:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:36:34 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:36:34 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:36:34 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:36:34 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:36:34 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:36:34 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:36:34 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
DEBUG - 2024-07-19 08:36:34 --> Total execution time: 0.4925
DEBUG - 2024-07-19 08:36:56 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:36:56 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:36:56 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:36:56 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',first_name,' ',last_name)as created_name from enquiry_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and e.enquiry_date between '2024-07-01' and '2024-07-19'     and e.created_by=m.employee_id order by enquiry_date desc
ERROR - 2024-07-19 08:36:56 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 134
DEBUG - 2024-07-19 08:38:23 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:38:23 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:38:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:38:23 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',first_name,' ',last_name)as created_name from enquiry_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and e.enquiry_date between '2024-07-01' and '2024-07-19'     and e.created_by=m.employee_id order by enquiry_date desc
DEBUG - 2024-07-19 08:39:11 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:39:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:39:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:39:11 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',first_name,' ',last_name)as created_name from enquiry_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and e.enquiry_date between '2024-07-01' and '2024-07-19'     and e.created_by=m.employee_id order by enquiry_date desc
ERROR - 2024-07-19 08:39:11 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 135
DEBUG - 2024-07-19 08:39:17 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:39:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:39:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:39:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
DEBUG - 2024-07-19 08:39:17 --> Total execution time: 0.1567
DEBUG - 2024-07-19 08:39:22 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:39:22 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:39:22 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:39:22 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',first_name,' ',last_name)as created_name from enquiry_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and e.enquiry_date between '2024-07-01' and '2024-07-19'     and e.created_by=m.employee_id order by enquiry_date desc
ERROR - 2024-07-19 08:39:22 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 135
DEBUG - 2024-07-19 08:39:47 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:39:47 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:39:47 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:39:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:48 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:48 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:48 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:48 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:39:48 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
DEBUG - 2024-07-19 08:39:48 --> Total execution time: 0.2196
DEBUG - 2024-07-19 08:40:02 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:40:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:40:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:40:02 --> Severity: Warning --> Undefined property: Reports::$Reports_Model C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 758
ERROR - 2024-07-19 08:40:02 --> Severity: error --> Exception: Call to a member function get_customer_enquiry_records() on null C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 758
DEBUG - 2024-07-19 08:40:15 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:40:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:40:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:40:15 --> Severity: error --> Exception: Call to undefined method Reports_model::get_customer_enquiry_records() C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 758
DEBUG - 2024-07-19 08:40:47 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:40:48 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:40:48 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:40:48 --> Query error: Unknown column 'enq_source' in 'field list' - Invalid query: SELECT enquiry_id,enquiry_code,enq_type,enq_date,customer_id,cust_name,client_ref,enq_source FROM enquiry_master e JOIN
        customer_master c ON e.cust_id = c.customer_id WHERE enq_date BETWEEN '2024-06-01' AND '2024-07-19'   ORDER BY enq_date
ERROR - 2024-07-19 08:40:48 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Reports_model.php 18
DEBUG - 2024-07-19 08:41:13 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:41:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:41:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:41:13 --> Query error: Unknown column 'enq_source' in 'field list' - Invalid query: SELECT enquiry_id,enquiry_code,enq_type,enq_date,customer_id,cust_name,client_ref,enq_source FROM enquiry_master e JOIN
        customer_master c ON e.cust_id = c.customer_id WHERE enq_date BETWEEN '2024-06-01' AND '2024-07-19'   ORDER BY enq_date
DEBUG - 2024-07-19 08:56:15 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:56:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:56:15 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined variable $title C:\xampp\htdocs\Catalyst\application\views\includes\breadcrumb.php 46
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:15 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:16 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 08:56:16 --> Total execution time: 0.6135
DEBUG - 2024-07-19 08:56:36 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:56:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:56:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:56:37 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 08:56:37 --> Total execution time: 1.2464
DEBUG - 2024-07-19 08:57:54 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:57:54 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:57:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:54 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 119
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:57:55 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 08:57:55 --> Total execution time: 0.7453
DEBUG - 2024-07-19 08:58:15 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:58:16 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:58:16 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:58:16 --> Query error: Unknown column 'revisionn' in 'field list' - Invalid query: SELECT revisionn,enquiry_id,enquiry_code,enq_type,enq_date,customer_id,cust_name,client_ref FROM enquiry_master e JOIN
        customer_master c ON e.cust_id = c.customer_id WHERE enq_date BETWEEN '2024-06-01' AND '2024-07-19'   ORDER BY enq_date
ERROR - 2024-07-19 08:58:16 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Reports_model.php 19
DEBUG - 2024-07-19 08:58:23 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:58:23 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:58:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_date C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 120
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:24 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 08:58:24 --> Total execution time: 0.8270
DEBUG - 2024-07-19 08:58:50 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:58:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:58:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 123
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:58:51 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 08:58:51 --> Total execution time: 0.6972
DEBUG - 2024-07-19 08:59:13 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:59:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:59:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:13 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 126
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 08:59:14 --> Total execution time: 0.6895
DEBUG - 2024-07-19 08:59:55 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 08:59:55 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 08:59:55 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 08:59:55 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$enquiry_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 127
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 130
ERROR - 2024-07-19 08:59:56 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 08:59:56 --> Total execution time: 1.0777
DEBUG - 2024-07-19 09:00:21 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:00:22 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:30:22 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 12:30:22 --> Total execution time: 0.9570
DEBUG - 2024-07-19 09:01:31 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:01:31 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:01:31 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$rev_version C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 129
ERROR - 2024-07-19 09:01:31 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 09:01:32 --> Total execution time: 0.2713
DEBUG - 2024-07-19 09:01:57 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:01:57 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:01:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
ERROR - 2024-07-19 09:01:57 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 133
DEBUG - 2024-07-19 09:01:57 --> Total execution time: 0.3209
DEBUG - 2024-07-19 09:03:18 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:03:18 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:03:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:03:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:03:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:03:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:03:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:03:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:03:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:03:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
DEBUG - 2024-07-19 09:03:18 --> Total execution time: 0.4259
DEBUG - 2024-07-19 09:03:29 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:03:29 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:03:29 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 09:24:30 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:24:30 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:24:30 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:24:30 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'ORDER BY e.enq_date' at line 1 - Invalid query: SELECT e.revision, e.enquiry_id, e.enquiry_code, e.enq_type, e.enq_date, e.customer_id, c.cust_name, e.client_ref, e.project_name, u.user_name as created_name FROM enquiry_master e JOIN customer_master c ON e.cust_id = c.customer_id JOIN users u ON e.created_by = u.user_id WHERE e.enq_date BETWEEN '2024-06-01' AND '2024-07-19'   ORDER BY e.enq_date ORDER BY e.enq_date
ERROR - 2024-07-19 09:24:30 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Reports_model.php 21
DEBUG - 2024-07-19 09:24:38 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:24:38 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:24:38 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:24:38 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'ORDER BY e.enq_date' at line 1 - Invalid query: SELECT e.revision, e.enquiry_id, e.enquiry_code, e.enq_type, e.enq_date, e.customer_id, c.cust_name, e.client_ref, e.project_name, u.user_name as created_name FROM enquiry_master e JOIN customer_master c ON e.cust_id = c.customer_id JOIN users u ON e.created_by = u.user_id WHERE e.enq_date BETWEEN '2024-06-01' AND '2024-07-19'   ORDER BY e.enq_date ORDER BY e.enq_date
DEBUG - 2024-07-19 09:25:59 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:25:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:25:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 09:41:33 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:41:34 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:41:34 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 09:42:02 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:42:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:42:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
ERROR - 2024-07-19 09:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 122
DEBUG - 2024-07-19 09:42:03 --> Total execution time: 0.4010
DEBUG - 2024-07-19 09:42:23 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:42:23 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:42:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:42:23 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:23 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:23 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:23 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:23 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:23 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:42:23 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
DEBUG - 2024-07-19 09:42:23 --> Total execution time: 0.2462
DEBUG - 2024-07-19 09:45:28 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:45:28 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:45:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:45:28 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:45:28 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:45:28 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:45:28 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:45:28 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:45:28 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
ERROR - 2024-07-19 09:45:28 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 55
DEBUG - 2024-07-19 09:45:28 --> Total execution time: 0.2673
DEBUG - 2024-07-19 09:49:49 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:49:49 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:49:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 39
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 40
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 41
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 52
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 52
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 52
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 52
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 52
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 52
ERROR - 2024-07-19 09:49:51 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 52
DEBUG - 2024-07-19 09:49:51 --> Total execution time: 1.8181
DEBUG - 2024-07-19 09:50:50 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:50:50 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:50:50 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 31
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 32
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 33
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:50:50 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 09:50:50 --> Total execution time: 0.2027
DEBUG - 2024-07-19 09:51:11 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:51:11 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:51:11 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 31
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 32
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 33
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:51:11 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 09:51:11 --> Total execution time: 0.2828
DEBUG - 2024-07-19 09:52:41 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:52:41 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:52:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 31
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 32
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 33
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:41 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 09:52:41 --> Total execution time: 0.3400
DEBUG - 2024-07-19 09:52:59 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:52:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:52:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 31
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 32
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 33
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:52:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 09:52:59 --> Total execution time: 0.3368
DEBUG - 2024-07-19 09:53:17 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:53:17 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:53:17 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 31
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 32
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined variable $enq_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 33
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:53:17 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 09:53:17 --> Total execution time: 0.4126
DEBUG - 2024-07-19 09:54:04 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:54:04 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:54:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined variable $enq_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 71
ERROR - 2024-07-19 09:54:05 --> Severity: Warning --> Undefined variable $enq_from C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 80
DEBUG - 2024-07-19 09:54:05 --> Total execution time: 0.2855
DEBUG - 2024-07-19 09:55:25 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:55:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:55:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:55:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 09:55:26 --> Total execution time: 0.3845
DEBUG - 2024-07-19 09:55:43 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:55:43 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:55:43 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:55:43 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:43 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:43 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:43 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:43 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:43 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 09:55:43 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 09:55:43 --> Total execution time: 0.2446
DEBUG - 2024-07-19 09:55:54 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:55:54 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:55:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:55:54 --> Severity: Warning --> Undefined property: Reports::$Setup_Model C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 775
ERROR - 2024-07-19 09:55:54 --> Severity: error --> Exception: Call to a member function get_supplier_list() on null C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 775
DEBUG - 2024-07-19 09:59:06 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:59:06 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:59:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:59:06 --> Severity: Warning --> Undefined property: Reports::$Setup_Model C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 776
ERROR - 2024-07-19 09:59:06 --> Severity: error --> Exception: Call to a member function get_company_master_list() on null C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 776
DEBUG - 2024-07-19 09:59:57 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 09:59:57 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 09:59:57 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 09:59:57 --> Severity: Warning --> Undefined property: Reports::$Setup_Model C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 777
ERROR - 2024-07-19 09:59:57 --> Severity: error --> Exception: Call to a member function get_company_master_list() on null C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 777
DEBUG - 2024-07-19 10:00:06 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:00:06 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:00:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:00:06 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',first_name,' ',last_name)as created_name from enquiry_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and e.enquiry_date between '2024-07-01' and '2024-07-19'     and e.created_by=m.employee_id order by enquiry_date desc
ERROR - 2024-07-19 10:00:06 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 135
DEBUG - 2024-07-19 10:00:33 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:00:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:00:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:00:33 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',first_name,' ',last_name)as created_name from enquiry_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and e.enquiry_date between '2024-07-01' and '2024-07-19'     and e.created_by=m.employee_id order by enquiry_date desc
DEBUG - 2024-07-19 10:01:14 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:01:14 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:01:14 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:01:14 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',first_name,' ',last_name)as created_name from enquiry_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and e.enquiry_date between '1970-01-01' and '1970-01-01'     and e.created_by=m.employee_id order by enquiry_date desc
DEBUG - 2024-07-19 10:01:21 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:01:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:01:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:01:22 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',first_name,' ',last_name)as created_name from enquiry_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and e.enquiry_date between '1970-01-01' and '1970-01-01'     and e.created_by=m.employee_id order by enquiry_date desc
ERROR - 2024-07-19 10:01:22 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 135
DEBUG - 2024-07-19 10:02:05 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:02:05 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:02:05 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 10:04:20 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:04:20 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:04:20 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:04:20 --> Severity: Warning --> Undefined property: stdClass::$enq_source C:\xampp\htdocs\Catalyst\application\views\Print\print_enquiry_report.php 70
ERROR - 2024-07-19 10:04:20 --> Severity: Warning --> Undefined property: stdClass::$enq_source C:\xampp\htdocs\Catalyst\application\views\Print\print_enquiry_report.php 70
DEBUG - 2024-07-19 10:04:20 --> Total execution time: 0.2726
DEBUG - 2024-07-19 10:05:12 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:05:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:05:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 10:05:12 --> Total execution time: 0.1710
DEBUG - 2024-07-19 10:05:52 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:05:52 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:05:52 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 10:05:52 --> Total execution time: 0.1835
DEBUG - 2024-07-19 10:06:02 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:06:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:06:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:06:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 10:06:02 --> Total execution time: 0.2499
DEBUG - 2024-07-19 10:06:39 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:06:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:06:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:06:39 --> Severity: Warning --> Undefined property: stdClass::$cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 10:06:39 --> Total execution time: 0.3630
DEBUG - 2024-07-19 10:07:46 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:07:46 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:07:46 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:07:46 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:07:46 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:07:46 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:07:46 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:07:46 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:07:46 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
ERROR - 2024-07-19 10:07:46 --> Severity: Warning --> Undefined variable $cust_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\customer_enquiry_report.php 44
DEBUG - 2024-07-19 10:07:46 --> Total execution time: 0.2421
DEBUG - 2024-07-19 10:08:31 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:08:32 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:08:32 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 10:08:32 --> Total execution time: 0.7660
DEBUG - 2024-07-19 10:38:28 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:38:28 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 14:08:28 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 14:08:28 --> Total execution time: 0.1746
DEBUG - 2024-07-19 10:38:36 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:38:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:38:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:38:37 --> Severity: error --> Exception: Call to undefined method Setup_model::get_customer_list() C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 956
DEBUG - 2024-07-19 10:39:39 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:39:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:39:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:39:39 --> Query error: Unknown column 'quot_id' in 'field list' - Invalid query:  select quot_id,quotation_code,quotation_date from sales_quotation_master; 
ERROR - 2024-07-19 10:39:39 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Purchase_Model.php 691
DEBUG - 2024-07-19 10:40:25 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:40:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:40:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined variable $title C:\xampp\htdocs\Catalyst\application\views\includes\breadcrumb.php 46
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:40:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
DEBUG - 2024-07-19 10:40:25 --> Total execution time: 0.4633
DEBUG - 2024-07-19 10:41:02 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:41:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:41:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 40
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
ERROR - 2024-07-19 10:41:02 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 52
DEBUG - 2024-07-19 10:41:02 --> Total execution time: 0.3217
DEBUG - 2024-07-19 10:42:03 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:42:03 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:42:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
DEBUG - 2024-07-19 10:42:03 --> Total execution time: 0.2746
DEBUG - 2024-07-19 10:42:14 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:42:14 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:42:14 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:14 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
DEBUG - 2024-07-19 10:42:14 --> Total execution time: 0.4036
DEBUG - 2024-07-19 10:42:26 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:42:26 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:42:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:42:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
DEBUG - 2024-07-19 10:42:26 --> Total execution time: 0.7720
DEBUG - 2024-07-19 10:42:40 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:42:40 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:42:41 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:42:41 --> Severity: error --> Exception: Call to undefined method Setup_model::get_customer_list() C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 982
DEBUG - 2024-07-19 10:43:02 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:43:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:43:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:43:02 --> Severity: Warning --> Undefined property: Reports::$users_model C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 982
ERROR - 2024-07-19 10:43:02 --> Severity: error --> Exception: Call to a member function get_customer_list() on null C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 982
DEBUG - 2024-07-19 10:43:15 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:43:15 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:43:16 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:43:16 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',m.first_name,' ',m.last_name)as created_name from sales_quotation_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and quotation_date between '2024-07-01' and '2024-07-19'    and e.created_by=m.employee_id order by quotation_date desc
ERROR - 2024-07-19 10:43:16 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 212
DEBUG - 2024-07-19 10:43:43 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:43:44 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:43:44 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:43:44 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',m.first_name,' ',m.last_name)as created_name from sales_quotation_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and quotation_date between '2024-07-01' and '2024-07-19'    and e.created_by=m.employee_id order by quotation_date desc
ERROR - 2024-07-19 10:43:44 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 212
DEBUG - 2024-07-19 10:44:08 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:44:08 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:44:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:44:08 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*,  customer_name, concat(m.employee_code,' ',m.first_name,' ',m.last_name)as created_name from sales_quotation_master e, customer_master c, employee_master m where e.customer_id=c.customer_id and quotation_date between '2024-07-01' and '2024-07-19'    and e.created_by=m.employee_id order by quotation_date desc
DEBUG - 2024-07-19 10:45:23 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:45:23 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:45:23 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:45:23 --> Severity: Warning --> Undefined property: Reports::$Reports_Model C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 986
ERROR - 2024-07-19 10:45:23 --> Severity: error --> Exception: Call to a member function get_quotation_report_list() on null C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 986
DEBUG - 2024-07-19 10:45:37 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:45:37 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:45:37 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:45:37 --> Severity: Warning --> Undefined property: Reports::$Reports_model C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 986
ERROR - 2024-07-19 10:45:37 --> Severity: error --> Exception: Call to a member function get_quotation_report_list() on null C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 986
DEBUG - 2024-07-19 10:46:02 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:46:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:46:02 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:46:02 --> Severity: Warning --> Undefined variable $title C:\xampp\htdocs\Catalyst\application\views\includes\breadcrumb.php 46
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
DEBUG - 2024-07-19 10:46:03 --> Total execution time: 0.3324
DEBUG - 2024-07-19 10:46:24 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:46:24 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:46:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:46:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
DEBUG - 2024-07-19 10:46:24 --> Total execution time: 0.4346
DEBUG - 2024-07-19 10:48:13 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:48:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:48:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 10:51:58 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:51:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:51:58 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 10:52:00 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:52:00 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:52:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:52:00 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
DEBUG - 2024-07-19 10:52:00 --> Total execution time: 0.2158
DEBUG - 2024-07-19 10:52:14 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:52:14 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:52:14 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 10:54:01 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:54:01 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:54:01 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:01 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
DEBUG - 2024-07-19 10:54:01 --> Total execution time: 0.4307
DEBUG - 2024-07-19 10:54:13 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:54:13 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:54:13 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 10:54:39 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:54:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:54:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 44
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 110
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 110
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 110
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 110
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 110
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:54:39 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
DEBUG - 2024-07-19 10:54:39 --> Total execution time: 0.3128
DEBUG - 2024-07-19 10:55:06 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:55:06 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:55:06 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 114
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:07 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
DEBUG - 2024-07-19 10:55:07 --> Total execution time: 0.3200
DEBUG - 2024-07-19 10:55:53 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:55:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:55:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 117
ERROR - 2024-07-19 10:55:53 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
DEBUG - 2024-07-19 10:55:53 --> Total execution time: 0.4276
DEBUG - 2024-07-19 10:56:14 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:56:14 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:56:14 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
ERROR - 2024-07-19 10:56:14 --> Severity: Warning --> Undefined property: stdClass::$created_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 127
DEBUG - 2024-07-19 10:56:14 --> Total execution time: 0.2319
DEBUG - 2024-07-19 10:58:58 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:58:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:58:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:58:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:58:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:58:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:58:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:58:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:58:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 10:58:59 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
DEBUG - 2024-07-19 10:58:59 --> Total execution time: 0.5669
DEBUG - 2024-07-19 10:59:24 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 10:59:24 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 10:59:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 10:59:24 --> Severity: error --> Exception: Call to undefined method Setup_model::get_customer_list() C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 1003
DEBUG - 2024-07-19 11:03:53 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 11:03:53 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 11:03:53 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 11:03:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:03:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:03:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:03:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:03:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:03:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:03:53 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
DEBUG - 2024-07-19 11:03:53 --> Total execution time: 0.5544
DEBUG - 2024-07-19 11:04:21 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 11:04:21 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 11:04:21 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 11:04:21 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:04:21 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:04:21 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:04:21 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:04:21 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:04:21 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 11:04:21 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
DEBUG - 2024-07-19 11:04:21 --> Total execution time: 0.2109
DEBUG - 2024-07-19 11:04:33 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 11:04:33 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 11:04:33 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 12:42:49 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:42:49 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:42:49 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:42:49 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:42:49 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:42:49 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:42:49 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:42:49 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:42:49 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:42:49 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
DEBUG - 2024-07-19 12:42:49 --> Total execution time: 0.4391
DEBUG - 2024-07-19 12:42:59 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:42:59 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:42:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:43:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:43:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:43:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:43:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:43:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:43:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
ERROR - 2024-07-19 12:43:00 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_quotation_report.php 32
DEBUG - 2024-07-19 12:43:00 --> Total execution time: 0.7284
DEBUG - 2024-07-19 12:43:08 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:43:08 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:43:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:43:08 --> Severity: error --> Exception: Call to undefined method Setup_model::get_customer_list() C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 1131
DEBUG - 2024-07-19 12:43:45 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:43:45 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:43:45 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined variable $title C:\xampp\htdocs\Catalyst\application\views\includes\breadcrumb.php 46
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:43:46 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
DEBUG - 2024-07-19 12:43:46 --> Total execution time: 0.3303
DEBUG - 2024-07-19 12:44:18 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:44:18 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:44:18 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 40
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
ERROR - 2024-07-19 12:44:18 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 61
DEBUG - 2024-07-19 12:44:18 --> Total execution time: 0.4785
DEBUG - 2024-07-19 12:45:04 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:45:04 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:45:04 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:04 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
DEBUG - 2024-07-19 12:45:05 --> Total execution time: 0.3358
DEBUG - 2024-07-19 12:45:19 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:45:19 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:45:19 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:45:19 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
DEBUG - 2024-07-19 12:45:19 --> Total execution time: 0.3226
DEBUG - 2024-07-19 12:45:58 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:45:58 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:45:59 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:45:59 --> Severity: error --> Exception: Call to undefined method Setup_model::get_customer_list() C:\xampp\htdocs\Catalyst\application\controllers\Reports.php 1152
DEBUG - 2024-07-19 12:46:25 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:46:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:46:26 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:46:26 --> Query error: Table 'catalyst_erp.employee_master' doesn't exist - Invalid query: select e.*, i.invoice_date, i.invoice_code, i.status as inv_status, i.invoice_type,i.received_amount, customer_name, concat(m.employee_code,' ',m.first_name,' ',m.last_name)as created_name from invoice_master i, sales_quotation_master e, customer_master c, employee_master m where i.quote_master_id=e.quot_id  and e.customer_id=c.customer_id and approval=1 and e.created_by=m.employee_id and invoice_date between '2024-06-03' and '2024-07-19'     order by quotation_date desc
ERROR - 2024-07-19 12:46:26 --> Severity: error --> Exception: Call to a member function result() on bool C:\xampp\htdocs\Catalyst\application\models\Report_Model.php 400
DEBUG - 2024-07-19 12:47:08 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:47:08 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:47:08 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined variable $title C:\xampp\htdocs\Catalyst\application\views\includes\breadcrumb.php 46
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$inv_status C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 107
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$inv_status C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 107
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$inv_status C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 107
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:47:08 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
DEBUG - 2024-07-19 12:47:08 --> Total execution time: 0.3382
DEBUG - 2024-07-19 12:47:25 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:47:25 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:47:25 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$inv_status C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 107
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:25 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$inv_status C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 107
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$inv_status C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 107
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:47:26 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
DEBUG - 2024-07-19 12:47:26 --> Total execution time: 0.4494
DEBUG - 2024-07-19 12:48:46 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:48:46 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:48:46 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$invoice_type C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 111
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:48:47 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
DEBUG - 2024-07-19 12:48:47 --> Total execution time: 0.8665
DEBUG - 2024-07-19 12:49:24 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:49:24 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:49:24 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:49:24 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
DEBUG - 2024-07-19 12:49:24 --> Total execution time: 0.4964
DEBUG - 2024-07-19 12:49:39 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:49:39 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:49:39 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$revision C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 116
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:49:39 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
DEBUG - 2024-07-19 12:49:39 --> Total execution time: 0.4470
DEBUG - 2024-07-19 12:51:00 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:51:00 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:51:00 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 12:52:02 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:52:02 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:52:03 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$project_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 123
ERROR - 2024-07-19 12:52:03 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 125
DEBUG - 2024-07-19 12:52:03 --> Total execution time: 0.3865
DEBUG - 2024-07-19 12:52:36 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:52:36 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:52:36 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 120
ERROR - 2024-07-19 12:52:36 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
DEBUG - 2024-07-19 12:52:36 --> Total execution time: 0.3048
DEBUG - 2024-07-19 12:52:54 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:52:54 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:52:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:54 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:52:55 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
ERROR - 2024-07-19 12:52:55 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
ERROR - 2024-07-19 12:52:55 --> Severity: Warning --> Undefined property: stdClass::$received_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
DEBUG - 2024-07-19 12:52:55 --> Total execution time: 0.2709
DEBUG - 2024-07-19 12:53:34 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:53:34 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:53:35 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$paid_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$paid_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
ERROR - 2024-07-19 12:53:35 --> Severity: Warning --> Undefined property: stdClass::$paid_amount C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 124
DEBUG - 2024-07-19 12:53:35 --> Total execution time: 0.3365
DEBUG - 2024-07-19 12:54:12 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 12:54:12 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 12:54:12 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$customer_name C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 32
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
ERROR - 2024-07-19 12:54:12 --> Severity: Warning --> Undefined property: stdClass::$quot_id C:\xampp\htdocs\Catalyst\application\views\Reports\Sales\sales_invoice_report.php 53
DEBUG - 2024-07-19 12:54:12 --> Total execution time: 0.4222
DEBUG - 2024-07-19 15:15:40 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 15:15:40 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 15:15:40 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 15:15:42 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 15:15:42 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 18:45:42 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 18:45:42 --> Total execution time: 0.0804
DEBUG - 2024-07-19 15:15:54 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 15:15:54 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 18:45:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
ERROR - 2024-07-19 18:45:54 --> Severity: Warning --> Undefined variable $rememberme C:\xampp\htdocs\Catalyst\application\controllers\Login.php 46
ERROR - 2024-07-19 18:45:54 --> Severity: Warning --> session_write_close(): Skipping numeric key 0 Unknown 0
DEBUG - 2024-07-19 15:15:54 --> UTF-8 Support Enabled
DEBUG - 2024-07-19 15:15:54 --> Global POST, GET and COOKIE data sanitized
DEBUG - 2024-07-19 18:45:54 --> Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.
DEBUG - 2024-07-19 18:45:54 --> Total execution time: 0.2469

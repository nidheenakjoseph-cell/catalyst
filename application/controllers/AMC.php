<?php date_default_timezone_set('Asia/Kolkata');
		//use Dompdf\Dompdf;
		//require_once FCPATH . 'vendor/autoload.php';
    class AMC extends CI_Controller {
        
        function __construct() {
             parent::__construct();
             $this->is_logged_in();
			 $this->load->model('amc_model');
			 $this->load->model('Product_model');
			 $this->load->model('Users_model');
			 $this->load->model('Setup_model');
			 $this->load->model('Sales_model');
			 $this->load->model('Amc_model');
        }

        function is_logged_in() {
            $is_logged_in = $this->session->userdata('is_logged_in');
            if(!isset($is_logged_in) || $is_logged_in != true)
            {
                echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
                die();
                $this->load->view('login/login_form');
            }
        }
        /////////////////////// New user  /////////////////////////////////////
	function add_enquiry()
	{
		$data['title']='Add New Enquiry(AMC)';
		$prifix='CAC/ANQ/';
		$num = $this->Setup_model->get_next_code($prifix,'amc_enq_code','amc_enquiry_master',9)+1;
		$digit=sprintf("%1$04d",$num);
		$code =$prifix.$digit;
		$data['code'] =$code;

		$this->load->model('Product_model');
		// $data['products1']=$this->Product_model->get_product_list_by_category('1');
		// $data['products3']=$this->Product_model->get_product_list_by_category('3');
		$this->load->model('Users_model');
		$data['cust_records'] = $this->Users_model->get_active_customer_list();
		$data['user_records']=$this->Users_model->get_user_list();
		
		$data['enq_records']=$this->Setup_model->get_active_enquirytype_list();
		$data['main_content']='amc/enquiry_add.php';
		$this->load->view('includes/template.php',$data);
	}
	public function add_new_enquiry()
	{
		$data['title'] = 'Add New Enquiry';
		
		// Load CodeIgniter validation library
		$this->load->library('form_validation');
		
		// Set validation rules for main form fields
		$this->form_validation->set_rules('customer_id', 'Customer', 'required');
		$this->form_validation->set_rules('enq_date', 'Enquiry Date', 'required');
		$this->form_validation->set_rules('enquiry_type', 'Enquiry Type', 'required');
		
		// If it's a new customer, make the contact details mandatory
		if ($this->input->post('customer_id') == 'new') {
			$this->form_validation->set_rules('customer_name', 'Customer Name', 'required|trim');
			$this->form_validation->set_rules('cust_mobile', 'Mobile Number', 'required|numeric');
		}

		if ($this->form_validation->run() == FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			$this->load->view('amc/enquiry_add.php', $data); 
		} else {
			// Form structure validation passed, now handle saving
			$insert_id = $this->amc_model->add_new_amc_enquiry();
			
			if ($insert_id == 'empty_items') {
				$this->session->set_flashdata('error', 'The dynamic items list cannot be empty.');
				redirect($_SERVER['HTTP_REFERER']);
			} elseif ($insert_id != '') {
				$this->session->set_flashdata('success', 'Data Saved Successfully..');
				redirect('AMC/add_quotation/'.$insert_id);
			}
		}
	}

	// function add_new_enquiry()
	// {
	// 	$data['title']='Add New Enquiry';
		
	// 	$insert_id = $this->amc_model->add_new_amc_enquiry();
		
	// 	if($insert_id!=''){
	// 		$this->session->set_flashdata('success', 'Data Saved Successfully..');
	// 		// redirect('AMC/view_enquiry_list');
	// 		redirect('AMC/edit_enquiry/'.$insert_id.'/1/0');
	// 	}
	// }
	function view_enquiry_list()
	{
		$data['title']='AMC Enquiry List';
		$data['records']=$this->amc_model->get_enquiry_list();

		$data['main_content']='amc/enquiry_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_enquiry()
	{
		$data['title']='Enquiry Edit';
		$data['id']=$id = $this->uri->segment('3');
		$data['edit_flag'] = $this->uri->segment('4');
		$version = $this->uri->segment('5');
		$data['records']=$this->amc_model->get_enquiry_record_by_id($id);
		$data['trans_records']=$this->amc_model->get_enquiry_trans_by_id($id);
		$data['supplier_records']=$this->Users_model->get_supplier_list();
		$data['user_records']=$this->Users_model->get_user_list();		
		$data['cust_records'] = $this->Users_model->get_active_customer_list();
		$data['enq_records']=$this->Setup_model->get_active_enquirytype_list();
		$data['main_content']='amc/enquiry_edit.php';
		//echo '<pre>';print_R($data);exit;
		$this->load->view('includes/template.php',$data);
	}

	function update_enquiry_data()
	{
		$data['title']='New Enquiry';
		$gid=$this->input->post('amc_enq_id');

		$this->load->model('Sales_model');
		$result = $this->amc_model->update_enquiry_data($gid);
		// echo $this->db->last_query()."<br>";

		if ($result === 'empty_items') {
			$this->session->set_flashdata('error', 'The dynamic items list cannot be empty.');
			redirect($_SERVER['HTTP_REFERER']);
		}

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('AMC/edit_enquiry/'.$gid.'/1/0');
	}
	function delete_enquiry()
	{
		$enquiry_id=$this->input->post('enquiry_id');
		$res = $this->amc_model->delete_enquiry($enquiry_id);
		echo $res;
	}
	/////////////////////// New quotation /////////////////////////////////////
	function add_quotation($enq_id="")
	{
		$data['enq_id_exist'] = $enq_id;
	    $data['title']='Add New AMC ';
		$data['enq_records']=$this->amc_model->get_amc_enquiry_list_for_qtn();
		$data['products']=$this->Product_model->get_product_list();
		$prifix='CAC/AQT/';
		$num = $this->Setup_model->get_next_code($prifix,'quotation_code','amc_quotation_master',9)+1;
		$digit=sprintf("%1$04d",$num);
		$code =$prifix.$digit;
		$data['code'] =$code;
		$data['vat_percent']=$this->Setup_model->get_vat_for_calculation();
		$data['currency_list']=$this->Setup_model->get_currency_list();
	    $data['bank_details']=$this->Setup_model->get_company_bank_list();	
		$data['terms_rec']=$this->Setup_model->get_terms_all_details();
		$data['user_records']=$this->Users_model->get_user_list();
		$data['scope_records']=$this->amc_model->get_scope_of_work();
		$data['service_scheme_records'] = $this->amc_model->get_service_schemes();
		$data['qtn_records']=$this->Sales_model->get_all_quotation_list();
		$data['products']=$this->Product_model->get_product_list();	
		$data['payment_terms']=$this->Setup_model->get_active_payment_terms_list();		
		$data['main_content']='amc/quotation_add.php';
		// echo '<pre>';print_r($data);exit;		
		$this->load->view('includes/template.php',$data);
	}
	function add_quotation_data()
	{
		$this->load->model('Sales_model');
		$insert_id = $this->amc_model->add_quotation_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('AMC/view_quotation_list');
		}
	}
	function view_quotation_list()
	{
		$data['title']='AMC Quotation List';
		$this->load->model('Sales_model');
		$data['records']=$this->amc_model->get_quotation_list();

		$data['main_content']='amc/quotation_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function print_quotation()
	{
	    $data['title']='Quotation Print';
		$id = $this->uri->segment('3');  
		$data['rev_version'] = $this->uri->segment('4');  
		$enq_type 		= $this->uri->segment('5');    
		$data['disc'] 	= $this->uri->segment('6'); 
		$data['l_head'] = $this->uri->segment('7'); 
		
		$this->load->model('Setup_model');
		//$data['customer_list']=$this->Setup_model->get_customer_list();
        
		$data['vat_percent']=$this->Setup_model->get_vat_for_calculation();
		$data['records1']=$this->amc_model->get_quotation_master_by_id($id);
		$data['company_records']=$this->amc_model->get_amc_company($data['records1'][0]->comp_id);
		$data['records2']=$this->amc_model->get_quotation_tr_by_id($id,$data['rev_version']);
		$data['records3']=$this->amc_model->get_work_scope_by_id($data['records1'][0]->scope_work);
		$data['records4']=$this->amc_model->get_ser_sch($data['records1'][0]->service_scheme);
		$this->load->view('amc/print/amc_quotation_print.php',$data);
	}
	function edit_quotation()
	{
		$data['title']='Edit Quotation';
		$id = $this->uri->segment('3');
		$version = $this->uri->segment('4');
		$data['edit_flag'] = $this->uri->segment('5');

		$this->load->model('Users_model');
		$data['cust_records'] = $this->Users_model->get_active_customer_list();
		$this->load->model('Setup_model');
		$data['vat_percent']=$this->Setup_model->get_vat_for_calculation();
		$data['currency_list']=$this->Setup_model->get_currency_list();
	    $data['bank_details']=$this->Setup_model->get_company_bank_list();
		$data['terms_rec']=$this->Setup_model->get_terms_details();
		$data['records1']=$this->amc_model->get_quotation_master_by_id($id);		
		$data['records2']=$this->amc_model->get_quotation_tr_by_id($id,$version);
		$data['scope_records']=$this->amc_model->get_scope_of_work();
		$data['records3']=$this->amc_model->get_quotation_scope_by_id($id);
		$data['service_scheme_records'] = $this->amc_model->get_service_schemes();
		$data['payment_terms']=$this->Setup_model->get_active_payment_terms_list();
		$enq_type = $data['records1'][0]->enq_type;
		$this->load->model('Product_model');
		//$data['products']=$this->Product_model->get_product_list_by_category($enq_type);
		// echo '<pre>';print_r($data);exit;

		$data['main_content']='amc/quotation_edit.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_quotation_data()
	{
		$qid=$this->input->post('quote_id');
		$this->amc_model->update_quotation_data($qid);
		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('AMC/view_quotation_list');
	}
	function get_invoice_code()
	{
	  	$prifix='CAC/AI/'.date('y').'/';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix,'invoice_code','amc_invoice_master',11)+1;
		$digit=sprintf("%1$04d",$num);
		$data['code'] =$prifix.$digit;
		 echo $data['code'];
	}
	function add_invoice()
	{

		$data['title']='Generate AMC Agreement';
		$data['records']=$this->amc_model->get_amc_quotations_for_invoice();
		//echo '<pre>';print_r($data['records']);exit;
		$prifix='CAC/AI/'.date('y').'/';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix,'invoice_code','amc_invoice_master',11)+1;
		$digit=sprintf("%1$04d",$num);
		$data['code'] =$prifix.$digit;		
		
		$data['vat_percent']=$this->Setup_model->get_vat_for_calculation();
		$data['currency_list']=$this->Setup_model->get_currency_list();
		$data['bank_details']=$this->Setup_model->get_company_bank_list();
		$data['stamp_details']=$this->Setup_model->get_company_stamp_list();
		$this->load->model('Users_model');
		$data['user_records']=$this->Users_model->get_user_list();
		$data['cust_records'] = $this->Users_model->get_active_customer_list();
		$data['conditions']=$this->Setup_model->get_terms_details_by_id('C');
		$data['exclusions']=$this->Setup_model->get_terms_details_by_id('X');
		//echo '<pre>';print_r($data);exit;
		$data['main_content']='amc/invoice_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_invoice_data()
	{
		$data['title']='Add New Invoice';
		$insert_id = $this->amc_model->add_invoice_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('AMC/view_invoice_list');
		}
	}

	function edit_amc()
	{
		$data['title']='Edit Invoice';
		$id = $this->uri->segment('3');
		$data['edit_flag'] = $this->uri->segment('4');  	
		$data['records1']=$this->Amc_model->get_invoice_master_by_id($id);
		$data['records2']=$this->Amc_model->get_invoice_tr_by_id($id);	
		$data['records3']=$this->Amc_model->get_amc_payment($id);		
		$this->load->model('Setup_model');
		$data['vat_percent']=$this->Setup_model->get_vat_for_calculation();	
		$data['main_content']='amc/invoice_edit.php';
		//echo '<pre>';print_r($data);exit;
		$this->load->view('includes/template.php',$data);
	}

	function update_invoice_data()
	{
		$data['title']='Edit Invoice';
		$gid=$this->input->post('invoice_id');

		$this->Amc_model->update_invoice_data($gid);
		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('AMC/view_invoice_list');
	}
	function reminders()
	{
		$data['title'] = 'Reminder List';

		$reminder = $this->input->post('reminder');
		$data['reminder'] = $reminder;

		$data['records'] = $this->amc_model->get_reminder_list($reminder);
		$data['ppmrecords'] = $this->amc_model->get_ppm_rem_list($reminder);

		$data['main_content'] = 'amc/amc_reminder_list.php';
		$this->load->view('includes/template.php', $data);
	}
	function reports(){
		$data['title']		='AMC Reports';
		$data['from']		= date('01-m-Y');
		$data['to']			= date('d-m-Y');
		$data['date_type'] 	= '';
		$data['cust_id'] 	= '';
		$data['project_name'] 	= '';
		$data['rpt_type'] = '';
		$data['records']=$this->amc_model->get_reminder_list();
		$data['amc_customer_list']=$this->amc_model->get_amc_customer_list();
		$data['amc_project_list']=$this->amc_model->get_amc_project_list();
		$data['main_content']='amc/amc_reports.php';
		//echo '<pre>';print_r($data);exit;
		$this->load->view('includes/template.php',$data);
	}
	function get_reports(){
		$data['title']='AMC Reports';	
		$data['from'] 		= $this->input->post('from');
		$data['to'] 		= $this->input->post('to');
		//$data['cmp_type'] = $this->input->post('cmp_type');
		$data['date_type'] 	= $this->input->post('date_type');
		$data['cust_id'] 	= $this->input->post('customer_id');
		$data['project_name'] 	= $this->input->post('project_name');
		$data['rpt_type'] = $this->input->post('rpt_type');
		$data['amc_customer_list']=$this->amc_model->get_amc_customer_list();
		$data['amc_quotation_list']=$this->amc_model->get_amc_quotation_list();	
		$data['amc_list']=$this->amc_model->get_amc_report();
		$data['main_content']='amc/amc_reports.php';
		//echo '<pre>';print_r($data);exit;
		$this->load->view('includes/template.php',$data);
	}

	function view_invoice_list(){
		$data['title']='AMC List';
		$data['records']=$this->amc_model->get_amc_list();
		$data['main_content']='amc/amc_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function print_amc()
	{
	    $data['title']='AMC Document';
		$id = $this->uri->segment('3');  
       	$data['lh'] = $this->uri->segment('4');
		$data['vat_percent']=$this->Setup_model->get_vat_for_calculation();
		$data['records1']=$this->amc_model->get_invoice_master_by_id($id);
		$data['records2']=$this->amc_model->get_invoice_tr_by_id($id,0);
		$data['comapny_records']=$this->amc_model->get_amc_company($data['records1'][0]->company_id);
		$data['records3']=$this->amc_model->get_work_scope_by_id($data['records1'][0]->scope_work);
		$data['records4']=$this->amc_model->get_payment_terms_by_id($id);
		$data['records5']=$this->amc_model->get_ser_sch($data['records1'][0]->service_scheme);
		// echo '<pre>';print_r($data);exit;
		$this->load->view('amc/print/amc_print.php',$data);
	}
	function delete_amc(){
		$invoice_id = $this->input->post('invoice_id');
		$quote_id 	= $this->input->post('quote_id');
		$res = $this->amc_model->delete_invoice($quote_id,$invoice_id);
		echo $res;
	}
	function add_complaint()
	{

		$data['title']='Complaint Registration';
		$data['records']=$this->amc_model->get_amc_list();
		//echo '<pre>';print_r($data['records']);exit;
		$prifix='CAC/CP/'.date('y').'/';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix,'cmp_code','amc_complaint_master',11)+1;
		$digit=sprintf("%1$04d",$num);
		$data['code'] =$prifix.$digit;		
		$data['user_records']=$this->Users_model->get_user_list_id(2);
		$data['amc_products']=$this->Product_model->get_amc_product_list();
		$data['main_content']='amc/complaint_add.php';
		$this->load->view('includes/template.php',$data);
	}

	function add_complaint_data(){
		$data['title']='Add Complaint Data';
		$insert_id = $this->amc_model->add_complaint_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('AMC/view_complaint');
		}
	}
	function view_complaint(){
		$data['title']='Complaint List';
		$data['records']=$this->amc_model->get_complaint_list();
		$data['user_records']=$this->Users_model->get_user_list_id(2);
		$data['main_content']='amc/complaint_list.php';
		$this->load->view('includes/template.php',$data);
	} 
	function update_complaint_assignment(){
		$cmp_id = $this->input->post('cmp_id');
		$assignee = $this->input->post('assignee');
		$cmp_status = $this->input->post('cmp_status');
		if ($cmp_id){
			$res = $this->amc_model->update_complaint_assignment($cmp_id, $assignee, $cmp_status);
			echo $res ? 1 : 0;
		}
		else {
			echo 0;
		}
	}
	function edit_complaint(){
		$data['title']='Complaint Edit';
		$id = $this->uri->segment('3');
		$data['records']=$this->amc_model->get_complaint_list_with_id($id);
		$data['tr_records1']=$this->amc_model->get_cmp_details1($id);
		$data['tr_records2']=$this->amc_model->get_cmp_details2($id);
		$data['user_records']=$this->Users_model->get_user_list_id(2);
		$data['amc_products']=$this->Product_model->get_amc_product_list();
		$data['main_content']='amc/complaint_edit.php';
		//echo '<pre>';print_r($data);exit;
		$this->load->view('includes/template.php',$data);
	}
	function update_complaint_data()
	{
		$data['title']='Update Complaint';
		$cid=$this->input->post('cmp_id');
		$cmpcode=$this->input->post('cmp_code');

		$this->amc_model->update_complaint_data($cid,$cmpcode);
		

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		if($this->session->userdata['user_id'] == 33){
			redirect('Admin/view_login_dashboard');
		}else{
			redirect('AMC/view_complaint');
		}
		
	}
	function complaint_report()
	{
		$data['title'] = "Complaint Report";
		$data['from']=date('01-m-Y');
		$data['to']=date('d-m-Y');
		$data['status'] ="";
		$data['project_name'] =""; 
		$data['technician'] =""; 
		$data['product_code'] ="";
		$data['rpt_type'] = "";
		$data['customer_list']=$this->Users_model->get_customer_list();

		$this->load->model('Report_Model');
		$data['user_records']=$this->Users_model->get_user_list_id(2);
		$data['records']=array();
		$data['projects']=$this->amc_model->get_complaint_records_project();
		$data['amc_products']=$this->Product_model->get_amc_product_list();
		$data['main_content']='amc/complaint_report.php';
		$this->load->view('includes/template.php',$data);
	}
	function get_complaint_report()
	{
		$data['title'] = "Complaint Report";
		$data['from'] = $this->input->post('from');
		$data['to'] = $this->input->post('to');
		$data['status'] =$this->input->post('status');
		$data['rpt_type'] = $this->input->post('rpt_type');
		//$data['cmp_type'] =$this->input->post('cmp_type');
		$data['project_name'] =$this->input->post('project_name');
		$data['technician'] =$this->input->post('technician');
		$data['product_code'] =$this->input->post('product_code');
		$data['user_records']=$this->Users_model->get_user_list_id(2);	
		if($data['from']==''){
			$data['from'] = $this->uri->segment('3');
			$data['to'] = $this->uri->segment('4');}
		
		$data['customer_list']=$this->Users_model->get_customer_list();
		$data['records']=$this->amc_model->get_complaint_records();
		$data['projects']=$this->amc_model->get_complaint_records_project();
		$data['amc_products']=$this->Product_model->get_amc_product_list();
		$data['main_content']='amc/complaint_report.php';
		$this->load->view('includes/template.php',$data);
	}
	function print_complaint_report()
	{
	$data['from'] = $this->input->post('from');
	$data['to'] = $this->input->post('to');
	$data['status'] =$this->input->post('status');
	$data['rpt_type'] = $this->input->post('rpt_type');

	$this->load->model('Users_model');
	$data['customer_list']=$this->Users_model->get_customer_list();
	$data['supplier_records']=$this->Users_model->get_supplier_list();
	$data['comapny_records']=$this->Setup_model->get_company_master_list();
	$data['records']=$this->amc_model->get_complaint_records();
	$this->load->view('amc/print/print_complaint_report.php',$data);
	}

	function print_amc_report()
	{
	$data['from'] 		= $this->input->post('from');
	$data['to'] 		= $this->input->post('to');
	$data['date_type'] 	=$this->input->post('date_type');
	$data['cust_id'] 	= $this->input->post('customer_id');
	$data['quote_id'] 	= $this->input->post('quotation_id');
	$data['amc_customer_list']=$this->amc_model->get_amc_customer_list();
	$data['amc_quotation_list']=$this->amc_model->get_amc_quotation_list();	
	$data['records']=$this->amc_model->get_amc_report();
	$this->load->model('Users_model');
	$data['amc_list']=$this->amc_model->get_amc_report();
	$data['customer_list']=$this->Users_model->get_customer_list();
	
	$data['comapny_records']=$this->Setup_model->get_company_master_list();
	$this->load->view('amc/print/print_amc_report.php',$data);
	}

	function delete_cmp()
	{
		$id=$this->input->post('cmp_id');
		$res = $this->amc_model->delete_cmp($id);
		echo $res;
	}
	function add_ppm(){
		$data['title']='AMC PPM Schedule';
		$data['records']=$this->amc_model->get_amc_list();
		//echo '<pre>';print_r($data['records']);exit;
		$prifix='CAC/PP/'.date('y').'/';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix,'ppm_code','amc_ppm_master',11)+1;
		$digit=sprintf("%1$04d",$num);
		$data['code'] =$prifix.$digit;		
		$data['user_records']=$this->Users_model->get_user_list_id(2);
		$data['main_content']='amc/ppm_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_ppm_data(){
		$data['title']='Add PPM Data';
		$insert_id = $this->amc_model->add_ppm_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('AMC/view_ppm');
		}
	}
	function view_ppm(){
		$data['title']='PPM List';
		$data['records']=$this->amc_model->get_ppm_list();
		$data['main_content']='amc/ppm_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_ppm(){
		$data['title']='PPM Edit';
		$id = $this->uri->segment('3');
		$data['records']=$this->amc_model->get_ppm_with_id($id);
		$data['summary_records']=$this->amc_model->get_ppm_summ_with_id($id);
		$data['detail_records']=$this->amc_model->get_ppm_details_with_id($id);
		$data['user_records']=$this->Users_model->get_user_list_id(2);
		$data['main_content']='amc/ppm_edit.php';
		//echo '<pre>';print_r($data);exit;
		$this->load->view('includes/template.php',$data);
	}
	function update_ppm_data()
	{
		$data['title']='PPM Update';
		$pid=$this->input->post('ppm_id');
		$this->amc_model->update_ppm_data($pid);
		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('AMC/view_ppm');
	}
	function delete_ppm()
	{
		$id=$this->input->post('id');
		$res = $this->amc_model->delete_ppm($id);
		echo $res;
	}
	function filter_complaints_by_date() {
		$date = $this->input->post('date');
		$this->load->model('Amc_model');


		$this->load->model('amc_model');
		$this->load->model('Sales_model');
		$data['amc_list'] 	= $this->amc_model->get_amc_rem();
		$data['cust_num'] 	= $this->Users_model->get_customer_count();
		$data['amc_num'] 	= $this->Amc_model->get_amc_count();
		$data['cmp_num'] 	= $this->Amc_model->get_all_cmp_count();
		$data['cmp_close_num'] = $this->Amc_model->get_close_cmp_count();
		$data['amc_enq_count'] = $this->Amc_model->get_enq_count();
		$data['amc_quote_count'] = $this->Amc_model->get_quote_count();
		$data['sales_enq_count'] = $this->Sales_model->get_enq_count();
		$data['sales_quote_count'] = $this->Sales_model->get_quote_count();
		$data['cmp_list'] = $this->Amc_model->get_complaints_by_date($date);
		if($this->session->userdata['user_id'] == 1)
		{
			$data['main_content'] = 'dashboard_cmp.php';
		}else{
			$data['main_content'] = 'dashboard.php';
		}
		
		$data['dept_id'] = $this->session->userdata('dept_id');
		$data['quot_records']=$this->Sales_model->get_approved_quotations();
		$this->load->view('includes/template_home', $data);
	}
	public function filter_by_date() {
		$date = $this->input->post('date');
		$data['cmp_list'] = $this->amc_model->get_cmp_list($date);
	
		// Load just the rows (no full page)
		$this->load->view('complaint_table_rows', $data);
	}
}
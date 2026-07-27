<?php

date_default_timezone_set('Asia/Kolkata');

class Admin extends CI_Controller {

	function __construct() 
	{
	     parent::__construct();
	     $this->is_logged_in();
		 $this->load->model('Users_model');
		 $this->load->model('Amc_model');
	}
	function is_logged_in() 
	{
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!isset($is_logged_in) || $is_logged_in != true)
		{
		    echo 'You don\'t have permission to access this page. <a href="../login">Login</a>';
		    die();
		}
	}
	function view_login_dashboard() 
    {
		$this->load->model('amc_model');
		$this->load->model('Sales_model');
		$data['amc_list'] 	= $this->amc_model->get_amc_rem();
		$data['cust_num'] 	= $this->Users_model->get_customer_count();
		$data['amc_num'] 	= $this->Amc_model->get_amc_count();
		$data['cmp_num'] 	= $this->Amc_model->get_all_cmp_count();
		$data['cmp_close_num'] = $this->Amc_model->get_close_cmp_count();
		$data['cmp_ongoing_num'] = $this->Amc_model->get_ongoing_cmp_count();
		$data['amc_enq_count'] = $this->Amc_model->get_enq_count();
		$data['amc_quote_count'] = $this->Amc_model->get_quote_count();
		$data['sales_enq_count'] = $this->Sales_model->get_enq_count();
		$data['sales_quote_count'] = $this->Sales_model->get_quote_count();
		$data['cmp_list'] 	= $this->amc_model->get_cmp_list();
		//echo '<pre>';print_r($data['cmp_list']);exit;
		//md dashboard
		$data['amc_payments'] = $this->amc_model->get_payment_amc();
		$data['ms_quote_count'] = $this->Sales_model->get_ms_quote_count();
		$data['appr_ms_quote_count'] = $this->Sales_model->get_appr_ms_quote_count();
		if($this->session->userdata['user_id'] == 33)//Athul 33
		{
			$data['main_content'] = 'dashboard_cmp.php';
		}else if($this->session->userdata['user_id'] == 16)//MD - 16
		{
			$data['main_content'] = 'dashboard_md.php';
		}else{
			$data['main_content'] = 'dashboard.php';
		}
		
		$data['dept_id'] = $this->session->userdata('dept_id');
		$data['quot_records']=$this->Sales_model->get_approved_quotations();
		$this->load->view('includes/template_home', $data);
   	}
	function company_details()
	{
		$data['title']='Company Master';
		$this->load->model('Setup_model');
	    	$data['company_details']=$this->Setup_model->get_company_master_list();
	    	$data['bank_details']=$this->Setup_model->get_company_bank_list();
	    	$data['stamp_details']=$this->Setup_model->get_company_stamp_list();
	    	$data['digital_signatures']=$this->Setup_model->get_company_digital_signatures();

	    	$data['main_content']='setup/company.php';
	    	$this->load->view('includes/template.php',$data);
	}

	function add_company_records()
	{
		$data['title']='Company Master';
		$this->load->model('Setup_model');
		$insert_id=$this->Setup_model->update_company_record_by_id();
		if($insert_id==1)
		{
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Admin/company_details');
		}
	}
	//////////// Tax/Vat master   ///////////////////////
	function tax_details()
	{
		$data['title']='Vat Master';
		$data['main_content']='setup/vat_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_tax_details()
	{
		$data['title']='Vat Master';
		$this->load->model('Setup_model');
		$insert_id = $this->Setup_model->add_tax_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Admin/view_tax_list');
		}
	}
	function view_tax_list()
	{
		$data['title']='Vat Master';
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_tax_list();

		$data['main_content']='setup/vat_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_tax()
	{
		$data['title']='Edit Vat Master';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_tax_by_id($id);

		$data['main_content']='setup/vat_edit.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_tax_details()
	{
		$data['title']='Edit Vat Master';
		$gid=$this->input->post('vat_id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_tax_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/view_tax_list');
	}
	////////////////////////////////////////////////////////////
	function packing_type()
	{
		$data['title']='Packing Type';
		$data['main_content']='setup/packing_type_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_packing_type()
	{
		$data['title']='Packing Type';
		$this->load->model('Setup_model');
		$insert_id = $this->Setup_model->add_packing_type();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Admin/view_packing_type_list');
		}
	}
	function view_packing_type_list()
	{
		$data['title']='Packing Type List';
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_packing_type_list();

		$data['main_content']='setup/packing_type_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_packing_type()
	{
		$data['title']='Edit Packing Type';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_packing_type_by_id($id);

		$data['main_content']='setup/packing_type_edit.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_packing_type_details()
	{
		$data['title']='Packing Type';
		$gid=$this->input->post('id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_packing_type_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/view_packing_type_list');
	}
	////////////////////////////////////////////////////////////
	function add_currency()
	{
		$data['title']='Currency Details';
		$data['main_content']='setup/currency_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_currency_data()
	{
		$data['title']='Currency Details';
		$this->load->model('Setup_model');
		$insert_id = $this->Setup_model->add_currency_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Admin/view_currency_list');
		}
	}
	function view_currency_list()
	{
		$data['title']='Currency List';
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_currency_list();

		$data['main_content']='setup/currency_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_currency()
	{
		$data['title']='Edit Currency';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_currency_by_id($id);

		$data['main_content']='setup/currency_edit.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_currency_details()
	{
		$data['title']='Currency';
		$gid=$this->input->post('id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_currency_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/view_currency_list');
	}
	////////////////////////////////////////////////////////////
	function department_details()
	{
		$data['title']='Add Department Details';
		$data['main_content']='setup/department_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_department_data()
	{
		$data['title']='Department Details';
		$this->load->model('Setup_model');
		$insert_id = $this->Setup_model->add_department_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Admin/view_department_list');
		}
	}
	function view_department_list()
	{
		$data['title']='Department List';
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_department_list();

		$data['main_content']='setup/department_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_department()
	{
		$data['title']='Edit Department';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_department_record_by_id($id);

		$data['main_content']='setup/department_edit.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_department_details()
	{
		$data['title']='Department';
		$gid=$this->input->post('id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_department_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/view_department_list');
	}
	//////// Terms & condition ////////
	function add_terms_condition()
	{
		$data['title']='Add Terms Details';
		
		$data['main_content']='setup/terms_conditions.php';
		$this->load->view('includes/template.php',$data);
	} 
	function add_terms_details()
	{
		$data['title']='Terms';

		$this->load->model('Setup_model');
		$this->Setup_model->add_terms_details();

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/list_terms_condition');
	}
	function list_terms_condition()
	{
		$data['title']='Terms List';
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_terms_details();

		$data['main_content']='setup/terms_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_terms_condition()
	{
		$data['title']='Edit Terms';
		$id = $this->uri->segment('3');
		$data['tname'] = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_terms_details_by_id($id);

		$data['main_content']='setup/terms_conditions_edit.php';
		$this->load->view('includes/template.php',$data);
	}
	function update_terms_details()
	{
		$data['title']='Terms';
		$tname=$this->input->post('tname');
		$tid=$this->input->post('id');
		$this->load->model('Setup_model');
		$this->Setup_model->update_terms_details($tid,$tname);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/list_terms_condition');
	}
	//////////// warehouse master   ///////////////////////
	  function add_warehouse()
	  {
	    $data['title']='Add Warehouse Master';
	    $this->load->model('Users_model');
	    $data['emp_records']=$this->Users_model->get_user_list();

	    $data['main_content']='setup/warehouse_master_add.php';
	    $this->load->view('includes/template.php',$data);
	  }

	  function add_warehouse_details()
	  {
	    $this->load->model('Setup_model');
	    $insert_id=$this->Setup_model->add_warehouse_master_data();

	    if($insert_id!='')
	    {
	      $this->session->set_flashdata('success', 'Data Saved Successfully..');
	      redirect('Admin/view_warehouse_list');
	    }
	  }

	  function view_warehouse_list()
	  {
	    $data['title']='Warehouse List';
	    $this->load->model('Setup_model');
	    $data['records']=$this->Setup_model->get_warehouse_list();

	    $data['main_content']='setup/warehouse_master_list.php';
	    $this->load->view('includes/template.php',$data);
	  }
	  function edit_warehouse()
	  {
		$data['title']='Warehouse Master';
		$wid = $this->uri->segment('3');
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_warehouse_by_id($wid);
		$data['emp_records']=$this->Setup_model->get_active_employee_list();
		$data['state_records']=$this->Setup_model->get_state_records();

		$data['main_content']='setup/warehouse_master_edit.php';
		$this->load->view('includes/template.php',$data);
	  }

	  function update_warehouse_details()
	  {
	    $wid=$this->input->post('warehouse_id');

	    $this->load->model('Setup_model');
	    $this->Setup_model->update_warehouse_data($wid);

	    $this->session->set_flashdata('success', 'Data Updated Successfully..');
	    redirect('setup/view_warehouse_list');
	  }
function dbbackup()
	  {
	       // Load the DB utility class
		$this->load->dbutil();
		$date= date('Y-m-d h:i:s');
		// Backup your entire database and assign it to a variable
		$backup = $this->dbutil->backup();

		// Load the file helper and write the file to your server
		$this->load->helper('file');
		//write_file(' /var/www/html/petrostar_erp/mybackup.gz', $backup);

		// Load the download helper and send the file to your desktop
		$this->load->helper('download');
		force_download("catalystdb$date.sql.gz", $backup);
	  }
/***********************************    End CI Controller*************************************/
	////////////////////////////////////////////////////////////
	function add_enquirytype()
	{
		$data['title']='Enquiry Type Details';
		$data['main_content']='setup/enquirytype_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_enquirytype_data()
	{
		$this->load->model('Setup_model');
		$insert_id = $this->Setup_model->add_enquirytype_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Admin/view_enquirytype_list');
		}
	}
	function view_enquirytype_list()
	{
		$data['title']='Enquiry Type List';
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_enquirytype_list();

		$data['main_content']='setup/view_enquirytype_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_enquirytype()
	{
		$data['title']='Edit Enquiry Type';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_enquirytype_by_id($id);

		$data['main_content']='setup/edit_enquirytype.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_enquirytype_details()
	{
		$data['title']='Enquiry Type';
		$gid=$this->input->post('id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_enquirytype_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/view_enquirytype_list');
	}
	////////////////////////////////////////////////////////////
	//////////////////////////payment terms//////////////////////////////////
	function add_paymentterms()
	{
		$data['title']='Payment Terms Details';
		$data['main_content']='setup/paymentterms_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_paymentterms_data()
	{
		$this->load->model('Setup_model');
		$insert_id = $this->Setup_model->add_payment_terms_data();

		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Admin/view_paymentterms_list');
		}
	}
	function view_paymentterms_list()
	{
		$data['title']='Payment Terms List';
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_payment_terms_list();

		$data['main_content']='setup/view_paymentterms_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_paymentterms()
	{
		$data['title']='Edit Payment Terms';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_payment_terms_by_id($id);

		$data['main_content']='setup/edit_payment_terms.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_payment_terms_data()
	{
		$data['title']='Payment Terms';
		$gid=$this->input->post('id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_payment_terms_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/view_paymentterms_list');
	}
	////////////////////////////////////////////////////////////
	////////////////////////// subcategory //////////////////////////////////
	function add_subcategory()
	{
		$data['title']='Subcategory Details';
		$data['main_content']='setup/subcategory_add.php';
		$this->load->view('includes/template.php',$data);
	}
	function add_subcategory_data()
	{
		$this->load->model('Setup_model');
		$insert_id = $this->Setup_model->add_subcategory_data();
		if($insert_id!=''){
			$this->session->set_flashdata('success', 'Data Saved Successfully..');
			redirect('Admin/view_subcategory_list');
		}
	}
	function view_subcategory_list()
	{
		$data['title']='Subcategory List';
		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_subcategory_list();

		$data['main_content']='setup/view_subcategory_list.php';
		$this->load->view('includes/template.php',$data);
	}
	function edit_subcategory()
	{
		$data['title']='Edit Subcategory';
		$id = $this->uri->segment('3');

		$this->load->model('Setup_model');
		$data['records']=$this->Setup_model->get_subcategory_by_id($id);

		$data['main_content']='setup/edit_subcategory.php';
		$this->load->view('includes/template.php',$data);
	}

	function update_subcategory_data()
	{
		$data['title']='Subcategory';
		$gid=$this->input->post('id');

		$this->load->model('Setup_model');
		$this->Setup_model->update_subcategory_data($gid);

		$this->session->set_flashdata('success', 'Data Updated Successfully..');
		redirect('Admin/view_subcategory_list');
	}
	////////////////////////////////////////////////////////////

}
?>

<?php

date_default_timezone_set('Asia/Kolkata');

class Accounts extends CI_Controller {

	function __construct() {
		parent::__construct();
		$this->is_logged_in();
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
	
	function get_account_balance()
	{
		$account_id = $this->input->post('account_id');
		$vdate = date('Y-m-d',strtotime($this->input->post('today')));
		$this->load->model('Accounts_model');
		$res = $this->Accounts_model->get_account_balance($account_id,$vdate);
		echo $res;
	}
	
    	//////////////////////////////// Account group starts ////////////////////////////////

  function view_account_group_form()
  {  	
    $data['title']='Account Group';
    $this->load->model('Accounts_model');
    $data['parent_records'] = $this->Accounts_model->get_account_group_parent();
    $data['section_records'] = $this->Accounts_model->get_account_section();
    $data['main_content'] = 'Accounts/account_group_addition.php';
    $this->load->view('includes/template',$data);
  }

  function account_group_list()
  {
    $data['title']='Account Group';
    $this->load->model('Accounts_model');
    $data['account_records'] = $this->Accounts_model->get_account_group_list();
    $data['main_content'] = 'Accounts/list_account_group_addition.php';
    $this->load->view('includes/template',$data);
  }

  function add_account_group_records() {
    $data['title']='Account Group';
    $this->load->model('Accounts_model');
    $flag=$this->Accounts_model->add_account_group_addition();
    if($flag == 0)
    {
      $this->session->set_flashdata('success','Record Successfully Saved');
      redirect('Accounts/account_group_list');
    }
    else
    {
      $this->session->set_flashdata('error','Account Name Already Exist');
      redirect('Accounts/account_group_list');
    }
  }

  function edit_account_group_form(){
    $data['title']='Account Group';
    $this->load->model('Accounts_model');
    $data['parent_records'] = $this->Accounts_model->get_account_group_parent();
    $data['section_records'] = $this->Accounts_model->get_account_section();
    $data['acc_grp_records'] = $this->Accounts_model->get_account_group_list_by_id();
    $data['main_content'] = 'Accounts/edit_account_group_addition.php';
    $this->load->view('includes/template',$data);
  }

  function update_account_grp_records() {
    $data['title']='Account Group';
    $this->load->model('Accounts_model');
    $insert_id= $this->Accounts_model->update_account_group();
    if($insert_id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('Accounts/account_group_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('Accounts/account_group_list');
    }
  }

  function delete_group()
  {
    $data['title']='Account Group';
    $id = $this->input->post('post_id');
    $this->load->model('Accounts_model');
    $res=$this->Accounts_model->delete_group_record($id);
    echo $res;
  }
  //////////////////////////////// Account group end ////////////////////////////////

  ///////////////////////////// General Ledger Account starts ////////////////////////////

  function view_general_ledger_account_form() {
    $data['title']='General Ledger Account';
    $this->load->model('Accounts_model');
    $data['account_records'] = $this->Accounts_model->get_account_group();
    $data['customer_records'] = $this->Accounts_model->get_customer_record();
    $data['supplier_records'] = $this->Accounts_model->get_supplier_record();
    $data['main_content'] = 'Accounts/general_ledger_account.php';
    $this->load->view('includes/template',$data);
  }

  function edit_general_ledger_account_form() {
    $data['title']='General Ledger Account';
    $this->load->model('Accounts_model');
    $data['account_records'] = $this->Accounts_model->get_account_group();
    $data['gen_ledger_records'] = $this->Accounts_model->get_general_ledger_list_by_id();
    //	$data['opening_balance'] = $this->Accounts_model->get_opening_balance_by_id();
    $data['main_content'] = 'Accounts/general_ledger_account_edit.php';
    $this->load->view('includes/template',$data);
  }

  function list_general_ledger_account_form() {
    $data['title']='General Ledger Account';
    $this->load->model('Accounts_model');
    $data['ledger_records'] = $this->Accounts_model->get_general_ledger_list();
    $data['main_content'] = 'Accounts/general_ledger_account_list.php';
    $this->load->view('includes/template',$data);
  }

  function add_general_ledger_records() {
    $data['title']='General Ledger Account';
    $user_id = $this->input->post('ac_name');
    $acc_type= $this->input->post('account_type');
    if($acc_type=='OTHER') {
      $account_name= $this->input->post('ac_name');
      $user_id='';
    }
    else if($acc_type=='CUS') {
      $user_id = $this->input->post('acc_type');
      //	$this->load->helper('finance_helper.php');
      //	$account_name = get_name_record($acc_type,$user_id);
      $account_name= $this->input->post('CUS');
      $customer_id= $this->input->post('CUS');
    }
    else if ($acc_type=='SUPP') {
      $user_id = $this->input->post('acc_type');
      $account_name= $this->input->post('SUPP');
    }
    $this->load->model('Accounts_model');
    $insert_id=$this->Accounts_model->add_general_leadger();

    if($flag == 0)
    {
      $this->session->set_flashdata('success','Record Successfully Saved');
      redirect('Accounts/list_general_ledger_account_form');
    }
    else
    {
      $this->session->set_flashdata('error','Ward No/Name Already Exist');
      redirect('Accounts/list_general_ledger_account_form');
    }
  }

  function update_general_ledger_records() {
    $data['title']='General Ledger Account';
    $this->load->model('Accounts_model');
    $insert_id= $this->Accounts_model->update_general_ledger();
    if($insert_id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('Accounts/list_general_ledger_account_form');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('Accounts/list_general_ledger_account_form');
    }
  }

  function delete_ledger_record() {
    $data['title']='General Ledger Account';
    $id = $this->input->post('account_id');
    $this->load->model('Accounts_model');
    $res=$this->Accounts_model->delete_ledger($id);
    echo $res;
  }
  
  /////////////////////// contra_entry_add start  //////////////////////
  function add_contra_entry()
  { //in use
    $data['title'] = "Add Contra Entry";
    $this->load->model('Accounts_model');
    $data['sundry_detors_records'] =$this->Accounts_model->get_all_general_ledger_accounts();
    $data['credit_records'] =$this->Accounts_model->get_all_general_ledger_accounts(); 
    $data['main_content']='Accounts/contra_entry_add.php';
    $this->load->view('includes/template',$data);
  }

  function add_contra_entry_details(){  //in use
    $data['title'] = "Add Contra Entry";
    $this->load->model('Accounts_model');
    $id=$this->Accounts_model->add_contra_entry();
    if($id!='')
    $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('accounts/list_contra_entry');
  }

  function list_contra_entry(){ //in use
    $data['title'] = "Contra Entry List";
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['records']=$this->Accounts_model->get_contra_entry_records($data['from'],$data['to']);
    $data['main_content']='Accounts/contra_entry_list.php';
    $this->load->view('includes/template',$data);
  }
  /////////////////////////////////////////////////////////
  
  /////////////////////// journal start  //////////////////////
  function journal()
  { //in use
    $data['title'] = "Add Journal Entry";
    $this->load->model('Accounts_model');
    $data['sundry_detors_records'] =$this->Accounts_model->get_general_ledger_accounts('Expense','');
    $data['credit_records'] =$this->Accounts_model->get_general_ledger_accounts('Liabilities',''); 
    $data['main_content']='Accounts/journal_add.php';
    $this->load->view('includes/template',$data);
  }

  function add_journal_details(){  //in use
    $data['title'] = "Journal";
    $this->load->model('Accounts_model');
    $id=$this->Accounts_model->add_journal();
    if($id!='')
    $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('accounts/view_journal_list');
  }

  function view_journal_list(){ //in use
    $data['title'] = "Journal List";
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['records']=$this->Accounts_model->get_journal_records($data['from'],$data['to']);
    $data['main_content']='Accounts/journal_list.php';
    $this->load->view('includes/template',$data);
  }
  /////////////////////////////////////////////////////////
  
  
   /////////////////////////////////// Debit Note Start////////////////////////////////////////
  function add_debit_note()
  { //in use
    $data['title'] = "Debit Note";
    $this->load->model('Accounts_model');
    $data['sundry_detors_records'] =$this->Accounts_model->get_general_ledger_accounts('Expense','');
    $data['credit_records'] =$this->Accounts_model->get_general_ledger_accounts('Liabilities',''); 
    $data['main_content']='Accounts/debit_note';
    $this->load->view('includes/template',$data);
  }

  function add_debit_note_details(){  //in use
    $data['title'] = "Debit Note";
    $this->load->model('Accounts_model');
    $id=$this->Accounts_model->add_debit_note();
    if($id!='')
    $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('accounts/view_debit_note_list');
  }

  function view_debit_note_list(){ //in use
    $data['title'] = "Debit Note";
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['debit_note']=$this->Accounts_model->get_debit_note_records($data['from'],$data['to']);
    $data['main_content']='Accounts/debit_note_list';
    $this->load->view('includes/template',$data);
  }

  function edit_debit_note() //in use
  {
    $data['title'] = "Edit Debit Note";
    $this->load->model('Accounts_model');
    $data['debit_note_edit']=$this->Accounts_model->get_debit_note_records_by_id();
    $data['main_content']='Accounts/edit_debit_note';
    $this->load->view('includes/template',$data);
  }
  function update_debit_note() //in use
  {
    $this->load->model('Accounts_model');
    $id= $this->Accounts_model->update_debit_note();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_debit_note_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/get_edit_debit_note');
    }
  }
  /////////////////////////////////// Debit Note End////////////////////////////////////////

  /////////////////////////////////// Credit Note Start////////////////////////////////////////

  function credit_note(){ //in use
    $data['title'] = "Credit Note";
    $this->load->model('Accounts_model');
    $data['sundry_detors_records'] =$this->Accounts_model->get_general_ledger_accounts('','Income');
    $data['credit_records'] =$this->Accounts_model->get_general_ledger_accounts('Assets',''); 
	
    $data['main_content']='Accounts/credit_note';
    $this->load->view('includes/template',$data);
  }

  function add_credit_note(){ //in use
    $data['title'] = "Credit Note";
    $this->load->model('Accounts_model');
    $id=$this->Accounts_model->add_credit_note();
    if($id!='')
    $this->session->set_flashdata('success', 'Record Successfully Saved');
    redirect('accounts/view_credit_note_list');

  }
 
  function view_credit_note_list(){ //in use
    $data['title'] = "Credit Note";
    if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');

    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }
    $this->load->model('Accounts_model');
    $data['credit_note']=$this->Accounts_model->get_credit_note_records($data['from'],$data['to']);
    $data['main_content']='Accounts/credit_note_list';
    $this->load->view('includes/template',$data);
  }

  function edit_credit_note() //in use
  {
    $data['title'] = "Credit Note";
    $this->load->model('Accounts_model');
    $data['credit_note_edit']=$this->Accounts_model->get_credit_note_records_by_id();
    $data['main_content']='Accounts/edit_credit_note';
    $this->load->view('includes/template',$data);
  }
  function update_credit_note() //in use
  {
    $this->load->model('Accounts_model');
    $id= $this->Accounts_model->update_credit_note();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
      redirect('accounts/view_credit_note_list');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
      redirect('accounts/get_edit_credit_note');
    }
  }

  /////////////////////////////////// Credit Note End////////////////////////////////////////
  
  ///////////////////////////////Receipt Start////////////////////////////////////
  function add_receipt()
  { 
	// in use
	$data['title'] = "Receipt Entry";

	$data['ledger_id']=$this->input->post('occupier_id');
	$d1=date('Y-m-d');
	$data['opening_bal']='';
	
	$this->load->model('Sales_model');
	$data['records']=$this->Sales_model->get_tax_invoice_list();
		
	$this->load->model('Accounts_model');
	$data['sundry_detors_records'] =$this->Accounts_model->get_general_ledger_accounts('2','4');
	$data['sundry_detors_records'] =$this->Accounts_model->get_all_general_ledger_accounts();
	$data['receipt_Creditors'] =$this->Accounts_model->get_general_ledger_accounts('1','3'); //customer

	$data['main_content'] = 'Accounts/receipt_add.php';
	$this->load->view('includes/template',$data);
  }

  function add_receipt_details()
  { // in use
    $data['title'] = "Receipt ";
    $this->load->model('Accounts_model');
    $id=$this->Accounts_model->add_new_receipt();
    if($id!='')
    {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_receipt_list');
    }
  }

  function view_receipt_list() // in use
  {
    $data['title'] = "Receipt List";
    $data['header']=$this->input->post('header');

    if($this->uri->segment(3))
    {
      $data['division_id']=$this->uri->segment(3);
      $data['from']=$this->uri->segment(4);
      $data['to']=$this->uri->segment(5);
    }
    else if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');
    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }

    $this->load->model('Accounts_model');
    $data['receipt']=$this->Accounts_model->get_receipt_list($data['from'],$data['to']);

    $data['main_content']='Accounts/receipt_list.php';
    $this->load->view('includes/template',$data);
  }

  function edit_receipt() // in use
  {
    $data['title'] = "Receipt Edit";
    $this->load->model('accounts/debit_note');
    $data['receipt_records']=$this->debit_note->receipt_records_pmc();

    $this->load->model('vehicle/vehicle_model');
    $data['driver_records']=$this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();

    $data['main_content']='accounts/edit_receipt';
    $this->load->view('includes/template',$data);
  }

  function get_edit_pmc_receipt_data() // in use
  {
    $data['title'] = "Receipt Edit";
    $data['voucher_id']=$this->input->post('voucher_id');
    $data['occupier'] = $this->input->post('occupier');
    $data['division_id']=$this->uri->segment(4);
    $data['from']=$this->uri->segment(5);
    $data['to']=$this->uri->segment(6);
    $this->load->model('accounts/debit_note');
    $data['receipt_records']=$this->debit_note->receipt_records_pmc();

    $this->load->model('vehicle/vehicle_model');
    $data['driver_records']=$this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();

    $data['main_content']='accounts/edit_receipt';
    $this->load->view('includes/template',$data);
  }

  function update_pmc_receipt_data()
  { // in use
    $data['title'] = "Receipt";
    $division_id=trim($this->input->post('division_id'));
    $from=trim($this->input->post('from'));
    $to=trim($this->input->post('to'));

    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_receipt();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
    }
    redirect("accounts/view_receipt_list/".$division_id.'/'.$from.'/'.$to);
  }

  function print_receipt() // in use
  {
    $data['title'] = "Receipt Print";
     $data['header']=$this->input->post('header');    
    $this->load->model('Setup_Model');
    $data['logo_details']=$this->Setup_Model->get_company_master_list();
    
    $this->load->model('Accounts_model');
    $data['receipt']=$this->Accounts_model->transport_receipt_records();
    $this->load->view('Accounts/print/print_receipt',$data);
  }
  
    ///////////////////////////////Payment Start////////////////////////////////////
  function add_payment()
  { 
	// in use
	$data['title'] = "Payment Entry";

	$data['ledger_id']=$this->input->post('occupier_id');
	$d1=date('Y-m-d');
	$data['opening_bal']='';
	
	$this->load->model('Sales_model');
	$data['records']=$this->Sales_model->get_tax_invoice_list();
		
	$this->load->model('Accounts_model');
	$data['sundry_detors_records'] =$this->Accounts_model->get_all_general_ledger_accounts(); //all ledgers
	$data['receipt_Creditors'] =$this->Accounts_model->get_all_general_ledger_accounts(); //bank

	$data['main_content'] = 'Accounts/payment_add.php';
	$this->load->view('includes/template',$data);
  }

  function add_payment_details()
  { // in use
    $data['title'] = "Payment Entry";
    $this->load->model('Accounts_model');
    $id=$this->Accounts_model->add_new_payment();
    if($id!='')
    {
      $this->session->set_flashdata('success', 'Record Successfully Saved');
      redirect('accounts/view_payment_list');
    }
  }

  function view_payment_list() // in use
  {
    $data['title'] = "Payment List";
    $data['header']=$this->input->post('header');

    if($this->uri->segment(3))
    {
      $data['division_id']=$this->uri->segment(3);
      $data['from']=$this->uri->segment(4);
      $data['to']=$this->uri->segment(5);
    }
    else if($this->input->post('from'))
    {
      $data['from']=$this->input->post('from');
      $data['to']=$this->input->post('to');
    }
    else {
      $data['from']=date('Y-m-d');
      $data['to']=date('Y-m-d');
    }

    $this->load->model('Accounts_model');
    $data['receipt']=$this->Accounts_model->get_payment_list($data['from'],$data['to']);

    $data['main_content']='Accounts/payment_list.php';
    $this->load->view('includes/template',$data);
  }

  function edit_payment() // in use
  {
    $data['title'] = "Payment Edit";
    $this->load->model('accounts/debit_note');
    $data['receipt_records']=$this->debit_note->receipt_records_pmc();

    $this->load->model('vehicle/vehicle_model');
    $data['driver_records']=$this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();

    $data['main_content']='accounts/edit_receipt';
    $this->load->view('includes/template',$data);
  }

  function get_edit_payment_data() // in use
  {
    $data['title'] = "Payment edit";
    $data['voucher_id']=$this->input->post('voucher_id');
    $data['occupier'] = $this->input->post('occupier');
    $data['division_id']=$this->uri->segment(4);
    $data['from']=$this->uri->segment(5);
    $data['to']=$this->uri->segment(6);
    $this->load->model('accounts/debit_note');
    $data['receipt_records']=$this->debit_note->receipt_records_pmc();

    $this->load->model('vehicle/vehicle_model');
    $data['driver_records']=$this->vehicle_model->get_driver_records();
    $this->load->model('bags/Bags_master_model');
    $data['user_records']=$this->Bags_master_model->get_user_details();

    $data['main_content']='accounts/edit_receipt';
    $this->load->view('includes/template',$data);
  }

  function update_payment_data()
  { // in use
    $data['title'] = "Payment ";
    $division_id=trim($this->input->post('division_id'));
    $from=trim($this->input->post('from'));
    $to=trim($this->input->post('to'));

    $this->load->model('accounts/debit_note');
    $id= $this->debit_note->update_receipt();
    if($id) {
      $this->session->set_flashdata('success', 'Data Updated successfully');
    }
    else {
      $this->session->set_flashdata('error', 'Record Not Updated !! Duplicate Entry ');
    }
    redirect("accounts/view_receipt_list/".$division_id.'/'.$from.'/'.$to);
  }

  function print_payment() // in use
  {
    $data['title'] = "Payment Print";
     $data['header']=$this->input->post('header');    
    $this->load->model('Setup_Model');
    $data['logo_details']=$this->Setup_Model->get_company_master_list();
    
    $this->load->model('Accounts_model');
    $data['receipt']=$this->Accounts_model->transport_receipt_records();
    $this->load->view('Accounts/print/print_receipt',$data);
  }
  function delete_trans_entry()
  {
        $voucher_code=$this->input->post('voucher_code');   
  	$this->load->model('Accounts_model');
    	$res=$this->Accounts_model->delete_trans_entry($voucher_code);
	echo $res;
  }
  function view_account_transaction_details()
  {
	$data['title'] = "Transactions Details";
        $voucher_id=$this->uri->segment(3);   
        
  	$this->load->model('Accounts_model');
    	$data['res']=$this->Accounts_model->view_account_transaction_details($voucher_id);
    	
    	$data['main_content'] = 'Accounts/account_transaction_details.php';
	$this->load->view('includes/template',$data);
	
  }
  
  //////////////////////////////////////////////////////////
   function get_outstanding_balance()
    {
    	$account_id= $this->input->post('account_id');
	$from_date1= date('Y-m-d',strtotime($this->input->post('from_date')));
	$this->load->helper('myopeningbalance');
        $balance = calculate_todays_opening_bal($from_date1,$account_id);
        echo $balance;
    }
   
    
    ///////////////// Individual ledger /////////////////
    function view_individual_ledger()
{
	$data['title'] = "Report-Individual Ledger Details";
	$data['from_date']=date('01-01-Y');
	$data['to_date']=date('31-12-Y');
	$data['account_id'] ="";

	$this->load->model('Accounts_model');
	$data['account_ledgers']=$this->Accounts_model->get_all_general_ledger_accounts();
	
	$data['ledger_transaction_records'] ="";
	
	$data['main_content'] = 'Reports/account/view_individual_ledger_details';
	$this->load->view('includes/template', $data);
}

function search_individual_ledger_details()
{
	$data['title'] = "Report-Individual Ledger Details";
	$data['from_date']=date('d-m-Y',strtotime($this->input->post('from_date')));;
	$data['to_date']=date('d-m-Y',strtotime($this->input->post('to_date')));
	$data['account_id']=$this->input->post('account_id');
	
	$this->load->model('Accounts_model');
	$data['account_ledgers']=$this->Accounts_model->get_all_general_ledger_accounts();
	
	$data['ledger_transaction_records'] =$this->Accounts_model->get_ledger_report($data['account_id'],$data['from_date'],$data['to_date']);
	
	$data['main_content'] = 'Reports/account/view_individual_ledger_details';
	$this->load->view('includes/template', $data);
}

function print_individual_ledger_account_details()
{
	$data['title'] = "Report-Individual Ledger Details";
	
	$data['from_date']=date('d-m-Y',strtotime($this->input->post('from_date')));;
	$data['to_date']=date('d-m-Y',strtotime($this->input->post('to_date')));
	$data['account_id']=$this->input->post('account_id');
	
	$this->load->model('Setup_model');
	$data['comapny_records']=$this->Setup_model->get_company_master_list();
	
	$this->load->model('Accounts_model');
	$data['account_ledgers']=$this->Accounts_model->get_all_general_ledger_accounts();
	
	$data['ledger_transaction_records'] =$this->Accounts_model->get_ledger_report($data['account_id'],$data['from_date'],$data['to_date']);
	
	$this->load->view('Print/print_individual_ledger_account_details', $data);
}


function export_individual_ledger_account_details()
{
	$data['title'] = "Report-Individual Ledger Details";
	
	$data['from_date']=date('d-m-Y',strtotime($this->input->post('from_date')));;
	$data['to_date']=date('d-m-Y',strtotime($this->input->post('to_date')));
	$data['account_id']=$this->input->post('account_id');
	
	$this->load->model('Setup_model');
	$data['comapny_records']=$this->Setup_model->get_company_master_list();
	
	$this->load->model('Accounts_model');
	$data['account_ledgers']=$this->Accounts_model->get_all_general_ledger_accounts();
	
	$data['ledger_transaction_records'] =$this->Accounts_model->get_ledger_report($data['account_id'],$data['from_date'],$data['to_date']);
	
	$this->load->view('excel_reports/export_individual_ledger_account_details', $data);
}
function get_acc_details() {
        $this->load->model('Accounts_model');
        $data['acc_records'] = $this->Accounts_model->get_acc_details();
        $this->load->view('Ajax/get_acc_details',$data);
    }
    
/***********************************    End CI Controller*************************************/
}
?>

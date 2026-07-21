<?php  date_default_timezone_set('Asia/Kolkata');

class Accounts_model extends CI_Model {


function get_account_balance($account_id,$from_date) {
 
  $query = $this->db->query("select coalesce(two1.opening_sum,0)+coalesce(two.opening,0)as opening_bal from (select r.account_id, Case when opening_bal_type ='Dr' THEN opening_balance ELSE -opening_balance END as opening from general_ledger r where r.account_id='$account_id') as two LEFT JOIN (select account_id,SUM(CASE WHEN drcr_type= 'Dr' THEN amount ELSE (-amount) end) AS opening_sum from voucher_transaction v where cancel=0 and date(v.voucher_date) <= '$from_date' and v.account_id='$account_id' group by account_id) as two1 on (two.account_id=two1.account_id);");
  return $query->row('opening_bal');
}

function get_gen_ledger_detors_records() { // General ledger Accounts Name (Customers)
    
    $query=$this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag where gl.group_no=ag.group_no and group_name='Sundry Debtors' order by account_name; ");
   
    return $query->result();
  }
  
  function get_gen_ledger_creditors_records() { // General ledger Accounts Name 
    
    $query=$this->db->query("select gl.*, ag.group_name from general_ledger gl, account_group ag where gl.group_no=ag.group_no and group_name='Sundry Creditors' order by account_name;");
   
    return $query->result();
  }
  
  function get_general_ledger_by_group($gname)
    {
       $query=$this->db->query("select account_id, account_name from general_ledger gl,account_group ag where gl.group_no=ag.group_no and group_name='$gname'");
    return $query->result();
    }
  function get_general_ledger_accounts($cond1,$cond2)
    {
       $query=$this->db->query("select account_id, account_name from general_ledger gl,account_group ag where gl.group_no=ag.group_no and (sno like '%$cond1%' or sno like '%$cond2%')");
    return $query->result();
    }
    function get_all_general_ledger_accounts()
    {
       $query=$this->db->query("select * from general_ledger order by account_name");
    return $query->result();
    }
    
    function get_cust_account_Id($cid)
    {
       $query=$this->db->query("select account_id from general_ledger where group_no=30 and customer_id='$cid'");
       return $query->row('account_id');
    }
    
    function get_supplier_account_Id($sid)
    {
       $query=$this->db->query("select account_id from general_ledger where group_no=29 and supplier_id='$sid'");
       return $query->row('account_id');
    }
    function view_account_transaction_details($voucher_id)
    {
    	$query=$this->db->query("select voucher_code from voucher_transaction where voucher_id=$voucher_id");
        $vcode =  $query->row('voucher_code');
        
    	$query=$this -> db -> query ("select one.*, two.account_name from(select * from  voucher_transaction where voucher_code='$vcode')as one left join(select account_id, account_name from general_ledger)as two on(one.account_id=two.account_id);");
        return $query -> result();
    }
  ////////////////////////////////// Accounts Group Start ///////////////////////////////////
function get_account_group_list() {
  //	$query = $this->db->query("select one.*, two.group_name as parent from (select * from account_group where parent_group!=0 order by group_code)as one left join (select * from account_group)as two on(one.parent_group=two.group_no) ");
  $query = $this->db->query("select  one.*, two.group_name as parent from (select * from account_group  order by group_code)as one left join (select * from account_group)as two on(one.parent_group=two.group_no) order by group_code;");
  return $query->result();
}

function get_account_group_list_by_id() {
  $g_no = $this->uri->segment('3');
  $query = $this->db->query("select  * from account_group where group_no='$g_no'");
  return $query->result();
}

function get_pandl_value($sno) {
  $query = $this->db->query("select pandl from account_group where group_no='$sno'");
  return $query->row('pandl');
}

function add_account_group_addition() {
  $parent_group=$this->input->post('p_group');
  $sno=$this->input->post('sec_in_account');
  $PandL = $this->get_pandl_value($sno);
  $account_grp=$this->input->post('ac_group');

  $flag=0;
  $query = $this->db->query("select * from account_group where group_name = '$account_grp'");

  if($query->num_rows()>= 1)
  {
    $flag = 1;
    return $flag;
  }

  if($parent_group==0) {
    $parent_group=$this->input->post('sec_in_account');
  }
  else {
    $parent_group=$this->input->post('p_group');
  }
  $data = array(
    'group_name' => $this->input->post('ac_group'),
    'pandl' => $PandL,
    'sno' => $sno,
    'parent_group' =>$parent_group,
    'isdeleteable' => 'Y'
  );
  $this->db->insert('account_group', $data);
  $insert_id = $this->db->insert_id();
  if($insert_id) {
    $num=$insert_id % 100000;
    $digit=sprintf("%1$08d",$num);
    $group_code= ''.$digit;
    $this->db->query("update account_group set group_code = '$group_code' where group_no = $insert_id");

    $user_se_id=$this->session->userdata('session_id');
  $uid = $this->session->userdata('user_id');
    $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
    $ci = get_instance();
    $ci->load->helper('log');
    $log_msg=add_log_entry($uid,1,$page_name[1],'account_group','group_no',$insert_id);
    return $flag;
  }
}

function update_account_group() {
  $parent_group=$this->input->post('p_group');
  $sno=$this->input->post('sec_in_account');
  $PandL = $this->get_pandl_value($sno);
  if($parent_group==0) {
    $parent_group=$this->input->post('sec_in_account');
  }
  else {
    $parent_group=$this->input->post('p_group');
  }
  $g_id=$this->input->post('ag_id');

  $data = array(
    'group_name' => $this->input->post('ac_group'),
    'pandl' => $PandL,
    'sno' => $sno,
    'parent_group' =>$parent_group,
  );
  $this->db->where('group_no',$g_id);
  $this->db->update('account_group', $data);
  $insert_id = $g_id;
  if($insert_id) {
    $user_se_id=$this->session->userdata('session_id');
  $uid = $this->session->userdata('user_id');
    $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
    $ci = get_instance();
    $ci->load->helper('log');
    $log_msg=add_log_entry($uid,2,$page_name[1],'account_group','group_no',$insert_id);
    return $insert_id;
  }
}

function get_account_group_parent() {
  $query = $this->db->query("select * from account_group where parent_group!=0 ");
  return $query->result();
}

function get_account_section() {
  $query = $this->db->query("select * from account_group where parent_group=0 ");
  return $query->result();
}

function get_acc_group_record($id)
{
  $query=$this->db->query("select group_name from account_group where group_no='$id'");
  return $query->row('group_name');
}


function delete_group_record($id)
{
  $group ="group_no :" .$this -> get_acc_group_record($id);
  $this -> db -> where('group_no', $id);
  $res=$this->db->delete('account_group');
  if($res){
    $user_se_id=$this->session->userdata('session_id');
  $uid = $this->session->userdata('user_id');
    $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
    $ci = get_instance();
    $ci->load->helper('log');
    $log_msg=add_log_entry($uid,3,$page_name[1],'account_group','group_no',$id);

    return true;
  }
  else {
    return false;
  }

}

///////////////////////////////// Accounts Group End //////////////////////////////////

/*------------------------------ General ledger Starts -----------------------------*/
function get_account_group() {
  //	$query = $this->db->query("select * from account_group where parent_group!=0");
  $query = $this->db->query(" select * from account_group where parent_group!=0 order by group_name asc;");
  return $query->result();
}

function get_general_ledger_list() { //general ledger list
  $query = $this->db->query("select a.*,g.group_name from general_ledger a,account_group g where a.group_no = g.group_no order by account_id ");
  return $query->result();
}
function get_ledger_list() {
  //$to_date=$this->input->post('to_date');
  //$from_date=$this->input->post('from_date');
  $query = $this->db->query("select * from ledger_master l,transactions_type t where t.trans_id=l.ledger_type ");
  return $query->result();
}

function get_general_ledger_list_by_id() { //general ledger for edit
  $gn_led = $this->uri->segment('3');
  $query = $this->db->query("select  * from general_ledger where account_id='$gn_led'");
  return $query->result();
}

function get_opening_balance_by_id() {
  $gn_led = $this->uri->segment('3');
  $query = $this->db->query("select * from  voucher_transaction t where t.account_id='$gn_led'");
  return $query->result();
}

function get_gl_code_count($group_no) {
  $query = $this->db->query("select count(*)+1 as tcount from general_ledger where group_no='$group_no' ");
  return $query->row('tcount');
}

function get_customer_record(){ //in use
  $query = $this->db->query("select customer_id as occupier_id, cust_name as occu_name from customer_master");
  return $query->result();
}

function get_supplier_record(){ // in use
 // $query = $this->db->query("select supp_id,supp_name from supplier_data_entity");
 // return $query->result();
 return true;
}

function get_bank_records(){ // in use
  $query = $this->db->query("select account_id,account_name from general_ledger where group_no=5 ");
  return $query->result();
}

function get_cash_records(){ // in use
  $query = $this->db->query("select account_id,account_name from general_ledger where group_no=6 ");
  return $query->result();
}

function add_general_leadger() { //in use
  $account_type=$this->input->post('account_type');
  $ac_group = $this->input->post('ac_group');
  $gl_code = $this->get_gl_code_count($ac_group);

  if($account_type=='CUS'){

    $ac_name = $this->input->post('CUS');
    $acc=explode(',', $ac_name);
    $name= $acc[0];
    $id=$acc[1];
    $s_id="";
  }

  else if ($account_type=='SUPP'){
    $sp_name = $this->input->post('SUPP');
    $acc_sp=explode(',', $sp_name);
    $name= $acc_sp[0];
    $s_id=$acc_sp[1];
    $id="";
  }
  if($account_type=='OTHER') {
    $name= $this->input->post('ac_name');

  }

  $flag=0;
  $query = $this->db->query("select * from general_ledger where account_name = '$name'");

  if($query->num_rows()>= 1)
  {
    $flag = 1;
    return $flag;
  }

  $data = array(
    'gl_code' => $gl_code,
    //	'acc_type_id' => $user_id,
    'customer_id' => $id,
    'supplier_id' => $s_id,
    'account_name' => $name,
    'group_no' => $ac_group,
    'opening_balance'=>$this->input->post('opening_bal'),
    'opening_bal_type'=>$this->input->post('dr_cr_type'),
    'isdeleteable' => 'Y'
  );
  $this->db->insert('general_ledger', $data);
  $insert_id = $this->db->insert_id();
  if($insert_id) {

    $num=$insert_id % 100000;
    $yr = date('Y/m');
    $digit=sprintf("%1$06d",$num);
    $ledger_code= $yr.'/'.$digit;
    $this->db->query("update general_ledger set gl_code = '$ledger_code' where account_id = $insert_id");

    $user_se_id=$this->session->userdata('session_id');
  $uid = $this->session->userdata('user_id');
    $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
    $ci = get_instance();
    $ci->load->helper('log');
    $log_msg=add_log_entry($uid,1,$page_name[1],'general_ledger','account_id',$insert_id);
    return $flag;
  }
}

function update_general_ledger() {  //in use
  $account_id=$this->input->post('account_id');

  $data = array(
    'opening_balance' => $this->input->post('opening_bal'),
    'opening_bal_type'=> $this->input->post('dr_cr_type'),

  );
  $this->db->where('account_id',$account_id);
  $this->db->update('general_ledger', $data);
  if($account_id) {
    $user_se_id=$this->session->userdata('session_id');
  $uid = $this->session->userdata('user_id');
    $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
    $ci = get_instance();
    $ci->load->helper('log');
    $log_msg=add_log_entry($uid,2,$page_name[1],'general_ledger','account_id',$account_id);
    return $account_id;
  }
}
function delete_ledger($id)
{ 
  $this->db->where('account_id', $id);
  $this->db->delete('general_ledger');

  $user_se_id=$this->session->userdata('session_id');
  $uid = $this->session->userdata('user_id');
  $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
  $ci = get_instance();
  $ci->load->helper('log');
  $log_msg=add_log_entry($uid,3,$page_name[1],'general_ledger','account_id',$id);
  return true;
}
  function get_customer_account_id($customer_id)
  {    
      $query=$this->db->query("select account_id from general_ledger where customer_id = '$customer_id'");
      return $query->row('account_id');    
  }
   function get_account_id_using_name($name) { // from general ledger Accounts Name (TDS, security deposite)
    $query=$this->db->query("select account_id from general_ledger where account_name like '%$name%' and customer_id is null ");
    return $query->row('account_id');
  }
  function get_account_code_count ($code,$voucher_type){
    $l1= strlen($code);
    $query=$this->db->query("select coalesce(MAX(SUBSTR(voucher_code,$l1+1,5)),0)as count from voucher_transaction where voucher_code like '$code%' and voucher_type='$voucher_type' ");
    return $query->row('count');
  }
/*--------------------------- General leadger Ends ---------------------------------*/


//////////////////////////////////////  Contra Entry Start/////////////////////////////
function add_contra_entry() 
{ 
        $code_prifix="PVF/N/".date('y')."/";
	$this->load->model('Accounts_model');
	$num = ($this->Accounts_model->get_account_code_count($code_prifix,'N'))+1;
	$digit=sprintf("%1$05d",$num);
	$AccountCode =$code_prifix.$digit;  
	      
        $vdate=$this->input->post('v_date');
        $vtime=$this->input->post('vtime');
        
        /// debit entry 
	for($i=0;$i<count($_POST['debtor']);$i++)
	{
		$debtor=$_POST['debtor'][$i];
		$dr_amount=$_POST['dr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'N',  /// N stands for contra entry
			//'customer_id' => $cust_id,
			'account_id' => $debtor,
			'amount' => $dr_amount,
			'drcr_type' => 'Dr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'N',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	
        // credit entry
        for($i=0;$i<count($_POST['creditor']);$i++)
	{
		$creditor=$_POST['creditor'][$i];
		$cr_amount=$_POST['cr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'N',  /// N stands for contra entry
			//'customer_id' => $cust_id,
			'account_id' => $creditor,
			'amount' => $cr_amount,
			'drcr_type' => 'Cr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'N',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	      
      if($insert_id) {
	$user_se_id=$this->session->userdata('session_id');
  	$uid = $this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($uid,1,$page_name[1],'voucher_transaction','voucher_id',$insert_id);
	return $insert_id;
      }
}


function get_contra_entry_records($from,$to) {  //in use
  $from_date=date('Y-01-01',strtotime($from));
	    $to_date=date('Y-12-31',strtotime($to));
	   
	    $query=$this -> db -> query ("select * from  voucher_transaction where voucher_type='N' and date(voucher_date) between '$from_date' and '$to_date' group by voucher_code order by date(voucher_date) desc, voucher_code desc");
	    return $query -> result();
}
////////////////////////////////////// Contra Entry End//////////////////////////////////

////////////////////////////////////// Journal Start/////////////////////////////
function add_journal() 
{ 
        $code_prifix="PVF/J/".date('y')."/";
	$this->load->model('Accounts_model');
	$num = ($this->Accounts_model->get_account_code_count($code_prifix,'J'))+1;
	$digit=sprintf("%1$05d",$num);
	$AccountCode =$code_prifix.$digit;  
	      
        $vdate=$this->input->post('v_date');
        $vtime=$this->input->post('vtime');
        
        /// debit entry 
	for($i=0;$i<count($_POST['debtor']);$i++)
	{
		$debtor=$_POST['debtor'][$i];
		$dr_amount=$_POST['dr_amount'][$i];


		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'J',  /// J stands for Journal
			//'customer_id' => $cust_id,
			'account_id' => $debtor,
			'amount' => $dr_amount,
			'drcr_type' => 'Dr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'J',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	
        // credit entry
        for($i=0;$i<count($_POST['creditor']);$i++)
	{
		$creditor=$_POST['creditor'][$i];
		$cr_amount=$_POST['cr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'J',  /// J stands for Journal
			//'customer_id' => $cust_id,
			'account_id' => $creditor,
			'amount' => $cr_amount,
			'drcr_type' => 'Cr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'J',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	      
      if($insert_id) {
	$user_se_id=$this->session->userdata('session_id');
  	$uid = $this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($uid,1,$page_name[1],'voucher_transaction','voucher_id',$insert_id);
	return $insert_id;
      }
}


function get_journal_records($from,$to) {  //in use
  $from_date=date('Y-01-01',strtotime($from));
	    $to_date=date('Y-12-31',strtotime($to));
	   
	    $query=$this -> db -> query ("select * from  voucher_transaction where voucher_type='J' and date(voucher_date) between '$from_date' and '$to_date' group by voucher_code order by date(voucher_date) desc, voucher_code desc");
	    return $query -> result();
}
//////////////////////////////////////journal End//////////////////////////////////

//////////////////////////////////////Debit Note Start/////////////////////////////

function add_debit_note() 
{ 
        $code_prifix="PVF/D/".date('y')."/";
	$this->load->model('Accounts_model');
	$num = ($this->Accounts_model->get_account_code_count($code_prifix,'D'))+1;
	$digit=sprintf("%1$05d",$num);
	$AccountCode =$code_prifix.$digit;  
	      
        $vdate=$this->input->post('v_date');
        $vtime=$this->input->post('vtime');
        
        /// debit entry 
	for($i=0;$i<count($_POST['debtor']);$i++)
	{
		$debtor=$_POST['debtor'][$i];
		$dr_amount=$_POST['dr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'D',  /// C stands for debit note
			//'customer_id' => $cust_id,
			'account_id' => $debtor,
			'amount' => $dr_amount,
			'drcr_type' => 'Dr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'D',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	
        // credit entry
        for($i=0;$i<count($_POST['creditor']);$i++)
	{
		$creditor=$_POST['creditor'][$i];
		$cr_amount=$_POST['cr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'D',  /// C stands for debit note
			//'customer_id' => $cust_id,
			'account_id' => $creditor,
			'amount' => $cr_amount,
			'drcr_type' => 'Cr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'D',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	      
      if($insert_id) {
	$user_se_id=$this->session->userdata('session_id');
  	$uid = $this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($uid,1,$page_name[1],'voucher_transaction','voucher_id',$insert_id);
	return $insert_id;
      }
}


function get_debit_note_records($from,$to) {  //in use
  $from_date=date('Y-01-01',strtotime($from));
	    $to_date=date('Y-12-31',strtotime($to));
	   
	    $query=$this -> db -> query ("select * from  voucher_transaction where voucher_type='D' and date(voucher_date) between '$from_date' and '$to_date' group by voucher_code order by date(voucher_date) desc, voucher_code desc");
	    return $query -> result();
}
//////////////////////////////////////Debit Note End//////////////////////////////////

//////////////////////////////////////Credit Note Start/////////////////////////////////

function add_credit_note() 
{ 
	$code_prifix="PVF/C/".date('y')."/";
	$this->load->model('Accounts_model');
	$num = ($this->Accounts_model->get_account_code_count($code_prifix,'C'))+1;
	$digit=sprintf("%1$05d",$num);
	$AccountCode =$code_prifix.$digit;  
	      
        $vdate=$this->input->post('v_date');
        $vtime=$this->input->post('vtime');
        
        /// debit entry 
	for($i=0;$i<count($_POST['debtor']);$i++)
	{
		$debtor=$_POST['debtor'][$i];
		$dr_amount=$_POST['dr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'C',  /// C stands for Credit note
			//'customer_id' => $cust_id,
			'account_id' => $debtor,
			'amount' => $dr_amount,
			'drcr_type' => 'Dr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'C',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	
        // credit entry
        for($i=0;$i<count($_POST['creditor']);$i++)
	{
		$creditor=$_POST['creditor'][$i];
		$cr_amount=$_POST['cr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'C',  /// C stands for Credit note
			//'customer_id' => $cust_id,
			'account_id' => $creditor,
			'amount' => $cr_amount,
			'drcr_type' => 'Cr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'C',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	      
      if($insert_id) {
	$user_se_id=$this->session->userdata('session_id');
  	$uid = $this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($uid,1,$page_name[1],'voucher_transaction','voucher_id',$insert_id);
	return $insert_id;
      }
}

    function get_credit_note_records($from,$to)
    {
	    $from_date=date('Y-01-01',strtotime($from));
	    $to_date=date('Y-12-31',strtotime($to));
	   
	    $query=$this -> db -> query ("select * from  voucher_transaction where voucher_type='C' and date(voucher_date) between '$from_date' and '$to_date' group by voucher_code order by date(voucher_date) desc, voucher_code desc");
	    return $query -> result();
  }
///////////////////////////////////////Credit note End////////////////////////////////////////


  //////////// Add new receipt ///////////////////  
  function add_new_receipt() //in use
  {
  	// receipt entry Cr to customer dr to bank/cash
  	
	$code_prifix="PVF/R/".date('y')."/";
	$this->load->model('Accounts_model');
	$num = ($this->Accounts_model->get_account_code_count($code_prifix,'R'))+1;
	$digit=sprintf("%1$05d",$num);
	$AccountCode =$code_prifix.$digit;  
	$inv_id=$this->input->post('invoice_id');
	 
        $vdate=$this->input->post('v_date');
        $vtime=$this->input->post('vtime');
        
        /// debit entry 
	for($i=0;$i<count($_POST['debtor']);$i++)
	{
		$debtor=$_POST['debtor'][$i];
		$dr_amount=$_POST['dr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'R',  /// R stands for Receipt
			//'customer_id' => $cust_id,
			'account_id' => $debtor,
			'amount' => $dr_amount,
			'drcr_type' => 'Dr',
			'narration' => $this->input->post('narration'),
			'trans_id' => $inv_id,
			'trans_type'=>'R',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	
        // credit entry
        for($i=0;$i<count($_POST['creditor']);$i++)
	{
		$creditor=$_POST['creditor'][$i];
		$cr_amount=$_POST['cr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'R',  /// R stands for Receipt
			//'customer_id' => $cust_id,
			'account_id' => $creditor,
			'amount' => $cr_amount,
			'drcr_type' => 'Cr',
			'narration' => $this->input->post('narration'),
			'trans_id' => $inv_id,
			'trans_type'=>'R',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	      
      if($insert_id) {
	$user_se_id=$this->session->userdata('session_id');
  	$uid = $this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($uid,1,$page_name[1],'voucher_transaction','voucher_id',$insert_id);
	return $insert_id;
      }
    
  }
  
    function get_receipt_list($from,$to)
    {
	    $from_date=date('Y-01-01',strtotime($from));
	    $to_date=date('Y-12-31',strtotime($to));
	   
	    $query=$this -> db -> query ("select * from  voucher_transaction where voucher_type='R' and date(voucher_date) between '$from_date' and '$to_date' group by voucher_code order by date(voucher_date) desc, voucher_code desc");
	    return $query -> result();
  }
  //////////////////////////////////////////////////////////
  
  //////////// Add new Payments ///////////////////  
  function add_new_payment() //in use
  {
  	// receipt entry Cr to customer dr to bank/cash
  	
	$code_prifix="PVF/P/".date('y')."/";
	$this->load->model('Accounts_model');
	$num = ($this->Accounts_model->get_account_code_count($code_prifix,'P'))+1;
	$digit=sprintf("%1$05d",$num);
	$AccountCode =$code_prifix.$digit;  
	      
        $vdate=$this->input->post('v_date');
        $vtime=$this->input->post('vtime');
        
        /// debit entry 
	for($i=0;$i<count($_POST['debtor']);$i++)
	{
		$debtor=$_POST['debtor'][$i];
		$dr_amount=$_POST['dr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'P',  /// P stands for Payment
			//'customer_id' => $cust_id,
			'account_id' => $debtor,
			'amount' => $dr_amount,
			'drcr_type' => 'Dr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'P',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	
        // credit entry
        for($i=0;$i<count($_POST['creditor']);$i++)
	{
		$creditor=$_POST['creditor'][$i];
		$cr_amount=$_POST['cr_amount'][$i];

		$data = array(
			'voucher_code' =>$AccountCode,
			'voucher_date' => date('Y-m-d h:i:s',strtotime("$vdate $vtime")),
			'voucher_type' => 'P',  /// P stands for Payment
			//'customer_id' => $cust_id,
			'account_id' => $creditor,
			'amount' => $cr_amount,
			'drcr_type' => 'Cr',
			'narration' => $this->input->post('narration'),
			'trans_type'=>'P',
			'recordCreatedBy'=>$this->session->userdata('user_id')
		);
		$this->db->insert('voucher_transaction',$data);
		$insert_id = $this->db->insert_id();
	}
	      
      if($insert_id) {
	$user_se_id=$this->session->userdata('session_id');
  	$uid = $this->session->userdata('user_id');
	$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
	$ci = get_instance();
	$ci->load->helper('log');
	$log_msg=add_log_entry($uid,1,$page_name[1],'voucher_transaction','voucher_id',$insert_id);
	return $insert_id;
      }
    
  }
  
    function get_payment_list($from,$to)
    {
	    $from_date=date('Y-01-01',strtotime($from));
	    $to_date=date('Y-12-31',strtotime($to));
	   
	    $query=$this -> db -> query ("select * from  voucher_transaction where voucher_type='P' and date(voucher_date) between '$from_date' and '$to_date' group by voucher_code order by date(voucher_date) desc, voucher_code desc");
	    return $query -> result();
  }
  
  
    function delete_trans_entry($voucher_code)
    {
	    $query=$this -> db -> query ("update voucher_transaction set cancel=1 where voucher_code='$voucher_code' ");
	    return true;
    }
  
  //////////////////////////////////////////////////////////
  
  function get_customer_id_using_accountid($account_id)
  {
    $query=$this->db->query("select if(customer_id ,customer_id, supplier_id) as customer_id from general_ledger where account_id = '$account_id'");
    return $query->row('customer_id');
  }
  
  function get_acc_details() {
	$type = $this->input->post('type');
	
	$query =  $this->db->query("select one.id, concat(coalesce(two.cust_code,''),' ',one.value)as value from (select gl.account_id as id, gl.gl_code, gl.account_name as value, gl.group_no, gl.customer_id, gl.supplier_id, gl.isdeleteable, gl.opening_balance, gl.opening_bal_type, gl.date, ag.group_name from general_ledger gl, account_group ag  where gl.group_no=ag.group_no and ag.group_no='$type') as one left join (select * from customer_master) as two on(one.customer_id=two.customer_id)");
	return $query->result();
}

	function get_ledger_report($acc_id,$from_date,$to_date)
	{
		if($from_date == '')
		{
			return;
		}

		$from_date=date('Y-m-d',strtotime($from_date));
		$to_date=date('Y-m-d',strtotime($to_date));
		$condition="";

		$query= $this->db->query("select one.*, if(one.voucher_type='G',two.invoice_no,three.catalyst_ref_no)as ref_no, if(one.voucher_type='G',two.invoice_date,three.invoice_date)as invoice_date, if(one.voucher_type='G',two.po_code, three.po_number)as po_code from(select v.*,g. account_name,g.opening_balance from general_ledger g,voucher_transaction v where g.account_id=$acc_id and v.account_id=g.account_id and date(v.voucher_date) between '$from_date' and '$to_date' and v.cancel=0 $condition order by v.voucher_date, voucher_id)as one  left join(select g.invoice_no,grn_id,g.invoice_date, o.po_code from GRN_master g, purchase_order o where g.po_id=o.po_id)as two on(one.trans_id=two.grn_id) left join(select * from invoice_master)as three on(one.trans_id=three.invoice_id)" );
		return $query->result();

	}
	function get_cust_id_from_account_id($acc_id)
	{
		$query=$this->db->query("select customer_id from general_ledger where account_id=$acc_id and group_no=8");
		return $query->row('customer_id');
	}
/*********************************  End CI Model **************************************************/
}
?>

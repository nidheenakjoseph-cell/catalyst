<?php

    class amc_model extends CI_Model {
 
        function add_new_amc_enquiry() 
	    {
		
		$enquiry_code =$this->input->post('amc_enq_code');		

        $cust_id = $this->input->post('customer_id');
        if (!empty($this->input->post('inv_no')) ) 
        {
            $inv_no = $this->input->post('inv_no');
        }  
        else{
            $inv_no = '';
        }
		if($cust_id=='new')
		{
			$prifix1='CM';
			$num1 = $this->Setup_model->get_next_code($prifix1,'cust_code','customer_master',3)+1;
			$digit1=sprintf("%1$04d",$num1);
			$Code1 =$prifix1.$digit1;

			$data1 = array(
			'cust_code' => $Code1,
			'cust_name' =>$this->input->post('customer_name'),
			'contact_no'  => $this->input->post('cust_mobile'),
			'email_id' => $this->input->post('cust_email'),
			'created_by'  => $this->session->userdata('user_id'),
			'created_date' =>  date('Y-m-d H:i:s'),
			);
			$this->db->insert('customer_master', $data1);
			//echo $this->db->last_query();exit;
			$customer_id = $this->db->insert_id();
		}
		else
		{
			$customer_id = $cust_id;
		}
	
		$data = array(
            'amc_enq_code'  => $enquiry_code,
            'enq_date'      => date('Y-m-d',strtotime($this->input->post('enq_date'))),
            'revision_date' => date('Y-m-d',strtotime($this->input->post('enq_date'))),
            'cust_id'       => $customer_id,
            'enq_type'      => $this->input->post('enquiry_type'),
            'client_ref'    => $this->input->post('client_ref'),
            'remark'        => $this->input->post('remark'),
            // 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_date'))),
            // 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_date')))  ,
            'created_by'    => $this->session->userdata('user_id'),
            'invoice_no'    => $inv_no,
            'sales_person'  => $this->input->post('user_id'),
            'created_date'  => date('Y-m-d H:i:s'),
			'project_name'  => $this->input->post('project_name')
		);
        
		$this->db->insert('amc_enquiry_master', $data);
		$insert_id = $this->db->insert_id();
        
		$approved=0;
		if($insert_id)
		{     
            $approved=1;
            for ($i = 0; $i < count($_POST['prod_id']); $i++)
            {	    
                try{
                
                $data = array(
                'enquiry_id' => $insert_id,
                'product_id' => $_POST['prod_id'][$i],
                // 'desc' => $_POST['desc'][$i],
				'brand' => $_POST['brand'][$i],
				'capacity' => $_POST['capacity'][$i],
                'quantity'  => $_POST['qty'][$i],
                'approved'  => $approved,
                );
                $this->db->insert('amc_enquiry_transaction', $data);
               
                }
                catch(Exception $e){
                    return 'duplicate';
                }
            }
           
			$this->load->model('Users_model');
			$data['user_records']=$this->Users_model->get_active_user_list();
      
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'amc_enquiry_master','amc_enq_id',$insert_id);
			// /* notification */ 
			// foreach($data['user_records'] as $r)
   			// {
			// 	$notice=add_notification($insert_id,$r->user_id,"New $etype Enquiry Received $enquiry_code","sales/edit_order/$insert_id/0");
			// }
			 /* end notification */
			return $insert_id;
		 }
    }

    function update_enquiry_data() 
       {
		$new_revision= $this->input->post('revision');
        $id          = $this->input->post('amc_enq_id');  
        $query=$this->db->query("delete from amc_enquiry_transaction where enquiry_id=$id"); 
 		
        $enquiry_code =$this->input->post('amc_enq_code');				
		$data = array(
            'amc_enq_code'  => $enquiry_code,
            'enq_date'      => date('Y-m-d',strtotime($this->input->post('enq_date'))),
            'revision_date' => date('Y-m-d',strtotime($this->input->post('enq_date'))),
            'cust_id'       => $this->input->post('cust_id'),
            'enq_type'      => $this->input->post('enquiry_type'),
            'client_ref'    => $this->input->post('client_ref'),
            'remark'        => $this->input->post('remark'),
            // 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_date'))),
            // 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_date')))  ,
            'created_by'    => $this->session->userdata('user_id'),
            'invoice_no'    => $this->input->post('inv_no'),
            'sales_person'  => $this->input->post('user_id'),
			'project_name'  => $this->input->post('project_name'),
            'created_date'  => date('Y-m-d H:i:s')
		);
		$this->db->where('amc_enq_id',$id);
		$res = $this->db->update('amc_enquiry_master', $data);
        
		$allowedExts = array("jpeg","jpg","png","doc","pdf");
		$data['file_name']=$_FILES["other_file"]["name"];
		$temp = explode(".", $_FILES["other_file"]["name"]);
		$extension = end($temp);
		if (($_FILES["other_file"]["size"] < 15728640) && in_array($extension, $allowedExts))
		{
		      if ($_FILES["other_file"]["error"] > 0)
		      {
			$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
		      }
		      else
		      {
				$timestamp1=time();
				$file_tmp = $_FILES["other_file"]["tmp_name"];
				$other_file = $timestamp1."_".$_FILES['other_file']['name'];			
				move_uploaded_file($file_tmp,"/home/webadmin/gen/bsg_erp/public/uploded_documents/".$other_file);
				$query=$this->db->query("update amc_enquiry_master set other_file='$other_file' where amc_enq_id=$id");
		      }
		} 
		if($res)
		{		    

				for ($i = 0; $i < count($_POST['prod_id']); $i++)
				{	
					$data = array(
						'enquiry_id' => $id,
						'product_id' => $_POST['prod_id'][$i],
						'brand' => $_POST['brand'][$i],
						'capacity' => $_POST['capacity'][$i],
						'quantity'  => $_POST['qty'][$i],
						);
					      
					      $this->db->insert('amc_enquiry_transaction', $data);
			    }
		
                
			
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,2,$page_name[1],'amc_enquiry_master','amc_enq_id',$id);
			return true;
		}
	}
	
    function get_enquiry_list()
	{
		$query=$this->db->query("select * from amc_enquiry_master  e, customer_master c where e.cust_id=c.customer_id order by enq_date desc, amc_enq_code desc");
		//echo $this->db->last_query();exit;
        return $query->result();
	}
    function get_enquiry_record_by_id($id)
	{
		$query=$this->db->query("select e.*, c.cust_code, c.cust_name from amc_enquiry_master e, customer_master c where e.cust_id=c.customer_id and amc_enq_id='$id' ");
		return $query->result();
	}
    function get_enquiry_trans_by_id($id)
	{
		$query=$this->db->query("select * from amc_enquiry_transaction where enquiry_id='$id'");
        return $query->result();
	}
    function get_amc_enquiry_list_for_qtn()
	{
		$query=$this->db->query("select * from amc_enquiry_master  e, customer_master c where e.cust_id=c.customer_id and feasibility in(1,2) and cancelled=0 and order_status=0 order by enq_date desc");
		return $query->result();
	}
    function get_enquiry_trans_for_quote($enq_id){
		$query=$this->db->query("select * from amc_enquiry_transaction  where enquiry_id='$enq_id'");
		return $query->result();
	}
    function get_amc_enquiry_record_by_id($id)
	{
		$query=$this->db->query("select e.*, c.cust_code, c.cust_name from amc_enquiry_master e, customer_master c where e.cust_id=c.customer_id and amc_enq_id='$id' ");
		return $query->result();
	}
    	//// Quotation start /////////////
	function add_quotation_data()
	{
		//echo '<pre>';print_r($_POST);exit;
		
		$enq_id = $this->input->post('enq_id');
		$enq_type = $this->input->post('enq_type');
		$code = $this->input->post('qcode');
		$cp_select=$this->input->post('cp_select');
		$data = array(
		'quotation_code' => $code,
		'quotation_date' => date('Y-m-d',strtotime($this->input->post('qdate'))),
		'revision_date'=> date('Y-m-d',strtotime($this->input->post('qdate'))),
		'enq_master_id' => $enq_id,
		'customer_id' => $this->input->post('customer_id'),
		'sub_total' => $this->input->post('sub_total'),
		'vat_amt' => $this->input->post('vat_amt'),
		'vat_percent' => $this->input->post('vat_percent'),
		'discount_percent' =>$this->input->post('discount'),
		'discount' => $this->input->post('discount_amt'),
		'currency_id' => $this->input->post('cid'),
		'currency_rate' => $this->input->post('crate'),		
		'grand_total' => $this->input->post('grand_total'),
		'payment_term' => $this->input->post('term1'),
		
		// 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_datea'))),
        // 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_datea')))  ,
		'validity'       => $this->input->post('validity'),
		'scope_work'     =>$this->input->post('scope_work'),
		'project_name'   =>$this->input->post('project_name'),
		'billing_addr'   => $this->input->post('billing_addr1'),
		'billing_city'   => $this->input->post('billing_city'),
		'billing_state'  => $this->input->post('billing_state'),
		'billing_pincode'=> $this->input->post('billing_po'),
		'billing_country'=> $this->input->post('billing_country'),
		'service_scheme' => $this->input->post('service_scheme'),	
		'bank_id' 		 =>  $this->input->post('bank'),
		'comp_id'  		 => $this->input->post('cmp_id'),		
		'cp_name' => $this->input->post("cp_name$cp_select"),
		'cp_mobile' => $this->input->post("cp_mobile$cp_select"),
		'cp_email' => $this->input->post("cp_email$cp_select"),
		'sales_person'=>$this->input->post('user_id'),	
		'created_by' => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d H:i:s')
		);
		$this->db->insert('amc_quotation_master', $data);
		$insert_id = $this->db->insert_id();
		
		if($this->input->post("cp_new$cp_select")==1)
		{
			$data = array(
			'cust_id' =>$this->input->post('customer_id'),
			'cp_name' => $this->input->post("cp_name$cp_select"),
			'cp_mobile' => $this->input->post("cp_mobile$cp_select"),
			'cp_email' => $this->input->post("cp_email$cp_select"),
		    );
	      	$this->db->insert('customer_contact_person', $data);
	    }
	        
		$query=$this->db->query("update amc_enquiry_master set order_status=1 where amc_enq_id=$enq_id");
		
		if($insert_id)
		{	
			
				for ($i = 0; $i < count($_POST['product_id']); $i++)
		        {		
			      $data1 = array(
					'quote_master_id' => $insert_id,
					'product_id' => $_POST['product_id'][$i],
                   // 'desc'  	=> $_POST['desc'][$i],
					'brand' 	=> $_POST['brand'][$i],
					'capacity' 	=> $_POST['capacity'][$i],
					'quantity'   => $_POST['qty'][$i],	
					//'balance_qty'=> $_POST['qty'][$i],	
					'price'      => $_POST['price'][$i],
					//'dis_per'    => $_POST['dis_per'][$i],
					//'dis_val'    => $_POST['dis_val'][$i],
					'total'  	 => $_POST['total'][$i],
			      );
				 
			     $this->db->insert('amc_quotation_transaction', $data1);	
				
				}

                
                
			$data3 = array(
			'enq_id' => $enq_id,
			'status' => "Quotation generated $code",
			'status_date' =>  date('Y-m-d H:i:s'),
			);
			$this->db->insert('sales_order_status', $data3);
			
			$this->load->model('Users_model');
			$data['user_records']=$this->Users_model->get_active_user_list();
      
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'amc_quotation_master','quote_id',$insert_id);
			/* notification */ 
			foreach($data['user_records'] as $r)
   			{
				$notice=add_notification($insert_id,$r->user_id,"AMC Quotation generated $code","amc/edit_quotation/$insert_id/1/0");
			}
			 /* end notification */
		}
		return $insert_id;
	}


    function update_quotation_data()
	{
        $enq_id = $this->input->post('enq_id');
		$enq_type = $this->input->post('enq_type');
		$code = $this->input->post('qcode');
		$cp_select=$this->input->post('cp_select');
        $qid = $this->input->post('qid');
		//echo '<pre>';print_r($this->input->post());exit;
		$data = array(
		'quotation_code' => $code,
		'quotation_date' => date('Y-m-d',strtotime($this->input->post('qdate'))),
		'revision_date'=> date('Y-m-d',strtotime($this->input->post('qdate'))),
		'enq_master_id' => $enq_id,
		'customer_id' => $this->input->post('customer_id'),
		'sub_total' => $this->input->post('sub_total'),
		'vat_amt' => $this->input->post('vat_amt'),
		'vat_percent' => $this->input->post('vat_percent'),
		'discount_percent' =>$this->input->post('discount'),
		'discount' => $this->input->post('discount_amt'),
		'currency_id' => $this->input->post('cid'),
		'currency_rate' => $this->input->post('crate'),		
		'grand_total' => $this->input->post('grand_total'),
		'payment_term' => $this->input->post('term1'),
		'comp_id'  => $this->input->post('cmp_id)'),
		// 'amc_start_date'=> date('Y-m-d',strtotime($this->input->post('amc_start_date'))),
        // 'amc_end_date'  => date('Y-m-d',strtotime($this->input->post('amc_end_date')))  ,
		'validity' => $this->input->post('validity'),
		'scope_work' =>$this->input->post('scope_work'),
		'billing_addr' => $this->input->post('billing_addr1'),
		'billing_city' => $this->input->post('billing_city'),
		'billing_state' => $this->input->post('billing_state'),
		'billing_pincode' => $this->input->post('billing_po'),
		'billing_country' => $this->input->post('billing_country'),
		'service_scheme' => $this->input->post('service_scheme'),	
		'bank_id' =>  $this->input->post('bank'),
		
		'cp_name' => $this->input->post("cp_name$cp_select"),
		'cp_mobile' => $this->input->post("cp_mobile$cp_select"),
		'cp_email' => $this->input->post("cp_email$cp_select"),
		'sales_person'=>$this->input->post('user_id'),	
		'created_by' => $this->session->userdata('user_id'),
		'created_date' => date('Y-m-d H:i:s')
		);
		

        $this->db->where('quote_id',$qid);
		$insert_id = $this->db->update('amc_quotation_master', $data);
		
        $this->db->query("delete from amc_quotation_transaction where quote_master_id=$qid"); 
        $this->db->query("delete from amc_workscope_quot where quote_master_id=$qid"); 
		
		
		if($insert_id)
		{	
			
				for ($i = 0; $i < count($_POST['product_id']); $i++)
		        {		
			      $data1 = array(
					'quote_master_id' => $qid ,
					'product_id' => $_POST['product_id'][$i],                   
					'brand' => $_POST['brand'][$i],
					'capacity' => $_POST['capacity'][$i],
					'quantity'   => $_POST['qty'][$i],	
					'price'      => $_POST['price'][$i],
					'total'  	 => $_POST['total'][$i],
			      );
				 
			     $this->db->insert('amc_quotation_transaction', $data1);	
				
				}

                
                
			
		}
		return $insert_id;
	}
    function get_quotation_list()
	{
		$query=$this->db->query("select e.*, c.cust_code, c.cust_name,i.amc_enq_code, i.enq_date, i.client_ref, i.enq_type from amc_quotation_master  e, customer_master c,amc_enquiry_master i  where e.customer_id=c.customer_id and e.enq_master_id=i.amc_enq_id and approval=0 order by quotation_date desc, quotation_code desc");
        return $query->result();
	}
    function get_quotation_master_by_id($id)
	{	
		$query=$this->db->query("select one.*, two.*, three.user_name, three.contact_no, four.currabrev from (select e.*,  c.cust_code, c.cust_name,c.trn_no, i.amc_enq_code, i.enq_date, i.client_ref,i.enq_type from amc_quotation_master  e, customer_master c, amc_enquiry_master i where e.customer_id=c.customer_id and e.enq_master_id=i.amc_enq_id and quote_id='$id')as one left join(select * from company_bank_details)as two on(one.bank_id=two.bid) left join(select * from users)as three on(one.sales_person=three.user_id) left join(select id,currabrev from currency_master)as four on(one.currency_id=four.id)");
        return $query->result();
	}
    function get_quotation_tr_by_id($id)
	{
		$query=$this->db->query("select * from amc_quotation_transaction where quote_master_id='$id'  ");
		//echo $this->db->last_query();exit;
        return $query->result();
	}
    function get_quotation_scope_by_id($id){
        $query=$this->db->query("select * from amc_workscope_quot where quote_master_id='$id'");
       
        return $query->result();

    }
    function get_amc_quotations_for_invoice()
	{
		$query=$this->db->query("SELECT e.*, c.cust_code, c.cust_name, u.user_name FROM amc_quotation_master e LEFT JOIN customer_master c ON e.customer_id = c.customer_id LEFT JOIN users u ON e.created_by = u.user_id WHERE e.invoice_id = 0 ORDER BY e.quotation_date DESC;");
		//echo $this->db->last_query();exit;
        return $query->result();
	}
    function get_amc_quotation_balance_tr_by_id($id,$rev)
	{
		$query = $this->db->query("SELECT * FROM amc_quotation_transaction  WHERE quote_master_id = '$id' AND trans_revision = '$rev'  ORDER BY CAST(srn AS INTEGER), srn ASC;");
		return $query->result();
	}
    	
	function add_invoice_data()
	{
		$type = $this->input->post('inv_type');
  		$prifix=$type.date('y');
   		//$lnt= strlen($prifix)+2;
		$this->load->model('Setup_model');
		$numm = $this->Setup_model->get_next_code($prifix,'invoice_code','amc_invoice_master',7);
		$num = intval($numm)+1;		
		$digit=sprintf("%1$04d",$num);
		$code =$prifix.date('m').$digit;

		$data = array(
			'invoice_code' 		=> $this->input->post('invcode'),
			'invoice_date' 		=> date('Y-m-d',strtotime($this->input->post('invdate'))),
			'enq_id'			=> $this->input->post('enq_id'),
			'quote_id'			=> $this->input->post('qid'),
			'customer_id' 		=> $this->input->post('customer_id'),
			'delivery_to'		=>$this->input->post('customer_id'),
			'sub_total' 		=> $this->input->post('sub_total'),
			'discount_percent' 	=>$this->input->post('discount'),
			'discount_amt' 		=> $this->input->post('discount_amt'),
			'vat_amt' 			=> $this->input->post('vat_amt'),
			'vat_percent' 		=> $this->input->post('vat_percent'),	
			'grand_total' 		=> $this->input->post('grand_total'),			
			'currency_id' 		=>$this->input->post('cid'),
			'currency_rate' 	=> $this->input->post('crate'),
			'paid_amt' 			=> $this->input->post('received_amt'),
			'received_percent' 	=> $this->input->post('received_percent'),
			'payment_mode' 		=> $this->input->post('payment_mode'),
			'payment_term' 		=> $this->input->post('term1'),			
			
			'manufacture' 		=> $this->input->post('manufacture'),
			'origin' 			=> $this->input->post('origin'),
			'bank_id'			=> $this->input->post('bank'),	
			'sales_person'		=> $this->input->post('user_id'),	
			'scope_work'		=> $this->input->post('scope_work'),
			'service_scheme' 	=> $this->input->post('service_scheme'),		
			'created_by' 		=> $this->session->userdata('user_id'),
			'created_date' 		=> date('Y-m-d H:i:s'),
            'amc_start_date'	=>$this->input->post('amc_start_date'),
            'amc_end_date'  	=> $this->input->post('amc_end_date'),
			'project_name'      =>$this->input->post('project_name'),
			'conditions'		=>$this->input->post('conditions'),
			'exclusions'		=>$this->input->post('exclusions')
		);
		$this->db->insert('amc_invoice_master', $data);
		//echo $this->db->last_query();exit;
		$insert_id = $this->db->insert_id();
		$this->add_ppm_data_from_amc($insert_id);
		
		//echo '<pre>';print_r($_POST);exit;
		if($insert_id)
		{
			for ($i = 0; $i < count($_POST['product_id']); $i++)
		        {	
			      $data = array(
				'inv_master_id' => $insert_id,
				'product_id' 	=> $_POST['product_id'][$i],
				//'item_desc'  	=> $_POST['desc'][$i],
				'brand' 		=> $_POST['brand'][$i],
				'capacity' 		=> $_POST['capacity'][$i],
				'quantity'  	=> $_POST['qty'][$i],							
				'balance_qty'  	=> $_POST['qty'][$i],
				'price'  		=> $_POST['price'][$i],
				//'brand' 		=> $_POST['brand'][$i],
				'total'  		=> $_POST['total'][$i],
				'capacity'  	=> $_POST['capacity'][$i],
			      );
			      $this->db->insert('amc_invoice_transaction', $data);	
			      $trans_id1 = $this->db->insert_id();	
			     
                $trans_id=$_POST['trans_id'][$i];
                $bal_qty=0;
                $query=$this->db->query("update amc_quotation_transaction set balance_qty='$bal_qty' where trans_id=$trans_id");
			    $append_id=$_POST['append_id'][$i];
			      
		        }
				$ins_count = count($_POST['from']);
				
				if ($ins_count>0){
                for ($i = 0; $i < $ins_count; $i++)
		        {	
					
			      $data1 = array(
                    'inv_master_id' 	 => $insert_id,
					'ins_name'			 => $_POST['ins_name'][$i],
                    'from_date'			 => $_POST['from'][$i],
					'to_date' 			 => $_POST['to'][$i],
					'pay_date' 			 => $_POST['payment_date'][$i],
                    'installment_amount' => $_POST['installment_amount'][$i], 
			      );
				 
			      $this->db->insert('amc_payment_terms', $data1);	
			     
		        }}
		        	 
			$enqid= $this->input->post('enq_id');
			$revision= $this->input->post('revision');
			$qid=$this->input->post('qid');
			$query=$this->db->query("update amc_enquiry_master set order_status=2 where amc_enq_id=$enqid");
		
			
			$this->load->model('Users_model');
			$data['user_records']=$this->Users_model->get_active_user_list();
      
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'amc_invoice_master','invoice_id',$insert_id);
			/* notification */ 
			foreach($data['user_records'] as $r)
   			{
				$notice=add_notification($insert_id,$r->user_id,"$type Invoice generated $code","sales/edit_invoice/$insert_id/0");
			}
			 /* end notification */
		}
		return $insert_id;
	}
	function update_invoice_data($inv_id)
	{
		

		$data = array(
			'customer_id' 		=> $this->input->post('customer_id'),
			'delivery_to'		=>$this->input->post('customer_id'),
			'sub_total' 		=> $this->input->post('sub_total'),
			'discount_percent' 	=>$this->input->post('discount'),
			'discount_amt' 		=> $this->input->post('discount_amt'),
			'vat_amt' 			=> $this->input->post('vat_amt'),
			'vat_percent' 		=> $this->input->post('vat_percent'),	
			'grand_total' 		=> $this->input->post('grand_total'),			
			'currency_id' 		=>$this->input->post('cid'),
			'currency_rate' 	=> $this->input->post('crate'),
			'paid_amt' 			=> $this->input->post('received_amt'),
			'received_percent' 	=> $this->input->post('received_percent'),
			'payment_mode' 		=> $this->input->post('payment_mode'),
			'payment_term' 		=> $this->input->post('term1'),			
			
			'manufacture' 		=> $this->input->post('manufacture'),
			'origin' 			=> $this->input->post('origin'),
			'bank_id'			=> $this->input->post('bank'),	
			'sales_person'		=> $this->input->post('user_id'),	
			'scope_work'		=> $this->input->post('scope_work'),
			'service_scheme' 	=> $this->input->post('service_scheme'),		
			'created_by' 		=> $this->session->userdata('user_id'),
            'amc_start_date'	=> $this->input->post('amc_start_date'),
            'amc_end_date'  	=> $this->input->post('amc_end_date'),
			'project_name'      => $this->input->post('project_name'),
			'conditions'		=> $this->input->post('conditions'),
			'exclusions'		=> $this->input->post('exclusions')
		);
		
		
		$this->db->where('invoice_id',$inv_id);
		$this->db->update('amc_invoice_master', $data);

		$query=$this->db->query("delete from amc_invoice_transaction where invoice_id=$inv_id ");
			for ($i = 0; $i < count($_POST['product_id']); $i++)
		        {	
			      $data = array(
				'inv_master_id' => $inv_id,
				'product_id' 	=> $_POST['product_id'][$i],
				//'item_desc'  	=> $_POST['desc'][$i],
				'brand' 		=> $_POST['brand'][$i],
				'capacity' 		=> $_POST['capacity'][$i],
				'quantity'  	=> $_POST['qty'][$i],							
				'balance_qty'  	=> $_POST['qty'][$i],
				'price'  		=> $_POST['price'][$i],
				//'brand' 		=> $_POST['brand'][$i],
				'total'  		=> $_POST['total'][$i],
				'capacity'  	=> $_POST['capacity'][$i],
			      );
			      $this->db->insert('amc_invoice_transaction', $data);	
			      $trans_id1 = $this->db->insert_id();	
			     
                $trans_id=$_POST['trans_id'][$i];
                $bal_qty=0;
                $query=$this->db->query("update amc_quotation_transaction set balance_qty='$bal_qty' where trans_id=$trans_id");
			    $append_id=$_POST['append_id'][$i];
			      
		        }
				$ins_count = count($_POST['from']);
				
				if ($ins_count>0){
                for ($i = 0; $i < $ins_count; $i++)
		        {	
					
			      $data1 = array(
                    'inv_master_id' 	 => $inv_id,
					'ins_name'			 => $_POST['ins_name'][$i],
                    'from_date'			 => $_POST['from'][$i],
					'to_date' 			 => $_POST['to'][$i],
					'pay_date' 			 => $_POST['payment_date'][$i],
                    'installment_amount' => $_POST['installment_amount'][$i], 
			      );
				 
			      $this->db->insert('amc_payment_terms', $data1);	
			     
		        }}
		        	 
			$enqid= $this->input->post('enq_id');
			$revision= $this->input->post('revision');
			$qid=$this->input->post('qid');
			$query=$this->db->query("update amc_enquiry_master set order_status=2 where amc_enq_id=$enqid");
		
			
			$this->load->model('Users_model');
			$data['user_records']=$this->Users_model->get_active_user_list();
      
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,1,$page_name[1],'amc_invoice_master','invoice_id',$inv_id);
			
		
		return $inv_id;
	}
	function get_reminder_list()
       { 
            $query=$this->db->query("SELECT i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date,c.cust_name, c.email_id, i.grand_total, i.project_name FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id WHERE i.amc_end_date <= DATE_ADD(CURDATE(), INTERVAL 2 MONTH) ORDER BY i.amc_end_date DESC LIMIT 50;"); 
            return $query->result();
        }
		function get_ppm_rem_list(){
			$query=$this->db->query("select * from amc_ppm_master pm, amc_ppm_summary ps where ps.ppm_master_id = pm.ppm_id and ps.ppm_finish_date='0000-00-00' order by ppm_sch_date desc limit 50;"); 
            return $query->result();
		}
        function get_amc_list()
       { 
            $query=$this->db->query("select i.invoice_id, i.invoice_code,i.invoice_date,i.customer_id,i.amc_start_date,i.amc_end_date,c.cust_code,c.cust_name,i.grand_total,i.project_name,i.quote_id from amc_invoice_master i, customer_master c where i.customer_id = c.customer_id order by invoice_id desc;"); 
            return $query->result();
        }
		function get_amc_count()
		{ 
			 $query=$this->db->query("select count(*) as amc_count from amc_invoice_master  where  amc_end_date >= CURDATE();"); 
			 return $query->row_array(); 
		 }
        function get_invoice_master_by_id($id)
        {	
            $query=$this->db->query("select one.*, two.*, three.user_name, three.contact_no, four.currabrev, five.cp_name, five.cp_mobile, five.cp_email, five.billing_addr, five.billing_city, five.billing_state, five.billing_pincode, five.billing_country, five.shipping_addr, five.shipping_city, five.shipping_pincode, five.shipping_country,five.shipping_state, six.stamp_image from (select e.*,  project_location, amc_enq_code, enq_date,c.cust_name, c.trn_no, m.quotation_code, m.quotation_date, m.revision,m.comp_id from amc_invoice_master e, customer_master c, amc_quotation_master m, amc_enquiry_master em where e.delivery_to=c.customer_id and e.quote_id=m.quote_id and e.enq_id=em.amc_enq_id and e.invoice_id='$id')as one left join(select * from company_bank_details)as two on(one.bank_id=two.bid) left join(select * from users)as three on(one.sales_person=three.user_id) left join(select id,currabrev from currency_master)as four on(one.currency_id=four.id) left join(select * from invoice_details)as five on(one.invoice_id=five.invoice_id) left join(select * from company_stamp_image)as six on(one.stamp_id=six.img_id);");
            //echo $this->db->last_query();exit;
            return $query->result();
        }
        function get_invoice_tr_by_id($id)
        {
            $query=$this->db->query("select * from amc_invoice_transaction  where inv_master_id='$id' order by cast(srn as integer) asc ");
            //echo $this->db->last_query();exit;
			return $query->result();
        }
        function get_payment_terms_by_id($id){
            $query=$this->db->query("select * from amc_payment_terms  where inv_master_id='$id'");
            return $query->result();
        }
        function get_amc_rem(){
            $query = $this->db->query("SELECT cm.cust_name,DATE_FORMAT(am.amc_start_date, '%Y-%m-%d') as amc_start_date,DATE_FORMAT(am.amc_end_date, '%Y-%m-%d') as amc_end_date,am.grand_total,am.project_name FROM amc_invoice_master am, customer_master cm WHERE am.customer_id = cm.customer_id and am.amc_end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 100 DAY) limit 5;");
          //echo $this->db->last_query();exit;
            return $query->result();
        }
        function delete_enquiry($enquiry_id)
	{
		$query=$this->db->query("select count(*)as tcnt from amc_quotation_master where enq_master_id='$enquiry_id'");
		$tcnt = $query->row('tcnt');
		if($tcnt==0)
		{
			$query=$this->db->query("delete from amc_enquiry_transaction where enquiry_id='$enquiry_id'");
			$query=$this->db->query("delete from amc_enquiry_master where amc_enq_id='$enquiry_id'");
			
			$user_se_id=$this->session->userdata('user_id');
			$page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			$ci = get_instance();
			$ci->load->helper('log');
			$log_msg=add_log_entry($user_se_id,3,$page_name[1],'amc_enquiry_master','amc_enq_id',$enquiry_id);
			return 1;
		}
		else 
			return 0;
	}
	function get_amc_customer_list(){
		$query=$this->db->query("select a.customer_id,b.cust_code,b.cust_name from amc_quotation_master a,customer_master b where a.customer_id=b.customer_id group by a.customer_id;");
		//echo $this->db->last_query();exit;
		 return $query->result();
	}
	function get_amc_project_list(){
		$query=$this->db->query("select distinct project_name from amc_quotation_master order by project_name desc;");
		// echo $this->db->last_query();exit;
		 return $query->result();
		
	}
	function get_amc_quotation_list(){
		$query=$this->db->query("select quotation_code,quote_id,quotation_date from amc_quotation_master order by quote_id desc;");
		// echo $this->db->last_query();exit;
		 return $query->result();
		
	}
	// function get_amc_report()
	// { 
	// 	$date_type = $this->input->post('date_type');
	// 	$start_date = $this->input->post('from');
	// 	$end_date = $this->input->post('to');
	// 	$cust_id = $this->input->post('customer_id');
	// 	$project_name = $this->input->post('project_name');
	// 	$rpt_type =$this->input->post('rpt_type');
	// 	if ($rpt_type =="Summary"){
	// 		$sql = "SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id";
	// 	}
	// 	else if ($rpt_type =="Monthly Summary"){
	// 		$sql = "SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, SUM(i.grand_total) AS total_grand_total FROM amc_invoice_master i  JOIN customer_master c ON i.customer_id = c.customer_id";
	// 	}
		
	// 	else if (($rpt_type =="Detailed") && ($date_type == 'pay_date')){
	// 		$sql = "SELECT i.invoice_id, i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date, c.cust_name, i.grand_total,i.project_name,p.*
	// 		FROM amc_invoice_master i join amc_payment_terms p on i.invoice_id = p.inv_master_id JOIN customer_master c ON i.customer_id = c.customer_id";
	// 	}else{
			
	// 			$sql = "SELECT '' as ins_name,'' as pay_date,'' as installment_amount,i.invoice_id, i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date, c.cust_name, i.grand_total,i.project_name
	// 			FROM amc_invoice_master i JOIN customer_master c ON i.customer_id = c.customer_id";
			
	// 	}
		

	// 	$whereClause = [];

	// 	if (!empty($start_date) && !empty($end_date)) {
	// 		if ($date_type == 'amc_end_date') {
	// 			$whereClause[] = "i.amc_end_date BETWEEN '$start_date' AND '$end_date'";
	// 		} elseif ($date_type == 'invoice_date') {
	// 			$whereClause[] = "i.invoice_date BETWEEN '$start_date' AND '$end_date'";
	// 		}
	// 		elseif ($date_type == 'amc_start_date') {
	// 			$whereClause[] = "i.amc_start_date BETWEEN '$start_date' AND '$end_date'";
	// 		}
	// 		elseif ($date_type == 'pay_date') {
	// 			$whereClause[] = "p.pay_date BETWEEN '$start_date' AND '$end_date'";
	// 		}
	// 	}
		
	// 	if (!empty($cust_id)) {
	// 		$whereClause[] = "i.customer_id = '$cust_id'";
	// 	}

	// 	if (!empty($project_name)) {
	// 		$whereClause[] = "i.project_name = '$project_name'";
	// 	}

	// 	if (!empty($whereClause)) {
	// 		$sql .= " WHERE " . implode(" AND ", $whereClause);
	// 	}
	// 	if ($rpt_type=='Monthly Summary'){
	// 		$sql .= " GROUP BY DATE_FORMAT(p.pay_date, '%Y-%m')";
	// 	}
		
	// 	$sql .= " ORDER BY i.invoice_date DESC";
		

	// 	$query = $this->db->query($sql);
	// 	//echo $this->db->last_query();exit;
	// 	return $query->result();

	//  }

	function get_amc_report()
	{ 
		$date_type = $this->input->post('date_type');
		$start_date = $this->input->post('from');
		$end_date = $this->input->post('to');
		$cust_id = $this->input->post('customer_id');
		$project_name = $this->input->post('project_name');
		$rpt_type =$this->input->post('rpt_type');
		if ($rpt_type =="Summary"){
			$sql = "SELECT MONTHNAME(p.pay_date) AS month, i.project_name,i.amc_start_date,i.amc_end_date, i.grand_total AS total_grand_total FROM amc_invoice_master i JOIN amc_payment_terms p ON i.invoice_id = p.inv_master_id JOIN customer_master c ON i.customer_id = c.customer_id";
		}
		
		else{
			$sql = "SELECT i.invoice_id, i.invoice_code, i.invoice_date, i.customer_id, i.amc_start_date, i.amc_end_date, c.cust_name, i.grand_total,i.project_name,p.*
			FROM amc_invoice_master i join amc_payment_terms p on i.invoice_id = p.inv_master_id JOIN customer_master c ON i.customer_id = c.customer_id";
		}
		

		$whereClause = [];

		if (!empty($start_date) && !empty($end_date)) {
			if ($date_type == 'amc_end_date') {
				$whereClause[] = "i.amc_end_date BETWEEN '$start_date' AND '$end_date'";
			} elseif ($date_type == 'invoice_date') {
				$whereClause[] = "i.invoice_date BETWEEN '$start_date' AND '$end_date'";
			}
			elseif ($date_type == 'amc_start_date') {
				$whereClause[] = "i.amc_start_date BETWEEN '$start_date' AND '$end_date'";
			}
			elseif ($date_type == 'pay_date') {
				$whereClause[] = "p.pay_date BETWEEN '$start_date' AND '$end_date'";
			}
		}
		
		if (!empty($cust_id)) {
			$whereClause[] = "i.customer_id = '$cust_id'";
		}

		if (!empty($project_name)) {
			$whereClause[] = "i.project_name = '$project_name'";
		}

		if (!empty($whereClause)) {
			$sql .= " WHERE " . implode(" AND ", $whereClause);
		}
		if ($rpt_type=='Monthly Summary'){
			$sql .= " GROUP BY DATE_FORMAT(p.pay_date, '%Y-%m')";
		}else if ($rpt_type=='Summary'){
			$sql .= " GROUP BY i.project_name";
		}
		else if ($rpt_type=='SummaryDetailed'){
			$sql .= " ORDER BY p.pay_date DESC";
		}
		
		

		$query = $this->db->query($sql);
		//echo $this->db->last_query();exit;
		return $query->result();

	 }
	 function get_scope_of_work(){
		$query=$this->db->query("select distinct category from amc_work_scope_master ;");
		
		 return $query->result();
	 }
	 function get_service_schemes(){
		$query=$this->db->query("select distinct scheme_name from service_schemes ;");
		 return $query->result();
	 }
	 function get_work_scope_by_id($id){
		$query=$this->db->query("select * from amc_work_scope_master where category ='$id' ;");
		//echo $this->db->last_query();exit;
	    return $query->result();
	 }
	 function get_ser_sch($id){
		$query=$this->db->query("select * from service_schemes where scheme_name ='$id' ;");
		//echo $this->db->last_query();exit;
	    return $query->result();
	 }
	
	 function delete_invoice($quote_id,$invoice_id)
	 {

			 $query=$this->db->query("delete from amc_invoice_transaction where inv_master_id='$invoice_id'");
			 $query=$this->db->query("delete from amc_invoice_details where invoice_id='$invoice_id'");
			 $query=$this->db->query("delete from amc_invoice_master where invoice_id='$invoice_id'");
			 
			 $query=$this->db->query("update amc_quotation_master set invoice_id=0 where quote_id=$quote_id");
			 $query=$this->db->query("update amc_quotation_transaction set balance_qty=quantity where quote_master_id=$quote_id");
			 
			//  $user_se_id=$this->session->userdata('user_id');
			//  $page_name=explode('index.php/', $_SERVER['PHP_SELF']);
			//  $ci = get_instance();
			//  $ci->load->helper('log');
			//  $log_msg=add_log_entry($user_se_id,3,$page_name[1],'amc_invoice_master','invoice_id',$invoice_id);
			 return 1;
		
	 }

	 function add_complaint_data()
	 {
		$pname = $this->input->post('project_name');
		if ($pname == 'new'){
			$project_name = $this->input->post('newproject_name');
		}else{
			$project_name = $this->input->post('project_name');
		}
		 
		$allowedExts = array("jpeg","jpg","png");
		$data['file_name']=$_FILES["cmp_file"]["name"];
		$temp = explode(".", $_FILES["cmp_file"]["name"]);
		$extension = end($temp);

		$allowedExts2 = array("doc","pdf");
		$data['file_name2']=$_FILES["doc_file"]["name"];
		$temp2 = explode(".", $_FILES["doc_file"]["name"]);
		$extension2 = end($temp);
		if ( (($_FILES["doc_file"]["size"] < 15728640) && in_array($extension2, $allowedExts2)))
		{
			
		      if ( ($_FILES["doc_file"]["error"] > 0))
		      {
				
				echo $_FILES["doc_file"]["error"];
				$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
		      }
		      else
		      {
				$timestamp1=time();
				$file_tmp2 = $_FILES["doc_file"]["tmp_name"];
				$doc_file  = $timestamp1."_".$_FILES['doc_file']['name'];	
				move_uploaded_file($file_tmp,"public/uploaded_documents/".$doc_file);
				
		      }
		} 
		if (($_FILES["cmp_file"]["size"] < 15728640) && in_array($extension, $allowedExts))
		{	
		      if (($_FILES["cmp_file"]["error"] > 0))
		      {
				
				echo $_FILES["cmp_file"]["error"];
				$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
		      }
		      else
		      {
				echo "test";
				$timestamp1=time();				
				$file_tmp2 = $_FILES["cmp_file"]["tmp_name"];				
				$pic_file  = $timestamp1."_".$_FILES['cmp_file']['name'];	
				move_uploaded_file($file_tmp2,"public/uploaded_documents/".$pic_file);
				
		      }
		} 
		
			 $data = array(
			 'cmp_code'			=> $this->input->post('cmp_code'),
			 'project_name' 	=> $this->input->post('project_name'),
			 'cmp_date' 		=> date('Y-m-d',strtotime($this->input->post('cmp_date'))),
			 'flat_no'			=> $this->input->post('flat_no'),
			 'cmp_status'		=> $this->input->post('cmp_status'),
			 'receive_date'		=> $this->input->post('receive_date'),
			 //'visit_date'		=> $this->input->post('visit_date'),
			 'close_date'		=> $this->input->post('close_date'),
			 'cmp_file'			=> !empty($pic_file) ? $pic_file : '',
			 'doc_file'			=> !empty($doc_file)? $doc_file: '',
			 
			 'remarks' 			=> $this->input->post('cmp_remarks'),
			 'description' 		=> $this->input->post('description'),
			 'location' 		=> $this->input->post('location'),
			 'cmp_type' 		=> $this->input->post('cmp_type'),
			 'cmp_eqp_type' 	=> $this->input->post('cmp_eqp_type'),
			 'mat_cost'			=> $this->input->post('mat_cost'),
			 'lab_cost'			=> $this->input->post('labor_cost')
			 
			 
		 );
		 $this->db->insert('amc_complaint_master', $data);
		 $insert_id = $this->db->insert_id();

		 if($insert_id)
		 {
			if (count($_POST['visit_date']) > 0){

			 for ($i = 0; $i < count($_POST['visit_date']); $i++)
				 {	
				   $data = array(
					'cmp_id' => $insert_id,
					'visit_date' => $_POST['visit_date'][$i],
					'technician'  => $_POST['technician'][$i],
					'expense'  	=> $_POST['expense'][$i],
					'remarks'  	=> $_POST['remarks'][$i],
					'hours'		=> $_POST['hours'][$i],	
				   );
				   $this->db->insert('cmp_visit_details', $data);	
				    
				 }
				}
				if(count($_POST['material']) > 0){
				 for ($i = 0; $i < count($_POST['material']); $i++)
				 {	
				   $data = array(
					'cmp_id' => $insert_id,
					'material' => $_POST['material'][$i],
					'qty'  	   => $_POST['qty'][$i],
					'cost'     => $_POST['cost'][$i],
					'total'    => $_POST['total'][$i],
				   );
				   $this->db->insert('cmp_mat_details', $data);	
				   
				 }
				 }
		 }
		 return $insert_id;
	 }
	 function get_complaint_list(){
			$query=$this->db->query("select * from amc_complaint_master order by cmp_id desc;"); 
            return $query->result();
	 }

	 function get_all_cmp_count(){
		$query=$this->db->query("select count(*) as cmp_count from amc_complaint_master ;"); 
		return $query->row_array();
	}
	function get_close_cmp_count(){
		$query=$this->db->query("select count(*) as cmp_close_count from amc_complaint_master where cmp_status='Closed' ;"); 
		return $query->row_array();
	}
	 function get_complaint_list_with_id($id){
			$query=$this->db->query("select * from amc_complaint_master where cmp_id=$id;"); 
			return $query->result();
	 }
	 function get_cmp_details1($id){
		$query=$this->db->query("select * from cmp_visit_details where cmp_id=$id;"); 
		return $query->result();
	}
	function get_cmp_details2($id){
		$query=$this->db->query("select * from cmp_mat_details where cmp_id=$id;"); 
		return $query->result();
	}
	function update_complaint_data($id)
	{

		$pic_file  = $doc_file ='';
		// 	 echo '<pre>';print_r($_POST);exit;	
		$allowedExts = array("jpeg","jpg","png");
		$data['file_name']=$_FILES["cmp_file"]["name"];
		$temp = explode(".", $_FILES["cmp_file"]["name"]);
		$extension = end($temp);

		$allowedExts2 = array("doc","pdf");
		$data['file_name2']=$_FILES["doc_file"]["name"];
		$temp2 = explode(".", $_FILES["doc_file"]["name"]);
		$extension2 = end($temp);
		if ((($_FILES["cmp_file"]["size"] < 15728640) && in_array($extension, $allowedExts)) || (($_FILES["doc_file"]["size"] < 15728640) && in_array($extension2, $allowedExts2)))
		{
		      if (($_FILES["cmp_file"]["error"] > 0) || ($_FILES["doc_file"]["error"] > 0))
		      {
				$this->session->set_flashdata('error','Failed to upload - Please check file size and file format');
		      }
		      else
		      {
				$timestamp1=time();
				$file_tmp  = $_FILES["cmp_file"]["tmp_name"];
				$file_tmp2 = $_FILES["doc_file"]["tmp_name"];
				$pic_file  = $timestamp1."_".$_FILES['cmp_file']['name'];
				$doc_file  = $timestamp1."_".$_FILES['doc_file']['name'];	
				
				move_uploaded_file($file_tmp,"public/uploaded_documents/".$pic_file);
				move_uploaded_file($file_tmp,"public/uploaded_documents/".$doc_file);
				
		      }
		}
			$data = array(
			
				'cmp_code'			=> $this->input->post('cmp_code'),
				'project_name' 	=> $this->input->post('project_name'),
				'cmp_date' 		=> date('Y-m-d',strtotime($this->input->post('cmp_date'))),
				'flat_no'			=> $this->input->post('flat_no'),
				'cmp_status'		=> $this->input->post('cmp_status'),
				'receive_date'		=> $this->input->post('receive_date'),
				'close_date'		=> $this->input->post('close_date'),
				'cmp_file'			=> $pic_file,
				'doc_file'			=> $doc_file,
				
				'remarks' 			=> $this->input->post('cmp_remarks'),
				'description' 		=> $this->input->post('description'),
				'location' 			=> $this->input->post('location'),
				'cmp_type' 			=> $this->input->post('cmp_type'),
				'cmp_eqp_type' 		=> $this->input->post('cmp_eqp_type'),
				'mat_cost'			=> $this->input->post('mat_cost'),
				'lab_cost'			=> $this->input->post('labor_cost')
		);
		$this->db->where('cmp_id',$id);
		$res = $this->db->update('amc_complaint_master', $data);
		$this->db->query("delete from cmp_visit_details where cmp_id=$id"); 
		$this->db->query("delete from cmp_mat_details where cmp_id=$id"); 
		
		if($res)
		{
			if (isset($_POST['visit_date']) && is_array($_POST['visit_date']) && count($_POST['visit_date']) > 0) {
			for ($i = 0; $i < count($_POST['visit_date']); $i++)
			{	
			  $data = array(
			   'cmp_id'     => $id,
			   'visit_date' => $_POST['visit_date'][$i],
			   'technician' => $_POST['technician'][$i],
			   'expense' 	=> $_POST['expense'][$i],
			   'remarks'    => $_POST['remarks'][$i],
			   'hours'		=> $_POST['hours'][$i],	
			  );
			  $this->db->insert('cmp_visit_details', $data);	
			 // $trans_id1 = $this->db->insert_id();	 
			}}
			if (isset($_POST['material']) && is_array($_POST['material']) && count($_POST['material']) > 0) {
			for ($i = 0; $i < count($_POST['material']); $i++)
			{	
			  $data = array(
			   'cmp_id' => $id,
			   'material' => $_POST['material'][$i],
			   'qty'  	  => $_POST['qty'][$i],
			   'cost'     => $_POST['cost'][$i],
			   'total'    => $_POST['total'][$i],
			  );
			  $this->db->insert('cmp_mat_details', $data);	
			  //$trans_id2 = $this->db->insert_id();	 
			}}
		}
			
		
		return $id;
	}
	function get_complaint_records_project(){
		$query=$this->db->query("select project_name from amc_complaint_master ");
		return $query->result();
	}
	function get_complaint_records()
	{
		$from = date('Y-m-d', strtotime($this->input->post('from')));
		$to = date('Y-m-d', strtotime($this->input->post('to')));
		$product_code = $this->input->post('product_code'); $prd_condition="";
		$project = $this->input->post('cmp_type'); $pro_condition="";
		//$enq_from = $this->input->post('enq_from'); $enq_from_condition="";
		$status = $this->input->post('status'); $status_condition="";
		$technician = $this->input->post('technician'); $tech_condition="";
		$rpt_type =$this->input->post('rpt_type');

		if($status!="")
		$status_condition=" and a.cmp_status='$status' ";

		if($product_code!="")
		$prd_condition=" and b.material='$product_code' ";

		if($project!="")
		$pro_condition=" and a.cmp_type='$project' ";
		
		if($technician!="")
		$tech_condition=" and c.technician='$technician' ";

		
		if ($rpt_type =="Summary"){
		$query=$this->db->query("SELECT * FROM amc_complaint_master a , cmp_mat_details b,cmp_visit_details c where a.cmp_id = b.cmp_id and a.cmp_id = c.cmp_id  and a.cmp_date between '$from' and '$to'  $status_condition  $pro_condition $prd_condition $tech_condition group by a.cmp_code order by a.cmp_date desc;");
		}
		else{
			$query=$this->db->query("SELECT a.*, b.*, c.*, u.user_name, p.product_code FROM amc_complaint_master a JOIN cmp_mat_details b ON a.cmp_id = b.cmp_id JOIN cmp_visit_details c ON a.cmp_id = c.cmp_id LEFT JOIN users u ON c.technician = u.user_id LEFT JOIN product_master p ON p.product_id = b.material where a.cmp_id = b.cmp_id and a.cmp_id = c.cmp_id and c.technician=u.user_id and a.cmp_date between '$from' and '$to'  $status_condition  $pro_condition $prd_condition $tech_condition order by a.cmp_date desc;");	
		}
		//  echo $this->db->last_query();exit;
		return $query->result();
	}
	function add_ppm_data_from_amc($id){
		$pname = $this->input->post('project_name');
		$prifix='CAC/PP/'.date('y').'/';
		$this->load->model('Setup_model');
		$num = $this->Setup_model->get_next_code($prifix,'ppm_code','amc_ppm_master',11)+1;
		$digit=sprintf("%1$04d",$num);
		$code=$prifix.$digit;	
		$data = array(
			'ppm_code'		=> $code,
			'project_name' 	=> $pname,
			'ppm_date' 		=> date('Y-m-d'),
			'no_of_sch' 	=> $this->input->post('num_installments'),
			'amc_master_id' => $id);
			$this->db->insert('amc_ppm_master', $data);
			$insert_id = $this->db->insert_id();

		 if($insert_id)
		 {
			 for ($i = 0; $i < count($_POST['ppm_code']); $i++)
				 {	
					
					$data = array(
						'ppm_master_id' => $insert_id,
						'ppm_num'  		=> $_POST['ppm_code'][$i],
						'ppm_sch_date' 	=> $_POST['ppm_sch_date'][$i],
						'ppm_remarks'  	=> $_POST['ppm_remarks'][$i],
						'ppm_status'  	=> 'Scheduled'
					);
				   $this->db->insert('amc_ppm_summary', $data);	
 
				 }
		 }
		 return $insert_id;
	}
	function add_ppm_data()
	 {
		$pname = $this->input->post('project_name');

			 $data = array(
			 'ppm_code'			=> $this->input->post('ppm_code'),
			 'project_name' 	=> $this->input->post('project_name'),
			 'ppm_date' 		=> date('Y-m-d',strtotime($this->input->post('ppm_date'))),
			 'remarks' 			=> $this->input->post('remarks'),
			 'no_of_sch' 		=> $this->input->post('no_of_sch'));
		 $this->db->insert('amc_ppm_master', $data);
		 $insert_id = $this->db->insert_id();

		 if($insert_id)
		 {
			 for ($i = 0; $i < count($_POST['ppm_num']); $i++)
				 {	
					$data = array(
						'ppm_master_id' => $insert_id,
						'ppm_num'  		=> $_POST['ppm_num'][$i],
						'ppm_sch_date' 	=> $_POST['ppm_sch_date'][$i],
						'ppm_finish_date'=> $_POST['ppm_finish_date'][$i],
						'ppm_amt'  		=> $_POST['ppm_amt'][$i],
						'ppm_remarks'  	=> $_POST['ppm_remarks'][$i],
						'ppm_status'  	=> $_POST['ppm_status'][$i]
					);
				   $this->db->insert('amc_ppm_summary', $data);	
				   $trans_id1 = $this->db->insert_id();	
  
				 }
				 for ($i = 0; $i < count($_POST['ppmnum']); $i++)
				 {	
					$data = array(
						'ppm_master_id' => $insert_id,
						'sr_no' 		=> $_POST['sr_no'][$i],
						'ppmnum'		=> $_POST['ppmnum'][$i],
						'ppm_building'	=> $_POST['ppm_building'][$i],
						'ppm_flat'		=> $_POST['ppm_flat'][$i],
						'ppm_visit_date'=> $_POST['ppm_visit_date'][$i],
						'ppm_cost'		=> $_POST['ppm_cost'][$i],
						'ppm_acnum'		=> $_POST['ppm_acnum'][$i],
						'ppm_rate'		=> $_POST['ppm_rate'][$i],
						'ppm_tech'		=> $_POST['ppm_tech'][$i],
						'ppm_notes'		=> $_POST['ppm_notes'][$i],
						'ppmstatus'		=> $_POST['ppmstatus'][$i]
					);
				   $this->db->insert('amc_ppm_details', $data);	
				   $trans_id1 = $this->db->insert_id();	
  
				 }
			
			
		 }
		 return $insert_id;
	 }
function get_ppm_list(){
		$query=$this->db->query("select * from amc_ppm_master order by ppm_id desc;"); 
		return $query->result();
 }
 function get_ppm_with_id($id){
	$query=$this->db->query("select * from amc_ppm_master where ppm_id=$id;"); 
	return $query->result();
}
 function get_ppm_summ_with_id($id){
		$query=$this->db->query("select * from 	amc_ppm_summary where ppm_master_id=$id;"); 
		return $query->result();
 }
 function get_ppm_details_with_id($id){
		$query=$this->db->query("select * from amc_ppm_details where ppm_master_id=$id;"); 
		return $query->result();
 }
 function update_ppm_data()
	 {
		$id = $this->input->post('ppm_id');
		//echo '<pre>';print_r($_POST);exit;
		$data = array(
		'project_name' 		=> $this->input->post('project_name'),
		'ppm_date' 			=> date('Y-m-d',strtotime($this->input->post('ppm_date'))),
		'remarks' 			=> $this->input->post('remarks'),
		'no_of_sch' 		=> $this->input->post('no_of_sch'));

		$this->db->where('ppm_id',$id);
		$res = $this->db->update('amc_ppm_master', $data);
		$this->db->query("delete from amc_ppm_summary where ppm_master_id=$id"); 
		$this->db->query("delete from amc_ppm_details where ppm_master_id=$id"); 

		 if($res)
		 {
			for ($i = 0; $i < count($_POST['ppm_num']); $i++)
			{	
			   $data = array(
				   'ppm_master_id' => $id,
				   'ppm_num'  		=> $_POST['ppm_num'][$i],
				   'ppm_sch_date' 	=> $_POST['ppm_sch_date'][$i],
				   'ppm_finish_date'=> $_POST['ppm_finish_date'][$i],
				   'ppm_amt'  		=> $_POST['ppm_amt'][$i],
				   'ppm_remarks'  	=> $_POST['ppm_remarks'][$i],
				   'ppm_status'  	=> $_POST['ppm_status'][$i]
			   );
			  $this->db->insert('amc_ppm_summary', $data);	

			}
			for ($i = 0; $i < count($_POST['ppmnum']); $i++)
			{	
			   $data = array(
				   'ppm_master_id'  => $id,
				   'sr_no' 			=> $_POST['sr_no'][$i],
				   'ppmnum'			=> $_POST['ppmnum'][$i],
				   'ppm_building'	=> $_POST['ppm_building'][$i],
				   'ppm_flat'		=> $_POST['ppm_flat'][$i],
				   'ppm_visit_date' => $_POST['ppm_visit_date'][$i],
				   'ppm_cost'		=> $_POST['ppm_cost'][$i],
				   'ppm_acnum'		=> $_POST['ppm_acnum'][$i],
				   'ppm_rate'		=> $_POST['ppm_rate'][$i],
				   'ppm_tech'		=> $_POST['ppm_tech'][$i],
				   'ppm_notes'		=> $_POST['ppm_notes'][$i],
				   'ppmstatus'		=> $_POST['ppmstatus'][$i]
			   );
			  $this->db->insert('amc_ppm_details', $data);		

			}
		 }
		 return $id;
	 }

	 function delete_ppm($id)
	 {
		$query1=$this->db->query("delete from amc_ppm_summary where ppm_master_id='$id'");
		$query2=$this->db->query("delete from amc_ppm_details where ppm_master_id='$id'");
		$query=$this->db->query("delete from amc_ppm_master where ppm_id='$id'");
		return 1;
	 }
	 function delete_cmp($id)
	 {
		$query=$this->db->query("delete from cmp_mat_details where cmp_id='$id'");
		$query1=$this->db->query("delete from cmp_visit_details where cmp_id='$id'");
		$query2=$this->db->query("delete from amc_complaint_master where cmp_id='$id'");
		return 1;
	 }
	 function get_amc_company($id) {
	    $query = $this->db->query("select * from amc_company where company_id=$id");
	    return $query->result();
        }
		function get_amc_payment($id){
			$query = $this->db->query("select * from amc_payment_terms where inv_master_id=$id");
			return $query->result();
		}
		
		public function get_enq_count() {
			$this->db->select('COUNT(*) as cnt');
			$this->db->from('amc_enquiry_master');
			$this->db->where('enq_date >=', date('Y-01-01'));
			$query = $this->db->get();
			return $query->row()->cnt;
		}
		public function get_quote_count() {
			$this->db->select('COUNT(*) as cnt');
			$this->db->from('amc_quotation_master');
			$this->db->where('quotation_date >=', date('Y-01-01'));
			$query = $this->db->get();
			return $query->row()->cnt;
		}
		function get_cmp_list(){
			$query=$this->db->query("select cmp_id,project_name,cmp_code,cmp_date,cmp_status,cmp_type,cmp_eqp_type from amc_complaint_master where cmp_status<>'Closed' order by cmp_code desc");
			return $query->result();
		}
		
}
?>
<?php

class Reports_model extends CI_Model
{
      //show  between two dates
      function get_enquiry_report_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('customer_id');
            $enq_type = $this->input->post('enq_type');
            if ($cid == '')
                  $condition = "";
            else
                  $condition = "and cust_id=$cid";
            if ($enq_type == '')
                  $enq_condition = "";
            else
                  $enq_condition = "and e.enq_type=$enq_type";

      //       $query = $this->db->query("SELECT revision,enquiry_id,enquiry_code,enq_type,enq_date,customer_id,cust_name,client_ref,project_name FROM enquiry_master e JOIN
      //   customer_master c ON e.cust_id = c.customer_id WHERE enq_date BETWEEN '{$data['from']}' AND '{$data['to']}'  $condition ORDER BY enq_date");
       
       $query = $this->db->query("SELECT e.revision, e.enquiry_id, e.enquiry_code, e.enq_type, e.enq_date, e.cust_id, c.cust_name, e.client_ref, e.project_name, u.user_name as created_name FROM enquiry_master e JOIN customer_master c ON e.cust_id = c.customer_id JOIN users u ON e.created_by = u.user_id WHERE e.enq_date BETWEEN '{$data['from']}' AND '{$data['to']}'  $condition $enq_condition ORDER BY e.enq_date");
            return $query->result();
      }
      //quotation report
      function get_quotation_report_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('customer_id');
            $quote_id = $this->input->post('quotation_id');
            $enq_type = $this->input->post('enq_type');

            if ($quote_id == '')
                  $qcondition = "";
            else
                  $qcondition = "and e.quote_id=$quote_id";
            
            if ($cid == '')
                  $condition = "";
            else
                  $condition = "and cust_id=$cid";

            if ($enq_type == '')
                  $econdition = "";
            else
                  $econdition = "and e.enq_type=$enq_type";

            $status = $this->input->post('status');

            // Add condition for approval status if it is set
            if ($status == '1') {
                  $condition .= " AND approval = 1";
            } else if ($status == '0') {
                  $condition .= " AND approval = 0";
            }else {
                  $condition .= "";
            }

            $query = $this->db->query("SELECT e.*,quotation_code,approval, quotation_date,grand_total,cust_code,cust_name,enquiry_code,enq_date,client_ref, u.user_name as created_name
            FROM sales_quotation_master e 
            JOIN customer_master c ON e.customer_id = c.customer_id 
            JOIN enquiry_master i ON e.enq_master_id = i.enquiry_id 
            JOIN users u ON e.created_by = u.user_id
            WHERE quotation_date BETWEEN '{$data['from']}' AND '{$data['to']}' $condition $qcondition $econdition ORDER BY quotation_date
            ");
           // echo $this->db->last_query();exit;
            return $query->result();
      }
      //order acknowledge report  

      function get_order_acknowledge_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('customer_id');

            if ($cid == '') {
                  $condition = "";
            } else {
                  $condition = "AND c.customer_id = $cid";
            }

            $query = $this->db->query("SELECT e.*, cust_code, cust_name,user_name, quotation_date 
        FROM sales_quotation_master e
        JOIN customer_master c ON e.customer_id = c.customer_id  
        JOIN users u ON e.approval_by = u.user_id  
        WHERE quotation_date BETWEEN '{$data['from']}' AND '{$data['to']}' $condition 
        ORDER BY quotation_date
    ");

            return $query->result();
      }
      //invoice report model
      function get_invoice_report_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('customer_id');
            $status = $this->input->post('status');
            if ($cid == '') {
                  $condition = "";
            } else {
                  $condition = "AND c.customer_id = $cid";
            }
            $sales_person_id = $this->input->post('sales_person_id');
            if($sales_person_id!=""){
                  $condition .= " AND e.sales_person = $sales_person_id";
            }
            if($status!=""){
                  $condition = " and i.enq_type='$status' ";
            }
            


            $query = $this->db->query(" SELECT e.*, m.quotation_code, m.quotation_date, c.cust_name,m.revision,u.user_name
            FROM invoice_master e
            JOIN customer_master c ON e.customer_id = c.customer_id
            JOIN enquiry_master i ON e.enq_id = i.enquiry_id
            JOIN sales_quotation_master m ON e.quote_id = m.quote_id
            JOIN users u ON e.created_by = u.user_id
            WHERE invoice_date BETWEEN '{$data['from']}' AND '{$data['to']}' $condition
            ORDER BY invoice_date DESC;
        ");
        
            return $query->result();
      }
      //delivery report model
      function get_delivery_report_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('customer_id');

            if ($cid == '') {
                  $condition = "";
            } else {
                  $condition = "AND c.customer_id = $cid";
            }
            $query = $this->db->query("SELECT * 
            FROM delivery_order e
            JOIN customer_master c ON e.customer_id = c.customer_id
            JOIN invoice_master i ON e.invoice_id = i.invoice_id
            WHERE invoice_date BETWEEN '{$data['from']}' AND '{$data['to']}' $condition
            ORDER BY dc_id DESC;
        ");
            return $query->result();
      }


      //packing report 
      function get_packing_report_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('customer_id');

            if ($cid == '') {
                  $condition = "";
            } else {
                  $condition = "AND c.customer_id = $cid";
            }
            $query = $this->db->query("SELECT *
            FROM packing_order e
            JOIN customer_master c ON e.customer_id = c.customer_id
            JOIN invoice_master i ON e.invoice_id = i.invoice_id
            WHERE pl_date BETWEEN '{$data['from']}' AND '{$data['to']}' $condition ORDER BY pl_id DESC");
            return $query->result();
      }

      //RFQ Report
      function get_rfq_report_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('supplier_id');

            if ($cid == '') {
                  $condition = "";
            } else {
                  $condition = "AND s.supplier_id = $cid";
            }

            $query = $this->db->query("SELECT * 
            From purchase_RFQ r
            JOIN supplier_master s ON r.supplier_id=s.supplier_id
            JOIN users e ON r.created_by=e.user_id
            WHERE rfq_date BETWEEN '{$data['from']}' AND '{$data['to']}' $condition ORDER BY rfq_id DESC");
            return $query->result();
      }
      //PO Report
      function get_po_report_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('supplier_id');

            if ($cid == '') {
                  $condition = "";
            } else {
                  $condition = "AND s.supplier_id = $cid";
            }
            $query = $this->db->query("SELECT * FROM purchase_order r
            JOIN supplier_master s ON r.supplier_id = s.supplier_id
            WHERE r.po_date BETWEEN '{$data['from']}' AND '{$data['to']}' $condition
            ORDER BY r.po_id DESC
        ");

            return $query->result();
      }

      //GRN Report

      function get_grn_report_list()
      {
            $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
            $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
            $cid = $this->input->post('supplier_id');

            if ($cid == '') {
                  $condition = "";
            } else {
                  $condition = "AND one.supplier_id = $cid"; 
            }

            $query = $this->db->query("
              SELECT  one.*, two.supplier_name,three.warehouse_name FROM 
                  (SELECT r.*,po.po_code,po.po_date,revision AS po_revision,CONCAT(e.user_name) AS createdBy  
                   FROM GRN_master r, users e, purchase_order po WHERE r.created_by = e.user_id AND r.po_id = po.po_id) AS one 
                  LEFT JOIN (SELECT supplier_id,supplier_name  FROM  
                  supplier_master) AS two ON (one.supplier_id = two.supplier_id) 
                  LEFT JOIN(SELECT * FROM warehouse_master) AS three ON (one.warehouse_id = three.warehouse_id) 
                  WHERE one.grn_date BETWEEN '{$data['from']}' AND '{$data['to']}'  $condition
                  ORDER BY 
                  one.grn_date DESC;
          ");

            return $query->result();
      }

      // report log activity 
      function get_log_report_list()
      {

      $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
      $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
      $cid = $this->input->post('user_id');
  
      if ($cid == '') {
          $condition = "";
      } else {
          $condition = " AND u.user_id = $cid"; // Add a space before AND
      }
  
      $query = $this->db->query("SELECT * FROM log_activity la JOIN users u ON la.user_id = u.user_id WHERE active = 0 AND log_date BETWEEN '{$data['from']}' AND '{$data['to']}' $condition ORDER BY log_date DESC;");
  
      return $query->result();
  }
  //notification report list
  function all_notification_list()
  {  
      $data['from'] = date('Y-m-d', strtotime($this->input->post('from')));
      $data['to'] = date('Y-m-d', strtotime($this->input->post('to')));
      $query = $this->db->query("SELECT * FROM notification 
      WHERE read_flag = 0 AND msg_date BETWEEN '{$data['from']}' AND '{$data['to']}' ORDER BY msg_date DESC;");
  
      return $query->result();
  }

  function monthly_barcode_proccessed_barchart($date)
	{
		$query = $this->db-> query("select count(*)as em ,enq_date from enquiry_master where year(enq_date)=year('$date') group by month(enq_date);");
		return $query->result();
	}
      
      function monthly_barcode_collection_barchart($date)
	{
		$query = $this->db-> query("select count(*)as qm ,quotation_date from sales_quotation_master
             where year(quotation_date)=year('$date') group by month(quotation_date);");
		return $query->result();
	}
      
}

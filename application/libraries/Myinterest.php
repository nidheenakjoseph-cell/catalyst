<?php
   
   /**
    * 
    */
   class Myinterest  {
       
       function calculate_interest($month,$occupier_id) {
          $ratei=0.01;
		  $intacc=0;
		  $openingbal=0;
		  $credit=0;	
          //$days = (($from_date - $to_date) / 86400);	
          /*
          if($days>30)
		  {
		  	$intacc = $days * $bal * ($p); //Calculates Interest Accrued
		   	
		  } 
		    
		 
		   
		   
		  if(((($openingbal-$credit)*$ratei))<=0)
		  {
		  	$intacc=0;
			
		  $intacc = $days * $bal * ($p); //Calculates Interest Accrued
		   	
		  }
		  else
		  {
		  	$intacc=($openingbal-$credit)*$ratei;
			
		  }
		   
	 */
		  $this->load->model('occupier/ledger_transaction_model');		
		  $data['ledger_transaction_records'] =$this->ledger_transaction_model->get_records_with_dates($ledger_id, $month);
		  
		  foreach($ledger_transaction_records as $row)
		  {
		  	  
			if($for_loop == 0)
	   		{
	   			$opening_balance_occupier =$row->opening_balance;				
				$opening_balance_type_occupier=$row->opening_balance_type;
				
	   			 if($row->opening_balance_type=="DR")
	   			 $debit_amount = $debit_amount + $row->opening_balance;
	   			 $debit_amount_new = $debit_amount_new + $row->opening_balance;	   			
	   			 if($row->opening_balance_type=="CR")
	   			 $credit_amount = $credit_amount + $row->opening_balance;
				 $credit_amount_new = $credit_amount_new + $row->opening_balance;	   			 
			} 
	   		$for_loop++;
			
			if($time1>=$fromdate)
			{
				if($count==0)
				{
					
					
				}
				
			}
		  }
		  
		         }
   }
   
   
   
?>
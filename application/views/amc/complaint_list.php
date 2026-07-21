
<div class="card-body">
		<div class="dt-responsive table-responsive">
			<table id="datatable" class="table table-striped" data-toggle="data-table">
                    <thead>
                        <tr>
							<th>Sr.no</th>
                            <th>Code/Project</th>
					<th>Assigned To</th>
					<th>Receive Date</th>
					<th>Close Date</th>
					<th>Type</th>
					<th>Picture</th>
					<th width="160">Status</th>
					<th>Action</th>
				</tr>
			</thead>

			<tbody>
			<?php
			if (empty($records) || !is_array($records)) {
				$records = array();
			}
			if (empty($user_records) || !is_array($user_records)) {
				$user_records = array();
			}
			$i=1; foreach($records as $row) :?>
				<tr>
					<td><?php echo $i;$i++;?></td>
					<td>
					<a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$row->cmp_id.'';?>"><?php echo $row->cmp_code;?></a>
					<br/>
					<?php echo $row->project_name;?>
					<br/>
					<?php echo $row->location;?>	
					</td>
					<td>
						<select class="form-select form-control-sm" id="assignee_<?php echo $row->cmp_id;?>" style="min-width:150px;" onchange="saveComplaintUpdate(<?php echo $row->cmp_id;?>)">
							<option value="">Unassigned</option>
							<?php foreach($user_records as $u){ ?>
							<option value="<?php echo $u->user_id;?>" <?php echo ($row->assignee == $u->user_id ? 'selected' : '');?>><?php echo $u->user_name;?></option>
							<?php } ?>
						</select>
					</td>
                            <!-- <td><?php echo !empty($row->receive_date) ? date('d-M-Y',strtotime($row->receive_date)) : '';?></td> -->
						<td>
						<?php
						echo (!empty($row->receive_date) && $row->receive_date != '0000-00-00 00:00:00')
							? date('d-M-Y', strtotime($row->receive_date))
							: '';
						?>
						</td>
						<td>
						<?php
						echo (!empty($row->close_date) && $row->close_date != '0000-00-00 00:00:00')
							? date('d-M-Y', strtotime($row->close_date))
							: '';
						?>
						</td>					<td><?php echo $row->cmp_type;?></td>
<td>
<?php if(!empty($row->cmp_file) && file_exists(FCPATH.'public/uploaded_documents/'.$row->cmp_code.'/'.$row->cmp_file)){ ?>
    <img src="<?php echo base_url('public/uploaded_documents/'.$row->cmp_code.'/'.$row->cmp_file); ?>" width="50" height="50">
<?php } ?>
</td>					<td>
						<select class="form-select form-control-sm" id="status_<?php echo $row->cmp_id;?>" onchange="saveComplaintUpdate(<?php echo $row->cmp_id;?>)">
							<option value="Open" <?php echo ($row->cmp_status == 'Open' ? 'selected' : '');?>>Open</option>
							<option value="Visited" <?php echo ($row->cmp_status == 'Visited' ? 'selected' : '');?>>Visited</option>
							<option value="In Progress" <?php echo ($row->cmp_status == 'In Progress' ? 'selected' : '');?>>In Progress</option>
							<option value="Closed" <?php echo ($row->cmp_status == 'Closed' ? 'selected' : '');?>>Closed</option>
						</select>
					</td>
					<td>
					<a href="javascript:confirmcancel(<?php echo $row->cmp_id;?>)" title="Delete" class='delete' id='delete'><?php echo $this->session->userdata('delete_icon');?></a>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
			</table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Static Table End -->

<script>

function confirmcancel(id)
{   
	var r= confirm("Are you sure you want to Delete Record?");
	if(r == true) 
        {
      		$.ajax({
     		url: "<?php echo base_url()?>index.php/AMC/delete_cmp",
     		type: "POST",
     		data: {cmp_id:id} ,
     		success: function(msg) {
     			if(msg==1) 
     			{     	
			         alert("Record deleted"); 		
					 window.location.href="<?php echo $_SERVER['PHP_SELF']?>"; 			                     	  	  	  
				}
	        else {
		       	alert("Can't Delete record. Data already exist!!!");
	       }
	    },
	});
      		return true;
       }
        else
        	return false;
}

function saveComplaintUpdate(cmpId){
	var assignee = $('#assignee_' + cmpId).val();
	var cmp_status = $('#status_' + cmpId).val();
	$.ajax({
		url: "<?php echo base_url()?>index.php/AMC/update_complaint_assignment",
		type: "POST",
		data: {cmp_id: cmpId, assignee: assignee, cmp_status: cmp_status},
		success: function(msg) {
			if(msg == 1){
				console.log('Complaint updated');
			} else {
				alert('Unable to update complaint.');
			}
		},
		error: function() {
			alert('Update request failed. Please try again.');
		}
	});
}

</script>

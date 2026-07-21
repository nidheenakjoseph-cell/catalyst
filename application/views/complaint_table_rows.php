<?php $i = 1; foreach($cmp_list as $r): ?>
    <tr>
        <td><?php echo $i;?></td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->cmp_code; ?></a></td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->project_name; ?></a> </td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->flat_no; ?></a></td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->location; ?></a></td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"></a></td>
        
        <td><a href="<?php echo base_url().'index.php/AMC/edit_complaint/'.$r->cmp_id.'';?>"><?php echo $r->cmp_status; ?></a></td>
    </tr>
<?php endforeach; ?>
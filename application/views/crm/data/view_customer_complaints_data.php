

<?php foreach ($cus_gri as $data ): ?>
	<tr>
		<td><?= $data->cus_gri_id ?></td>
    <td><?= date("d-m-Y ", strtotime($data->cus_gri_date)) ?></td>
		<td><a href="<?= base_url("crm/print_complaint_single/".$data->cus_gri_id) ?>" class="btn btn-sm btn-info">Print</a></td>
		<td>
			<?php if ($data->cus_gri_status == 0) { ?> 
				<a href="#" class="btn btn-primary btn-sm">No Action Yet</a>
			<?php } else { ?>
				<label class="badge badge-success">Closed</label>
			<?php } ?>
		</td>
		<td><a href="<?= base_url("crm/edit_complaint/".$data->cus_gri_id) ?>" class="btn btn-sm btn-warning">Edit</a></td>
		<td><?= $data->cus_name ?></td>
    <td><?= $data->cus_phone ?></td>
    <td><?= $data->sp_contact_name ?></td>
    <td><?= $data->cus_address ?></td>
    <td><?= $data->pro_name ?></td>
    <td><?= $data->bar_barcode ?></td>
    <td><?= date('d-m-Y', strtotime($data->cus_gri_date ))?></td>
    <td><?= $data->cus_gri_grievance ?></td>
    
		
	</tr>	
<?php endforeach ?>
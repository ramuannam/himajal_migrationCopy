<?php foreach ($transport as $data) { ?>
	
	<tr>
		<td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?></td>
		<td><a href="<?= base_url("service/print_complaint_single/".$data->cus_gri_id)?>"class="btn btn-sm btn-info">Print</a></td>
		<td>
			<?php if ($data->cus_gri_status_service == 0) { ?> 
				<a href="<?= base_url("service/view_customer_complaint_single/".$data->cus_gri_id) ?>" class="btn btn-primary btn-sm">Take Action</a></td>';
			<?php } else { ?>
				<label class="badge badge-success">Closed</label>
			<?php } ?>
		</td>
    <td>
      <?php if ($data->cus_gri_status_service == 0) { ?> 
        <a href="<?= base_url("service/view_customer_complaint_single/".$data->cus_gri_id) ?>" class="btn btn-primary btn-sm">Take Action</a></td>';
      <?php } else { ?>
        <img style="height:100px" src="<?= $data->cus_gri_feedback ?>"/>
      <?php } ?>
    </td>
    <td><?= $data->cus_gri_rating ?></td>
		<td>
			 <?= $data->cus_name ?> <br><?= $data->cus_pro_barcode ?>
		</td>
		<td>
			<?= $data->cus_pro_purchase ?>
		</td>
		<td><?= $data->cus_phone ?></td>
		<!-- <td><?= $data->cus_address ?></td> -->
		
		<td><?= $data->cus_gri_grievance ?></td>
	</tr>
<?php } ?>
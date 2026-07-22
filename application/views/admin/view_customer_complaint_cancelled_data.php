

<?php foreach ($cus_gri as $data ): ?>
	<tr>
		<td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?></td>
    <td><?= date("d-m-Y ", strtotime($data->cus_gri_date)) ?></td>
	<td><?= $data->cus_gri_cancel_reason ?></td>	
		<td><?= $data->cus_name ?></td>
    <td><?= $data->cus_phone ?></td>
    <td><?= $data->sp_contact_name ?></td>
    <td><?= $data->cus_address ?></td>
   <!--  <td><?= $data->pro_name ?></td>
    <td><?= $data->bar_barcode ?></td> -->
    <!-- <td><?= date('d-m-Y', strtotime($data->cus_gri_date ))?></td> -->
    <td><?= $data->cus_gri_grievance ?></td>
    
		
	</tr>	
<?php endforeach ?>
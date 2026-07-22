<?php foreach ($transport as $data): ?>
	<tr style="color:orange">
		<td><?= $data->trans_id ?></td>
		<td><a href="<?= base_url("packer/view_transport_single/".$data->trans_id) ?>" class="btn btn-sm btn-primary me-3" >View</a></td>
		<td><a href="<?= base_url("packer/scantest/".$data->trans_id) ?>" class="btn btn-sm btn-indigo me-3" >Scan Items </a></td>
		<td><a href="<?= base_url("packer/complete_packaging/".$data->trans_id) ?>" class="btn btn-sm btn-pink me-3">Complete Packaging </a></td>
		<td><?= $data->emp_name ?></td>
		<td><?= date("d-m-Y", strtotime($data->t_date)) ?></td>
		<?php 
		if ($data->t_consignee == '0' && $data->t_dis =="0" ) {  ?>
			<td><b>SP - </b> <?= $data->sp_company ?></td>
            <td><?= $data->sp_phone ?></td>
            <td><?=  $data->sp_address ?></td>
            <td></td>';
            <td><?= $data->sp_pincode ?></td>
		<?php } elseif ($data->t_consignee == '0' && $data->t_sp =="0") { ?>
			<td><b>DIS - </b><?= $data->deal_company ?></td>
            <td> <?= $data->deal_phone ?></td>
            <td><?= $data->deal_address ?></td>
            <td></td>
            <td><?= $data->deal_pincode ?></td>
        <?php } else { ?> 
            <td><?= $data->t_consignee ?></td>
            <td><?= $data->t_consignee_mobile ?></td>
            <td><?= $data->t_address ?></td>
            <td><?= $data->state_name ?></td>
            <td><?= $data->t_pincode ?></td>
        <?php } ?>
	</tr>	
<?php endforeach ?>
<?php foreach ($transport as $data): ?>
	<tr>
		<?php 
           date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
           $year = date('y', strtotime($data->t_datetime));
           $month = date('m', strtotime($data->t_datetime));
           if ($month == '01' || $month == '02' || $month == '03') {
           	$quater = '4';
           } elseif ($month == '04' || $month == '05' || $month == '06') {
           	$quater = '1';
           } elseif ($month == '07' || $month == '08' || $month == '09') {
           	$quater = '2';
           } elseif ($month == '10' || $month == '11' || $month == '12') {
           	$quater = '3';
           }
        ?>
                                           
		<td>PI<?= $year?><?= $quater ?><?= $data->trans_id ?></td>
		<td>
			<?php 
				if ($data->t_picklist == '1' && $data->t_active_picklist == '0' && $data->t_pack_start == '1' && $data->t_pack_end == '1') { ?>
					<a href="<?= base_url("admin/cancel_transport/".$data->trans_id) ?>" class="btn btn-sm btn-danger me-3" >Cancel</a> |
	            	<a href="<?= base_url("admin/pick_transport_Active/".$data->trans_id)?>" class="btn btn-sm btn-success me-3" >DC Ready</a> 
	        <?php } else { ?>
	        		<a href="<?= base_url("admin/cancel_transport/".$data->trans_id) ?>" class="btn btn-sm btn-danger me-3" >Cancel</a>  |
					<span href="" class="btn btn-sm btn-danger">DC N.A.</span></td>';
			<?php	} ?>
		</td>
		<td><a href="<?= base_url("admin/view_transport_single/".$data->trans_id) ?>" class="btn btn-sm btn-primary me-3" >View DC</a></td>
		<td><a href="<?= base_url("admin/send_to_packer/".$data->trans_id) ?>" class="btn btn-sm btn-purple me-3">Send to Packer</a></td>
		<td>
			<?php if ($data->t_pack_start == '0') { ?>
				<span  class="btn btn-sm btn-danger me-3">Packaging Not Started</span>
			<?php  } elseif ($data->t_pack_start == '1' && $data->t_pack_end == '0') { ?>
				<span  class="btn btn-sm btn-warning me-3">Packaging Under Process</span>
			<?php } else { ?>
				<span  class="btn btn-sm btn-success me-3">Packaging Complete</span>
			<?php } ?>
		</td>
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
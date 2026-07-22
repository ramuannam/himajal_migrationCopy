<?php foreach ($transport as $data): ?>
	<tr style="color: red;">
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
			<?php if ($data->t_picklist == '1') { ?>
	           	<a href="" class="btn btn-xs btn-danger"></a>
	        <?php } else { 
	            		if ($data->t_del_note) { ?>
	            			<!-- <a href="<?= base_url("dispatch/cancel_transport/".$data->trans_id) ?>" class="btn btn-sm btn-danger me-3" >Cancel</a> |  -->
	            			<a href="<?= base_url("dispatch/pick_transport/".$data->trans_id) ?>" class="btn btn-sm btn-pink me-3" >Pick</a>
	            		<?php } else { ?>
	            			<!-- <a href="<?= base_url("dispatch/cancel_transport/".$data->trans_id) ?>" class="btn btn-sm btn-danger me-3" >Cancel</a> | -->
	            			<a href="#" class="btn btn-sm btn-pink me-3" >Order Not Comp. </a> | <a href="<?= base_url("sales/edit_transport/".$data->trans_id) ?>" class="btn btn-sm btn-danger me-3" target="_blank">Complete In Sales Panel</a>
	            		<?php } 					
			} ?>
		</td>
		<td><a href="<?= base_url("dispatch/view_transport_single/".$data->trans_id) ?>" class="btn btn-sm btn-primary me-3" >View</a></td>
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
<?php foreach ($transport as $data ): ?>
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
		<?php 
		if ($data->t_consignee == '0' && $data->t_dis =="0" ) {  ?>
			<td><b>SP - </b> <?= $data->sp_company ?></td>
            <td><?=  $data->sp_address ?></td>
            <td></td>
		<?php } elseif ($data->t_consignee == '0' && $data->t_sp =="0") { ?>
			<td><b>DIS - </b><?= $data->deal_company ?></td>
            <td><?= $data->deal_address ?></td>
            <td></td>
        <?php } else { ?> 
            <td><?= $data->t_consignee ?></td>
            <td><?= $data->t_address ?></td>
            <td><?= $data->state_name ?></td>
        <?php } ?>
		<td><?= date("d-m-Y", strtotime($data->t_datetime)) ?></td>
		<td><?= $data->trpo_name ?></td>
		<td><?= $data->t_trans_charge ?></td>
		<td><?= $data->tda_name ?></td>		
		<td><?= $data->t_delivery_charge ?></td>

	</tr>	
<?php endforeach ?>
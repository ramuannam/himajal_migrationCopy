<?php foreach ($barcode as $data): ?>
	<tr>
		<td><input type="checkbox" class="delete_checkbox form-check-label" name="bar_id[]" value="<?= $data->bar_id ?>" /></td>
		<td><?= $data->bar_id ?></td>
		<td><?= $data->pro_code ?></td>
		<td><?= $data->pro_name ?></td>
		<td>
			<?php $barcode_create= $data->bar_barcode; // membuat code barcode yang nilainya 123456789
					//settingang pada barcode 
                    $params['data'] = $barcode_create;
                    $params['level'] = 'H';
                    $params['size'] =5;

                    $params['savename'] = FCPATH . "assets/qrcode/".$barcode_create.".png";
                    $this->ciqrcode->generate($params);  ?>
            <img src="<?= base_url().'assets/qrcode/'.$data->bar_barcode.'.png' ?>" style="border-radius: 0; height: 100%; width: auto" />
		</td>
		<td><?= $data->bar_barcode ?></td>
		<td>
            <?php $check = $this->adminmodel->check_spare_barcode($data->bar_id);                                   
            	if ($check) { ?>
                	<a href="<?= base_url('stock/view_barcode_single_product/'.$data->bar_id)?>" class="btn btn-sm btn-success">View Barcodes Product</a>
                    <a href="<?= base_url('stock/view_barcode_single_product_spares/'.$data->bar_id)?>" class="btn btn-sm btn-success">View Barcodes Spare</a>
                <?php } else { ?>
                	<a href="<?= base_url('stock/view_barcode_single_product/'.$data->bar_id)?>" class="btn btn-sm btn-success">View Barcodes Product</a>
                    <a href="<?= base_url('common/create_barcode_product_spear/'.$data->bar_id)?>" class="btn btn-sm btn-warning">Create Spare Barcodes</a>
                <?php } ?>
        </td>
	</tr>
<?php endforeach ?>
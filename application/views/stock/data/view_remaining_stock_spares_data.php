

<?php foreach ($spares as $spare): ?>
	<?php 
			$session = $this->adminmodel->view_financial_year();
            $check = $this->adminmodel->view_spare_stock_is_added($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $stock_no = $this->adminmodel->total_spare_added_entry_numbers($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $rnd = $this->adminmodel->total_spares_used_in_products_between_dates($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $spare_barcodes = $this->adminmodel->stock_used_for_barcodes_between_dates($spare->spare_id, $session->fy_start_date, $session->fy_end_date);

            $stock = $this->adminmodel->total_spare_added($spare->spare_id, $session->fy_start_date, $session->fy_end_date);  

            ////////////////////////////Opening Stock ////////////////////////////////

            $stock_opening = $this->adminmodel->total_spare_added_before($spare->spare_id, $session->fy_start_date, $session->fy_end_date); 
            $stock_used_before = $this->adminmodel->total_spares_used_in_products_between_dates_opening($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $stock_used_for_barcodes = $this->adminmodel->stock_used_for_barcodes_date_opening($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $openingStock = $stock_opening->st_add_good - ($stock_used_before->sii_quantity + $stock_used_for_barcodes->ssbi_quantity) ;

            //////////////////////////// Opening Stock ////////////////////////////////

            //////////////////////////// Closing Stock ////////////////////////////////

            $closingStock = $openingStock + $stock->st_add_good - $rnd->sii_quantity - $spare_barcodes->ssbi_quantity;
	?>
	<tr>
		<td>
            <p class="tx-dark mg-b-0"><a href="<?= base_url('stock/view_spare_barcodes_unbilled/'.$spare->spare_id) ?>" class="tx-dark mg-b-0 tx-semibold"># 
            <?=$spare->spare_id ?> | <?= $spare->spare_name ?></p>
            <span class="tx-12 mg-b-0 tx-gray-500">Spare Code: <?= $spare->spare_code ?> <?=  $check ?></span></a>
        </td>
        <td><?= $openingStock ?></td>
        <td>
            <?php if ($check > 0) { ?>
                <?= $stock->st_add_quantity ?>
            <?php } else { ?>
                NA 
            <?php } ?>
        </td>
        <td>
            <?php if ($check > 0) { ?>
                <?= $stock->st_add_good ?>
            <?php } else { ?>
                NA 
            <?php } ?>
        </td>
        <td>
            <?php if ($check > 0) { ?>
                <?= $stock->st_add_damage ?>
            <?php } else { ?>
                NA 
            <?php } ?>
        </td>
        <td>
            <?php if ($check > 0) { ?>
                <?= $stock->st_add_damage_return_quantity ?>
            <?php } else { ?>
                NA 
            <?php } ?>
        </td>
        <td><?= $rnd->sii_quantity ?></td>
        <td><?= $spare_barcodes->ssbi_quantity ?></td>
        <td><?= $closingStock ?></td>
	</tr>	
<?php endforeach ?>
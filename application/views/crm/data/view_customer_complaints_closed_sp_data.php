<?php foreach ($cus_gri as $data ): ?>
	<?php date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                              $now = date('Y-m-d H:i:s');
                              $unix = mysql_to_unix($data->cus_gri_date);
                              $diff = timespan($unix, $now, '3');  
                              $greentime = date("Y-m-d H:i:s", strtotime('+48 hours', strtotime($data->cus_gri_date)));
                              $yellowtime = date("Y-m-d H:i:s", strtotime('+96 hours', strtotime($data->cus_gri_date)));
                                
                              if ($data->cat_filter_warenty == 0) {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 1) {
                                $warranty = date("Y-m-d ", strtotime('+30 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 2) {
                                $warranty = date("Y-m-d ", strtotime('+60 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 3) {
                                $warranty = date("Y-m-d ", strtotime('+91 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 4) {
                                $warranty = date("Y-m-d ", strtotime('+121 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 5) {
                                $warranty = date("Y-m-d ", strtotime('+152 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 6) {
                                $warranty = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 7) {
                                $warranty = date("Y-m-d ", strtotime('+213 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 8) {
                                $warranty = date("Y-m-d ", strtotime('+244 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 9) {
                                $warranty = date("Y-m-d ", strtotime('+274 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 10) {
                                $warranty = date("Y-m-d ", strtotime('+304 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 11) {
                                $warranty = date("Y-m-d ", strtotime('+335 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 12) {
                                $warranty = date("Y-m-d ", strtotime('+365 days', strtotime($data->cus_pro_purchase)));
                              } else {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              }

                              if ($data->cat_electric_warenty == 0) {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 1) {
                                $warranty1 = date("Y-m-d ", strtotime('+30 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 2) {
                                $warranty1 = date("Y-m-d ", strtotime('+60 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 3) {
                                $warranty1 = date("Y-m-d ", strtotime('+91 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 4) {
                                $warranty1 = date("Y-m-d ", strtotime('+121 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 5) {
                                $warranty1 = date("Y-m-d ", strtotime('+152 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 6) {
                                $warranty1 = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 7) {
                                $warranty1 = date("Y-m-d ", strtotime('+213 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 8) {
                                $warranty1 = date("Y-m-d ", strtotime('+244 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 9) {
                                $warranty1 = date("Y-m-d ", strtotime('+274 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 10) {
                                $warranty1 = date("Y-m-d ", strtotime('+304 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 11) {
                                $warranty1 = date("Y-m-d ", strtotime('+335 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 12) {
                                $warranty1 = date("Y-m-d ", strtotime('+365 days', strtotime($data->cus_pro_purchase)));
                              } else {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              }
                              ?>
	<tr>
		<td><?= $data->cus_gri_id ?></td>
		<td><a href="<?= base_url("crm/print_complaint_single/".$data->cus_gri_id) ?>" class="btn btn-sm btn-info">Print</a></td>
		<td>
			<?php if ($data->cus_gri_status == 0) { ?> 
				<button class="btn btn-primary btn-sm" type="button" data-toggle="modal" data-target="#exampleModal<?= $data->cus_gri_id ?>">Check & Close</button>

        <div class="modal fade" id="exampleModal<?= $data->cus_gri_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <?php echo form_open_multipart('crm/update_complaint_status/'.$data->cus_gri_id) ?> 
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Add Feedback</label>
                        <?php echo form_input(['name' => 'crm_feedback' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Add Feedback" , 'value' => set_value('crm_feedback')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="exampleInputPassword4">Add Receipt No.</label>
                        <?php echo form_input(['name' => 'receipt' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Add Receipt No." , 'value' => set_value('receipt')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success mr-2">Submit</button>
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>
			<?php } else { ?>
				<label class="badge badge-success">Closed</label>
			<?php } ?>
		</td>
    
    <td>
      <?php if($data->cus_gri_status_service == 0) { ?>
        NA
      <?php } else { ?> 
        <img src="<?= $data->cus_gri_feedback ?>" style="height: 100px;">
      <?php }  ?>
    </td>
    <td><?= $data->cus_gri_rating ?> / 5</td>
    <td><?= $data->cus_name ?></td>
    <td><?= date("d-m-Y ", strtotime($data->cus_pro_purchase)) ?></td>
    <td>
      <?php if ($warranty >= $now) { ?>
              <label class="badge badge-success">In warranty</label>
            <?php } else { ?>
              <label class="badge badge-danger">No warranty</label>
            <?php } ?>
    </td>
    <td>
      <?php if ($warranty1 >= $now) { ?>
              <label class="badge badge-success">In warranty</label>
            <?php } else { ?>
              <label class="badge badge-danger">No warranty</label>
            <?php } ?>
    </td>
    <td><?= $data->cus_phone ?></td>
    <td><?= $data->cus_address ?></td>
    <td>
      <?php if ($now > $yellowtime) { ?>
                <span class="text-danger"><?= $diff ?></span>
            <?php } else { 
                if ($now > $greentime && $now < $yellowtime) { ?>
                  <span class="text-warning"><?= $diff ?></span>
                <?php } else { ?>
                  <span class="text-success"><?= $diff ?></span>
            <?php } } ?>
    </td>
    <td><?= $data->cus_gri_grievance ?></td>
    <td>
      <?php if($data->cus_gri_status == 0)  { ?>
        <a href="<?= base_url("crm/print_complaint_single/".$data->cus_gri_id) ?>" target="_blank"><label class="badge badge-danger">Open</label></a>
      <?php } else { ?>
        <a href="<?= base_url("crm/print_complaint_single/".$data->cus_gri_id) ?>" target="_blank"><label class="badge badge-success">Closed</label></a>
      <?php } ?>
    </td>
    
    <td><?= $data->sp_company ?></td>
    <td><?= $data->sp_contact_name ?></td>
    <td><?= $data->sp_phone ?></td>
    <td><?= $data->cus_gri_reply ?></td>
    <td><?= date("d-m-Y ", strtotime($data->cus_gri_date)) ?></td>
  </tr> 
	</tr>	
<?php endforeach ?>
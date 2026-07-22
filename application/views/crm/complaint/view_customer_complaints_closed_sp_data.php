<?php foreach ($cus_gri as $data ): ?>
	<tr>
		<td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?></td>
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
                        <?php echo form_input(['name' => 'receipt' , 'type' => 'text' , 'class' => 'form-control', 'required' => ''  ,'placeholder' => "Add Receipt No." , 'value' => set_value('receipt')  ]) ?>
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
    <td><?= $data->cus_gri_coupon ?></td>
    <td><?= $data->cus_gri_amount ?></td>
    <td><?= $data->cus_phone ?></td>
    <td><?= $data->cus_address ?></td>
    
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
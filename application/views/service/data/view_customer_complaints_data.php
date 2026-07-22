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
			<?php if ($data->cus_gri_postpone == 0) { ?> 
				<a href="" data-toggle="modal" data-target="#exampleModal<?= $data->cus_gri_id  ?>" class="btn btn-warning btn-sm">Postpone</a></td>';
			<?php } else { ?>
				<label class="badge badge-success">Already Postponed</label>
			<?php } ?>
		</td>
		<td>
			 <?= $data->cus_name ?> <br><?= $data->cus_pro_barcode ?>
		</td>
		<td>
			<?= $data->cus_pro_purchase ?>
		</td>
		<?php $customer_transport = $this->adminmodel->view_transport_customer($data->cus_id)  ?>
		<td>
			<?php if ($customer_transport): ?>
				<?= $customer_transport->cus_sales_remark ?>
			<?php endif ?>
				
		</td>
		
		<td><?= $data->cus_phone ?></td>
		<!-- <td><?= $data->cus_address ?></td> -->
		<!-- <td>
			<?php if ($now > $yellowtime) { ?>
               	<span class="text-danger"><?= $diff ?></span>
            <?php } else {
               	if ($now > $greentime && $now < $yellowtime) { ?>
               		<span class="text-warning"><= $diff ?></span>
            <?php } else { ?>
               		<span class="text-success"><?= $diff ?></span>
            <?php }
        	} ?>
		</td> -->
		<td><?= $data->cus_gri_grievance ?></td>
						<div class="modal fade" id="exampleModal<?= $data->cus_gri_id  ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add Remark</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body">
                                    <div class="row">
                                      <div class="col-md-12">
                                          <?php echo form_open_multipart('cre/close_lead/'.$data->cus_gri_id ) ?>
                                          <div class="form-group row">
                                            <div class="col-sm-9"> 
                                            
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <div class="col-sm-9"> 
                                            <button class="btn btn-danger">Submit</button>
                                            </div>
                                          </div>
                                          </form>
                                      </div>
                                    </div>
                                    
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              </div>
                            </div>
                          </div>
                        </div>
	</tr>
<?php } ?>
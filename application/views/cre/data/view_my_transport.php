<?php foreach ($transport as $data): ?>
	<?php if ($data->t_pack_start == '0'): ?>
		<tr style="color: red;">
	<?php elseif($data->t_pack_start == '1' && $data->t_pack_end == '0' && $data->t_dc_print = '0'): ?>
		<tr style="color:orange;">
    <?php elseif($data->t_pack_start == '1' && $data->t_pack_end == '1' && $data->t_dc_print = '1'): ?>
		<tr style="color:green;">
	<?php else: ?>
		<tr>
	<?php endif ?>
		<td><?= $data->trans_id ?> - Lead ID - <?= $data->t_lead_id ?> </td>
		<td><a href="<?= base_url('cre/edit_transport/'.$data->trans_id) ?>" class="btn btn-sm btn-primary me-3" >View</a></td>
		<td><?= date("d-m-Y", strtotime($data->t_datetime)) ?></td>
		<td>
			<?php if ($data->t_actual_dispatch_date == 0000-00-00): ?>
				<?= date("d-m-Y", strtotime($data->t_actual_dispatch_date)) ?>
			<?php else: ?>
				NA
			<?php endif ?>
		</td>
		<?php $customer_transport = $this->adminmodel->view_customer_transport($data->trans_id)  ?>
		<td>
			<?php if ($customer_transport): ?>
				<?= $customer_transport->cus_sales_remark ?>
			<?php endif ?>
		</td>		
		<td>
			<?php if ($data->t_cancel == '1'): ?>
				<span  class="btn btn-sm btn-danger me-3">Order Cancelled</span>
			<?php else: ?>
				<?php if ($data->t_pack_start == 0): ?>
					<span  class="btn btn-sm btn-danger me-3">Processing Not Started</span>
				<?php elseif($data->t_pack_start == 1 && $data->t_active_picklist == 0): ?>
					<span  class="btn btn-sm btn-warning me-3">Under Process</span>
				<?php elseif($data->t_pack_start == 1 && $data->t_pack_end == 1 && $data->t_picklist == 1 && $data->t_active_picklist == 1 ): ?>
					<span  class="btn btn-sm btn-success me-3">Complete</span>
				<?php endif ?>
			<?php endif ?>
		</td>
		<td>
			<?php if ($data->t_pack_start == '1' && $data->t_pack_end == '1' && $data->t_picklist == '1'  && $data->t_active_picklist == '1'): ?>
				<?php if ($data->t_dis =="0" && $data->t_sp =="0" ) :  ?>
					
						
						<?php $comp = $this->adminmodel->view_customer_complaint_single_by_transport_id($data->trans_id);  ?>
							
							<?php if ($customer_transport): ?>
								<?php if ($customer_transport->cus_convert): ?>
										<a href="#" class="btn btn-sm me-3"style="background-color: orange;" >Request Registered </a>
								<?php elseif($comp->cus_gri_service_pro == 'NULL'): ?>
									<a href="#" class="btn btn-sm me-3" style="background-color: orange;" >Assigning Pending</a>
								<?php elseif($comp->cus_gri_status_service == '0'): ?>
									<a href="#" class="btn btn-sm me-3" style="background-color: orange;">Assigned to <?= $comp->sp_contact_name ?></a>
								<?php elseif($comp->cus_gri_status == 1): ?>
									<a href="#" class="btn btn-sm me-3 btn-success">Completed</a>
								<?php endif ?>
								
									

								
							<?php else: ?>
								<a href="<?= base_url('sales/convert_to_customer/'.$data->trans_id)?>" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#exampleModal<?= $data->trans_id ?>">Raise A Request</a>
								<div class="modal fade" id="exampleModal<?= $data->trans_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
						                          <div class="modal-dialog" role="document">
						                            <div class="modal-content">
						                              <div class="modal-header">
						                                <h5 class="modal-title" id="exampleModalLabel">Add remark</h5>
						                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						                                  <span aria-hidden="true">&times;</span>
						                                </button>
						                              </div>
						                              <div class="modal-body">
						                                
						                                
						                                    <p class="card-description">
						                                    </p>
						                                    <div class="row">
						                                      <div class="col-md-12">
						                                        
						                                          <?php echo form_open_multipart('sales/convert_to_customer/'.$data->trans_id) ?>
						                                          <div class="form-group row">
						                                            <div class="col-sm-12"> 
						                                            <?php echo form_input(['name' => 'remark' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Remark" , 'value' => set_value('remark')  ]) ?> 
						                                            </div>
						                                            <div class="col-sm-12"> 
						                                            <button type="submit" class="btn btn-success mr-2">Submit</button>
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
							<?php endif ?>
								
							


				<?php else: ?>
				 	<a href="#" class="btn btn-sm btn-warning me-3">Dealer / Dis. / SP</a>
				<?php endif ?>
			<?php else: ?>
			 	<a href="#" class="btn btn-sm btn-warning me-3">Not Dispatched</a>
			<?php endif ?>
			
		</td>
		<td>
			<?php $comp = $this->adminmodel->view_customer_complaint_single_by_transport_id($data->trans_id) ?>
			<?php if ($comp): ?>
				<?php if ($comp->cus_gri_status == '1'): ?>
					<span style="color:green">Installed</span>	
				<?php else: ?>
					<span>Pending</span>
				<?php endif ?>
				
			<?php else: ?>
				No Data	
			<?php endif ?>
			
		</td>
		<?php if ($data->t_consignee == '0' && $data->t_dis =="0" ) : ?>
			<td><b>SP - </b><?= $data->sp_company ?></td>
	        <td><?= $data->sp_phone ?></td>
	        <td><?= $data->sp_address ?></td>
	        <td></td>
	        <td><?= $data->sp_pincode ?></td>	
		<?php elseif($data->t_consignee == '0' && $data->t_sp =="0"): ?>
			<td><b>DIS - </b><?= $data->deal_company ?></td>
	        <td><?= $data->deal_phone ?></td>
	        <td><?= $data->deal_address ?></td>
	        <td></td>
	        <td><?= $data->deal_pincode ?></td>
	    <?php else: ?>
	    	<td><?= $data->t_consignee ?></td>
	        <td><?= $data->t_consignee_mobile ?></td>
	        <td><?= $data->t_address ?></td>
	        <td><?= $data->state_name ?></td>
	        <td><?= $data->t_pincode ?></td>
		<?php endif ?>
	</tr>
	
<?php endforeach ?>




<!-- <td>
			<?php if ($data->t_pack_start == '1' && $data->t_pack_end == '1' && $data->t_dc_print = '1'): ?>
				<?php if ($data->t_dis =="0" && $data->t_sp =="0" ) :  ?>
					<?php  $num = $this->adminmodel->view_transport_product_number($data->trans_id);  ?>
						<?php if ($num>'1') { ?>		
							
							<a href="#" class="btn btn-sm btn-info me-3">More Then Two Products</a>			
						
						<?php } else { ?>
							<?php $tp = $this->adminmodel->view_transport_product_single_row($data->trans_id); ?>
								<?php if ($tp): ?>
									<?php if ($tp->tp_quan > '1') { ?>
									<a href="#" class="btn btn-sm btn-info me-3">Single Products More Quantity</a>		
									<?php } else { ?>
										<?php $customer_transport = $this->adminmodel->view_customer_transport($data->trans_id)  ?>
										<?php if ($customer_transport): ?>
											<a href="#" class="btn btn-sm btn-success me-3">Already Converted</a>
										<?php else: ?>
											<a href="<?= base_url('sales/convert_to_customer/'.$data->trans_id)?>" class="btn btn-sm btn-success me-3">Convert to Customer</a>
										<?php endif ?>
									
									<?php	} ?>
								<?php else: ?>
									<a href="#" class="btn btn-sm btn-info me-3">No Products</a>
								<?php endif ?>
								
							<?php } ?>


				<?php else: ?>
				 	<a href="#" class="btn btn-sm btn-warning me-3">Dealer / Dis. / SP</a>
				<?php endif ?>
			<?php else: ?>
			 	<a href="#" class="btn btn-sm btn-warning me-3">Not Dispatched</a>
			<?php endif ?>
			
		</td> -->
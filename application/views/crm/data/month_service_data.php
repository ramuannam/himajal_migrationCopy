
<?php foreach ($cus_gri as $data ): ?>
	<tr>
		<?php 
                          date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                          $now = date('Y-m-d');
                          $fourstart = date("Y-m-d ", strtotime('+240 days', strtotime($data->cus_pro_purchase)));
                          $fourend = date("Y-m-d ", strtotime('+246 days', strtotime($data->cus_pro_purchase)));
                          ?>
                          <?php if ($now > $fourstart && $now < $fourend): ?>
                          <td><?= $data->cus_id ?> </td>
                          <td><?= $data->cus_name ?> </td>
                          <td><?= $data->cus_phone ?></td>
                          <td><?= $data->cus_pro_barcode ?></td>
                          <td><?= $data->cus_pro_name ?></td>
                          <td><?= $data->cus_pro_purchase ?></td>
                          <td><?= $data->state_name ?></td>
                          <td><?= $data->city_name ?></td>
                          <td><?= $data->town_name ?></td>
                          <td><?= $data->cus_address ?></td>
                          <td>
                              <div class="btn-group dropdown">
                                <button type="button" class="btn btn-success dropdown-toggle btn-xs" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  Manage
                                </button>
                                <?php if ($this->session->userdata('emp_role') == 7): ?>
                                  <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?= base_url('crm/edit_customer/'.$data->cus_id)?>">
                                      <i class="fa fa-history fa-fw"></i>Edit Details </a>
                                    <a class="dropdown-item" href="<?= base_url('crm/add_complaint/'.$data->cus_id)?>">
                                      <i class="fa fa-reply fa-fw"></i>Add Complaint</a>
                                  </div>
                                <?php else: ?>
                                  
                                <?php endif ?>
                                
                              </div>
                          </td>
                          <?php else: ?>
                            
                          <?php endif ?>
		
	</tr>	
<?php endforeach ?>
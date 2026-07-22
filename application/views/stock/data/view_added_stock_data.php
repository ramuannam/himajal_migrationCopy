<?php foreach ($stock_added as $data) { ?> 
                        <tr>
                          <?php 
                                  $checked = $data->st_add_good + $data->st_add_damage; 
                                  $unchecked = $data->st_add_quantity - $checked ;
                          ?>
                          <td>
                            <?php if ($data->st_add_date): ?>
                                NA  
                            <?php else: ?>
                                <a href="<?= base_url() ?>" class="btn btn-xs btn-primary" data-toggle="modal" data-target="#exampleModal">Add Date</a>
                                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Update Date</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                        </button>
                                      </div>
                                      <div class="modal-body">
                                        <?php echo form_open('stock/update_stock_add_date/'.$data->st_add_id) ?> 
                                            <div class="row">
                                              <div class="col-md-12">
                                                <div class="form-group row">
                                                  <label class="col-sm-3 col-form-label">Select Date</label>
                                                  <div class="col-sm-9">
                                                    <?php echo form_input(['name' => 'st_add_date' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Add Date" , 'value' => set_value('st_add_date')  ]) ?>                                                    
                                                  </div>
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
                            <?php endif ?>
                          </td>
                          <td><?= $data->st_add_id ?></td>
                          <td><?= $data->vendor_company ?></td>                     
                          <td><?= $data->st_add_date ?></td>
                          <td><?= $data->st_add_lr ?></td>
                          <td><?= $data->st_add_invoice ?></td>
                          <td><?= $data->st_add_transporter ?></td>
                          <td><?= $data->spare_code ?></td>
                          <td><?= $data->spare_name ?></td>
                          <td><?= $data->st_add_quantity ?></td>
                          <td><?= $data->st_add_good ?></td>
                          <td><span class="text-danger"><?= $data->st_add_damage ?></span></td>
                          <td>
                            <?php if ($unchecked == '0' && $data->st_add_damage_return == '0'){?> 
                              <?php if ($data->st_add_damage > '0'){?>  
                                <a href="<?= base_url('stock/return_damage_spare/'.$data->st_add_id)?>" class="btn btn-xs btn-danger">Return</a>
                              <?php } else { ?>
                                <span class="btn btn-xs btn-warning">No Retuns</span>
                              <?php } ?>                               
                            <?php } elseif ($unchecked > '0' && $data->st_add_damage_return == '0') {?>
                              <span class="btn btn-xs btn-success">PCF</span>
                            <?php } else { ?>
                              <span class="btn btn-xs btn-info">Returned</span>
                            <?php } ?>
                          </td>



                          <td><?= $unchecked ?>
                          </td>


                          <td>
                            <a href="" class="btn btn-xs btn-success" data-toggle="modal" data-target="#my<?= $data->st_add_id?>">Add Good Product</a>
                            <div id="my<?= $data->st_add_id?>" class="modal fade" role="dialog">
                              <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                  
                                  <div class="modal-body">
                                    <?php echo form_open('stock/add_as_good_product/'.$data->st_add_id) ?> 
                                        <h4>Add Stock Good</h4>
                                        <?= form_hidden('spare_id', $data->spare_id) ?>
                                        <?= form_hidden('firm', $data->st_add_firm) ?>
                                        <?= form_hidden('total', $data->st_add_quantity) ?>
                                        <div class="form-group">
                                          <label>Good Quantity</label>
                                           <?php echo form_input(['name' => 'quantity' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Enter Quantity" , 'required' => '', 'value' => set_value('quantity')  ]) ?>
                                        </div>
                                        <div class="form-group">
                                          <label>Damage Quantity</label>
                                           <?php echo form_input(['name' => 'damage' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Enter Quantity Damage" , 'value' => set_value('damage')  ]) ?>
                                        </div>
                                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                                        
                                    </form>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>

                              </div>
                            </div>
                          </td> 
                          <td><a href="<?= base_url('stock/reset_add_as_good_data/'.$data->st_add_id)?>" class="btn btn-xs btn-danger">Reset Data</a></td>
                        </tr>
                        <?php } ?>

<?php foreach ($cus_gri as $data ): ?>

  <tr>
    <td>CN<?= date("md ", strtotime($data->cus_gri_date)) ?><?= $data->cus_gri_id ?></td>
    <td><a href="<?= base_url("crm/print_complaint_single/".$data->cus_gri_id) ?>" class="btn btn-sm btn-info">Print</a></td>
    <td>
      <?php if ($data->cus_gri_status == 0) { ?> 
        <a href="#" class="btn btn-primary btn-sm">No Action Yet</a>
      <?php } else { ?>
        <?= $data->cus_gri_crm_feedback ?><br>
        <!-- <label class="badge badge-success">Closed</label> -->
      <?php } ?>
    </td>
    <td>
      <?php if($data->cus_gri_status == 0) { ?>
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
    <td><?= $data->cus_gri_reply ?></td>
    <td><?= date("d-m-Y ", strtotime($data->cus_gri_date)) ?></td>
    <td>
                                  <?php if ($data->cus_gri_postpone == 1) : ?>
                                      <?php $postpone_data = $this->adminmodel->view_complaint_postpone_of_complaint($data->cus_gri_id);  ?>
                                      <?php foreach ($postpone_data as $pd): ?>
                                        <p>Postpone By - <?= $pd->sp_contact_name ?> <?= $pd->emp_name ?>  | Reason - <?= $pd->cp_reason ?> | New Date - <?= $pd->cp_date ?> | Postponed On - <?= $pd->cp_datetime ?> </p>  
                                      <?php endforeach ?>
                                  <?php else: ?>
                                      
                                  <?php endif ?>
                              </td>

  </tr> 
<?php endforeach ?>
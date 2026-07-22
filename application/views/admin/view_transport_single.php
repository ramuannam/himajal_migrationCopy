<script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank');
       popupWin.document.open();
       popupWin.document.write('<html><head><style>.table td {padding:0} .col-form-label { font-size: 13px !important} </style><link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/bootstrap/css/bootstrap.min.css"/>      <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/font-awesome/css/font-awesome.min.css"/>  <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/flag-icon/flag-icon.min.css"/>       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/simple-line-icons/css/simple-line-icons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/ionicons/css/ionicons.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/toastr/toastr.min.css"> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/plugins/apex-chart/apexcharts.css">       <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/app.min.css"/> <link type="text/css" rel="stylesheet" href="<?= base_url();?>assets/css/style.min.css"/><style> body, p {color: #000; !important } .table td, .table th { padding: 0.25rem; }</style> </head><body onload="window.print()">' + divToPrint.innerHTML + '</html>');         popupWin.document.close(); }
   </script>
            <!--/ Page Header End -->  
            <!--================================-->
            <!-- Page Inner Start -->
            <!--================================-->
            <div class="page-inner">
               <!--================================-->
               <!-- Main Wrapper Start -->
               <!--================================-->
               <div id="main-wrapper">
                  <!--================================-->
                  <!-- Breadcrumb Start -->
                  <!--================================-->
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">View Order</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('dispatch/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">View Order</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Basic Table Start -->
                     <!--================================-->
                     <div class="col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 View Order
                              </h4>
                              <div class="">
                                <input type="button" class="btn btn-primary btn-xs" value="PRINT" onclick="PrintDiv();" />
                              </div>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <?php if ( $error = $this->session->flashdata('message')): ?>
                                 <div class="alert alert-success text-center">
                                   <?= $error ?>
                                 </div>
                              <?php endif; ?>
                              <?php if ( $error = $this->session->flashdata('error')): ?>
                                 <div class="alert alert-danger text-center">
                                   <?= $error ?>
                                 </div>
                              <?php endif; ?>
                           
                           <div class="card-body" id="divToPrint">
                                 <div class="p-3">
                                 <?php if ($transport->t_picklist == '0' && $transport->t_cancel != '1'): ?>
                                      <h4 class="card-title">QUOTATION (Picklist)</h4>
                                   <?php elseif ($transport->t_picklist == '1' && $transport->t_active_picklist == '0'  && $transport->t_cancel != '1'): ?>
                                      <h4 class="card-title">QUOTATION (Active List) </h4>
                                   <?php elseif ($transport->t_picklist == '1' && $transport->t_active_picklist == '1' && $transport->t_dc_print == '0'  && $transport->t_cancel != '1'): ?>
                                      <h4 class="card-title">QUOTATION (DC Print)</h4>
                                   <?php elseif ($transport->t_picklist == '1' && $transport->t_active_picklist == '1' && $transport->t_dc_print == '1' && $transport->t_cancel != '1'): ?>
                                      <h4 class="card-title">QUOTATION (Dispatched)</h4>
                                   <?php elseif ($transport->t_cancel == '1'): ?>
                                      <h4 class="card-title">CANCELLED QUOTE</h4>
                                   <?php else: ?>
                                      <h4 class="card-title">QUOTATION</h4>
                                   <?php endif ?>
                                   <div class="row border">
                                     <!-- <div class="col-md-6">
                                       <div class="row">
                                         <div class="col-md-4">
                                           <img src="http://himajal.com/img/logo.png" class="img-fluid mt-4 pl-4 pr-2"  />
                                         </div>
                                         <div class="col-md-8 border-left border-right">
                                           <h5><b><?= $admin->ad_text ?></b></h5>
                                           <p class="m-0"><?= $admin->ad_company ?></p>
                                           <p class="m-0 "><?= $admin->ad_address ?></p>
                                           <p class="m-0 ">Contact No. - <?= $admin->ad_phone ?></p>
                                           <p class="m-0 ">GSTIN/UIN - <?= $admin->ad_gst ?></p>
                                           <p class="m-0 ">Email - sales@cilitec.com</p>
                                         </div>
                                       </div>
                                     </div> -->
                                     <div class="col-6">
                                       <div class="row">
                                          <div class="col-12 border-right">
                                            Customer Details<br>
                                            <?php if ($transport->t_consignee == '0' && $transport->t_dis =="0" ){ ?> <!-- Service Provider -->
                                              <b><?= $transport->sp_company?></b><br>
                                              Address - <?= $transport->sp_address ?><br>
                                              Pincode - <?=  $transport->sp_pincode ?><br>
                                              Mobile - <?= $transport->sp_phone ?><br>
                                              GST - <?= $transport->sp_gst ?>
                                                
                                            <?php } elseif ($transport->t_consignee == '0' && $transport->t_sp =="0") { ?>  <!-- Distributor -->
                                              <b><?= $transport->deal_company?></b><br>
                                              Address - <?= $transport->deal_address?><br>
                                              Mobile - <?= $transport->deal_phone?><br>
                                              Pincode - <?=  $transport->deal_pincode?><br>
                                              GST - <?= $transport->deal_gst ?>

                                            <?php } else { ?> <!-- Service Provider -->
                                              <b><?= $transport->t_consignee?></b><br>
                                              Address - <?= $transport->t_address?><br>
                                              State - <?= $transport->state_name?><br>
                                              Pincode - <?=  $transport->t_pincode?><br>
                                              Mobile - <?= $transport->t_consignee_mobile?><br>
                                            <?php } ?>
                                            Punch Date - <b><?= date('d-m-Y', strtotime($transport->t_datetime)) ?></b><br>
                                            <?php if ($transport->t_actual_dispatch_date != '0000-00-00') { ?>
                                              Dispatch Date - <b><?= date('d-m-Y', strtotime($transport->t_actual_dispatch_date)) ?></b>
                                            <?php }  ?>
                                            
                                          </div>
                                          <div class="col-md-4">
                                            
                                          </div>
                                          <div class="col-md-8 border-left border-right">
                                            
                                          </div>
                                        </div>
                                     </div>
                                     <div class="col-6">
                                       <div class="row border-bottom">
                                         <div class="col-6">
                                           Quotation Number<br>
                                           <?php 
                                            date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                                            $year = date('y');
                                            $month = date('m');
                                            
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
                                           <b>PI<?= $year?><?= $quater ?><?= $transport->trans_id ?></b>
                                         </div>
                                         <div class="col-6 border-left borde">
                                           Expected Delivery Date<br>
                                           <b><?= date("d-m-Y", strtotime($transport->t_date)) ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top">
                                         <div class="col-6">
                                           Delivery Note<br>
                                           <b><?= $transport->t_del_note ?></b>
                                         </div>
                                         <div class="col-6 border-left">
                                           Term of Payment<br>
                                           <b><?= $transport->t_payment_term ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top border-bottom">
                                         <div class="col-6">
                                           Number of Cartons<br>
                                           <b><?php if ($transport->t_pack_end == '1'): ?>
                                             <b><?= $transport->t_cartons ?></b>
                                           <?php else: ?>
                                            NA
                                           <?php endif ?></b>
                                         </div>
                                         <div class="col-6 border-left">
                                           Remarks<br>
                                           <b><?= $transport->t_remark ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top  border-left">
                                         <div class="col-6">
                                           Transporter <a href="" class="tx-10 pl-3" data-toggle="modal" data-target="#m_modal_1">EDIT</a><br>
                                           <b><?php if ($transport->t_transporter): ?>
                                             <b><?= $transport->trpo_name ?></b>
                                           <?php else: ?>
                                            NA
                                           <?php endif ?></b>
                                         </div>
                                         <div class="col-6 border-left">
                                           Transport Charges<br>
                                           <b>Rs. <?= $transport->t_trans_charge ?></b>
                                         </div>
                                       </div>
                                        
                                       <div class="row border-top  border-left">
                                         <div class="col-6">
                                           Delivery Agent<br>
                                           <b><?php if ($transport->t_delivery_agent): ?>
                                             <b><?= $transport->tda_name ?></b>
                                           <?php else: ?>
                                            NA
                                           <?php endif ?></b>
                                         </div>
                                         <div class="col-6 border-left">
                                           Delivery Charges<br>
                                           <b>Rs. <?= $transport->t_delivery_charge ?></b>
                                         </div>
                                       </div>
                                       <div class="row border-top  border-left">
                                         <div class="col-6">
                                           Source<br>
                                           <b><?= $transport->emp_name ?></b>
                                         </div>
                                         <div class="col-6 border-left">
                                           
                                         </div>
                                       </div>
                                     </div>
                                   </div>

                                   
                                   
                                   
                                   <div class="row border-top">
                                     <div class="col-md-12">
                                       <div class="row">
                                         <div class="col-12">
                                           <p><b>Item Details</b></p>
                                         </div>
                                         <div class="col-12 border" style="overflow-x:scroll;">
                                           
                                           <table id="" class="table table-striped" >
                                             <thead>
                                               <tr>
                                                 <th>Item Name</th>
                                                 <th>Item Price</th>
                                                 <th>Quantity</th>
                                                 <th>Value</th>
                                                 <th>Action  <a href="" class="tx-10 pl-3" data-toggle="modal" data-target="#m_modal_pro_add1">Add Product</a> | <a href="" class="tx-10 pl-3" data-toggle="modal" data-target="#m_modal_sp_add1">Add Spare</a></th>
                                               </tr>
                                             </thead>
                                             <tbody>
                                              <?php foreach ($trans_pro as $tp): ?>
                                                <tr>
                                                 <td><?= $tp->pro_name ?><br>
                                                   <?php $items = $this->adminmodel->get_bill_items_of_transport($transport->trans_id, $tp->pro_id);  ?>
                                                   <?php foreach ($items as $items): ?>
                                                      <b>Item Barcode - <?= $items->bar_barcode  ?></b>
                                                      <br>  
                                                   <?php endforeach ?>
                                                 </td>
                                                 <td><?= $tp->tp_price ?></td>
                                                 <td><?= $tp->tp_quan ?></td>
                                                 <td><?=  (int)$tp->tp_price * (int)$tp->tp_quan ?> </td>
                                                 <td><a href="" class="tx-10 pl-3" data-toggle="modal" data-target="#m_modal_2<?= $tp->tp_id ?>">Edit</a> | <a href="<?= base_url('common/delete_transport_product_item/'.$tp->tp_id) ?>" class="tx-10 pl-3" >Delete</a></td>
                                                </tr>

                                                <div class="modal" id="m_modal_2<?= $tp->tp_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_2" style="display: none;" aria-hidden="true">
                                                   <div class="modal-dialog" role="document">
                                                      <div class="modal-content">
                                                         <div class="modal-header">
                                                            <h5 class="modal-title" id="">Edit Item</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                                            </button>
                                                         </div>
                                                         <?php echo form_open('common/update_transport_product/'.$tp->tp_id) ?> 
                                                         <div class="modal-body">
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Item Date<br>
                                                                <select class="form-control" name="tp_pro" required="">
                                                                  <option value="<?= $tp->pro_id?>"><?= $tp->pro_name ?></option>
                                                                  <option value="">Select Product</option>
                                                                  <?php foreach ($product as $pro): ?>
                                                                    <option value="<?= $pro->pro_id ?>"><?= $pro->pro_name ?></option>
                                                                  <?php endforeach ?>
                                                                </select>
                                                              </div>
                                                              <div class="col-md-6">
                                                                Item Price
                                                                <?php echo form_input(['name' => 'price' ,  'required' => '','type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Item Price" , 'value' => set_value('price', $tp->tp_price)  ]) ?>
                                                              </div>
                                                            </div>
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Quantity
                                                                <?php echo form_input(['name' => 'quantity' , 'required' => '', 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Quantity" , 'value' => set_value('quantity', $tp->tp_quan)  ]) ?>
                                                              </div>
                                                              <div class="col-md-6">
                                                                
                                                              </div>
                                                              <div class="col-4 pt-3">
                                                                <button type="submit" class="btn btn-success mr-2">Submit</button>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         </form> 
                                                         <div class="modal-footer">
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>  

                                              <?php endforeach ?>
                                              <?php foreach ($trans_spare as $ts): ?>
                                                <tr>
                                                 <td><?= $ts->spare_name ?><br>
                                                   <?php $items = $this->adminmodel->get_bill_items_spare_of_transport($transport->trans_id, $ts->spare_id);  ?>
                                                   <?php foreach ($items as $items): ?>
                                                      <b>Item Barcode - <?= $items->bs_barcode  ?></b>
                                                      <br>  
                                                   <?php endforeach ?>
                                                 </td>
                                                 <td><?= $ts->ts_price ?></td>
                                                 <td><?= $ts->ts_quan ?></td>
                                                 <td><?=  (int)$ts->ts_price * (int)$ts->ts_quan ?> </td>
                                                 <td><a href="" class="tx-10 pl-3" data-toggle="modal" data-target="#m_modal_3<?= $ts->ts_id ?>">Edit</a> | <a href="<?= base_url('common/delete_transport_spare_item/'.$ts->ts_id) ?>" class="tx-10 pl-3" >Delete</a></td>
                                                </tr>

                                                <div class="modal" id="m_modal_3<?= $ts->ts_id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_2" style="display: none;" aria-hidden="true">
                                                   <div class="modal-dialog" role="document">
                                                      <div class="modal-content">
                                                         <div class="modal-header">
                                                            <h5 class="modal-title" id="">Edit Item</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                                            </button>
                                                         </div>
                                                         <?php echo form_open('common/update_transport_spare/'.$ts->ts_id) ?> 
                                                         <div class="modal-body">
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Item Date<br>
                                                                <select class="form-control" name="ts_spare" required="">
                                                                  <option value="<?= $ts->spare_id?>"><?= $ts->spare_name ?></option>
                                                                  <option value="">Select Spare</option>
                                                                  <?php foreach ($spares as $spare): ?>
                                                                    <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?></option>
                                                                  <?php endforeach ?>
                                                                </select>
                                                              </div>
                                                              <div class="col-md-6">
                                                                Item Price
                                                                <?php echo form_input(['name' => 'price' ,  'required' => '','type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Item Price" , 'value' => set_value('price', $ts->ts_price)  ]) ?>
                                                              </div>
                                                            </div>
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Quantity
                                                                <?php echo form_input(['name' => 'quantity' , 'required' => '', 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Quantity" , 'value' => set_value('quantity', $ts->ts_quan)  ]) ?>
                                                              </div>
                                                              <div class="col-md-6">
                                                                
                                                              </div>
                                                              <div class="col-4 pt-3">
                                                                <button type="submit" class="btn btn-success mr-2">Submit</button>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         </form>
                                                         <div class="modal-footer">
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>

                                              
                                              <?php endforeach ?>
                                               
                                             </tbody>
                                             <tfoot>
                                                 <tr>
                                                     <th colspan="4" style="text-align:right"><label class="col-sm-4 col-form-label">Total:</label></th>
                                                     <th>Rs. <?= $total =  $trans_pro_sum->tp_value +  $trans_spare_sum->ts_value ?></th>
                                                 </tr>
                                             </tfoot> 
                                           </table>                       
                                         </div>
                                     </div>
                                     </div>
                                   </div>  
                                   
                                   

                                   <div class="row border-bottom border-left border-right vertical-align-center ">
                                      <div class="col-6 border-right">
                                        Total 
                                        <?php if ($ta->ta_cash_amount || $ta->ta_gst_amount): ?>
                                          <b><a href="" class="tx-10 pl-3" data-toggle="modal" data-target="#m_modal_4">Edit</a></b>

                                          <div class="modal" id="m_modal_4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_2" style="display: none;" aria-hidden="true">
                                                   <div class="modal-dialog" role="document">
                                                      <div class="modal-content">
                                                         <div class="modal-header">
                                                            <h5 class="modal-title" id="">Edit Amount</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                                            </button>
                                                         </div>
                                                         <?php echo form_open('common/update_transport_amount_new/'.$ta->ta_id) ?> 
                                                         <div class="modal-body">
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Bank
                                                                <?php echo form_input(['name' => 'bank' , 'required' => '', 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Bank" , 'value' => set_value('bank', $ta->ta_gst_amount)  ]) ?>
                                                              </div>
                                                              <div class="col-md-6">
                                                                Cash
                                                                <?php echo form_input(['name' => 'cash' , 'required' => '', 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Cash" , 'value' => set_value('cash', $ta->ta_cash_amount)  ]) ?>
                                                              </div>
                                                              <div class="col-4 pt-3">
                                                                <button type="submit" class="btn btn-success mr-2">Submit</button>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         </form>
                                                         <div class="modal-footer">
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                        <?php else: ?>
                                        
                                        <?php endif ?>

                                      </div>
                                      <div class="col-6">
                                        <b>Rs. <?= $total ?></b>
                                      </div>
                                      <!-- <div class="col-6 border-right">
                                        Bank
                                      </div>
                                      <div class="col-6">
                                        <b>Rs. <?= $ta->ta_gst_amount?></b>
                                      </div> -->
                                      <!-- <div class="col-6 border-right">
                                        GST(18%) 
                                      </div>
                                      <div class="col-6">
                                        <b>Rs. <?= $gst = 18/100 * (int)$ta->ta_gst_amount?></b>
                                      </div> -->
                                      <div class="col-6 border-right">
                                        Bank
                                      </div>
                                      <div class="col-6">
                                        <?php if ($ta->ta_gst_amount): ?>
                                          <b>Rs. <?= $gst + $ta->ta_gst_amount?></b>
                                        <?php else: ?>
                                          <b>NA</b>
                                        <?php endif ?>
                                        
                                      </div>
                                      <div class="col-6 border-right">
                                        Cash
                                      </div>
                                      <div class="col-6">
                                        <?php if ($ta->ta_cash_amount): ?>
                                          <b>Rs. <?= $ta->ta_cash_amount ?></b>
                                        <?php else: ?>
                                          <b>NA</b>
                                        <?php endif ?>
                                      </div>
                                   </div>
                                   <!-- <div class="row pt-4">
                                     <div class="col-md-12">
                                       <div class="row border ">
                                         <div class="col-md-6 bord">
                                           Company PAN - <b> </b><br>
                                           Declaration<br>
                                           We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.<br>
                                           Payment Terms<br>
                                           If not satisfied by the supplied material all disputes should be solved within 15 days.
                                         </div>
                                         <div class="col-6">
                                           Company Bank Details<br>
                                           Bank Name : <b>HDFC Bank</b><br>
                                           Account Number : <b>50200059032741 </b><br>
                                           Branch and IFSC Code : <b>HDFC0000081</b><br>
                                           Branch Address : <b>HIMAYAT NAGAR</b>
                                         </div>
                                       </div>
                                     </div>
                                   </div> -->

                                    <p>If all the records are correct and upto the mark then click on final submit. <b>Once the final click button is click no edits will be allowed</b></p>
                                     </form>   
                                   
                                   </div>               
                               </div>
                               <div class="modal" id="m_modal_1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_1" style="display: none;" aria-hidden="true">
                                           <div class="modal-dialog" role="document">
                                              <div class="modal-content">
                                                 <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel_1">Edit Transporter</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                                    </button>
                                                 </div>
                                                 <?php echo form_open('common/add_transport_transporter/'.$transport->trans_id) ?> 
                                                 <div class="modal-body">
                                                    <div class="row">
                                                      <div class="col-md-6">
                                                        <?php form_hidden(['name' => 't_actual_dispatch_date' , 'value' => $transport->t_actual_dispatch_date ])  ?>
                                                        Transporter<br>
                                                        <select class="form-control" name="transporter" required="">
                                                          <?php if ($transport->t_transporter): ?>
                                                            <option value="<?= $transport->t_transporter?>"><?= $transport->trpo_name ?></option>
                                                          <?php endif ?>
                                                          <option value="">Select Transporter</option>
                                                          <?php foreach ($transporter as $data): ?>
                                                            <option value="<?= $data->trpo_id ?>"><?= $data->trpo_name ?></option>
                                                          <?php endforeach ?>
                                                        </select>
                                                      </div>
                                                      <div class="col-md-6">
                                                        Transport Charges
                                                        <?php echo form_input(['name' => 't_trans_charge' ,  'required' => '','type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Transport Charges" , 'value' => set_value('t_trans_charge', $transport->t_trans_charge)  ]) ?>
                                                      </div>
                                                    </div>
                                                    <div class="row">
                                                      <div class="col-md-6">
                                                        Delivery Agent<br>
                                                        <select class="form-control" name="del_agent" required="">
                                                          <?php if ($transport->t_delivery_agent): ?>
                                                            <option value="<?= $transport->tda_id ?>"><?= $transport->tda_name ?></option>
                                                          <?php endif ?>
                                                          <option value="">Select Delivery Agent</option>
                                                          <?php foreach ($del_agent as $data): ?>
                                                            <option value="<?= $data->tda_id ?>"><?= $data->tda_name ?></option>
                                                          <?php endforeach ?>
                                                        </select>
                                                      </div>
                                                      <div class="col-md-6">
                                                        Delivery Charges
                                                        <?php echo form_input(['name' => 't_delivery_charge' , 'required' => '', 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Delivery Charges" , 'value' => set_value('t_delivery_charge', $transport->t_delivery_charge)  ]) ?>
                                                      </div>
                                                      <div class="col-4 pt-3">
                                                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                                                       </div>
                                                    </div>
                                                 </div>
                                                 </form> 
                                                 <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                 </div>
                                              </div>
                                           </div>
                                </div>
                        </div>
                     </div>
                     <!--/ Basic Table End -->
                               
                  </div>
               </div>
               <!--/ Main Wrapper End -->
            </div>


                                                <div class="modal" id="m_modal_pro_add1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_2" style="display: none;" aria-hidden="true">
                                                   <div class="modal-dialog" role="document">
                                                      <div class="modal-content">
                                                         <div class="modal-header">
                                                            <h5 class="modal-title" id="">Add Item</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                                            </button>
                                                         </div>
                                                         <?php echo form_open('common/add_transport_product/'.$transport->trans_id) ?> 
                                                         <div class="modal-body">
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Item <br>
                                                                <select class="form-control" name="tp_pro" required="">
                                                                  <option value="">Select Product</option>
                                                                  <?php foreach ($product as $pro1): ?>
                                                                    <option value="<?= $pro1->pro_id ?>"><?= $pro1->pro_name ?></option>
                                                                  <?php endforeach ?>
                                                                </select>
                                                              </div>
                                                              <div class="col-md-6">
                                                                Item Price
                                                                <?php echo form_input(['name' => 'price' ,  'required' => '','type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Item Price" , 'value' => set_value('price')  ]) ?>
                                                              </div>
                                                            </div>
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Quantity
                                                                <?php echo form_input(['name' => 'quantity' , 'required' => '', 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Quantity" , 'value' => set_value('quantity')  ]) ?>
                                                              </div>
                                                              <div class="col-md-6">
                                                                
                                                              </div>
                                                              <div class="col-4 pt-3">
                                                                <button type="submit" class="btn btn-success mr-2">Submit</button>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         </form>
                                                         <div class="modal-footer">
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="modal" id="m_modal_sp_add1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_2" style="display: none;" aria-hidden="true">
                                                   <div class="modal-dialog" role="document">
                                                      <div class="modal-content">
                                                         <div class="modal-header">
                                                            <h5 class="modal-title" id="">Add Item</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                                            </button>
                                                         </div>
                                                         <?php echo form_open('common/add_transport_spare/'.$transport->trans_id) ?> 
                                                         <div class="modal-body">
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Item Date<br>
                                                                <select class="form-control" name="ts_spare" required="">
                                                                  <option value="">Select Spare</option>
                                                                  <?php foreach ($spares as $spare): ?>
                                                                    <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?></option>
                                                                  <?php endforeach ?>
                                                                </select>
                                                              </div>
                                                              <div class="col-md-6">
                                                                Item Price
                                                                <?php echo form_input(['name' => 'price' ,  'required' => '','type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Item Price" , 'value' => set_value('price')  ]) ?>
                                                              </div>
                                                            </div>
                                                            <div class="row">
                                                              <div class="col-md-6">
                                                                Quantity
                                                                <?php echo form_input(['name' => 'quantity' , 'required' => '', 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Quantity" , 'value' => set_value('quantity')  ]) ?>
                                                              </div>
                                                              <div class="col-md-6">
                                                                
                                                              </div>
                                                              <div class="col-4 pt-3">
                                                                <button type="submit" class="btn btn-success mr-2">Submit</button>
                                                               </div>
                                                            </div>
                                                         </div>
                                                         </form>
                                                         <div class="modal-footer">
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>



            <!--/ Page Inner End -->
            <!--================================-->
            <!-- Page Footer Start -->	
            <!--================================-->
            <footer class="page-footer">
               <div class="pd-t-4 pd-b-0 pd-x-20">
                  <div class="tx-10 tx-uppercase">
                     <p class="pd-y-10 mb-0">Copyright&copy; 2023 | All rights reserved.</p>
                  </div>
               </div>
            </footer>
            <!--/ Page Footer End -->		
         </div>
         <!--/ Page Content End -->
      </div>
      <!--/ Page Container End -->
      <!--================================-->
      <!-- Scroll To Top Start-->
      <!--================================-->	
      <a href="" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
      <!--/ Scroll To Top End -->
      <!--================================-->
      <!--================================-->
      <!-- Setting Sidebar Start -->
      <!--================================-->	  
      
      <!--/ Demo Sidebar End  -->
      <!-- Footer Script -->
      <!--================================-->
      <script src="<?= base_url('')?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url('')?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url('')?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/pace/pace.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/countup/counterup.min.js"></script>      
      <script src="<?= base_url('')?>assets/plugins/waypoints/waypoints.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/irregular-data-series.js"></script>
      <script src="<?= base_url('')?>assets/plugins/google-chart/google-chart.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.pie.js"></script>
      <script src="<?= base_url('')?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
      <script src="<?= base_url('')?>assets/js/dashboard/analytics-dashboard-init.js"></script>
      <script src="<?= base_url('')?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url('')?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url('')?>assets/js/app.js"></script>
      <script src="<?= base_url('')?>assets/js/custom.js"></script>
      
      <script>  
      $(document).ready(function(){  
            var i=1;  
            $('#add').click(function(){  
                 i++;  
               $('#dynamic_field').append('<tr id="row'+i+'"> <td><select class="form-control" name="product[]" > <option value="">Select Product</option><?php foreach ($product as $pro): ?> <option value="<?= $pro->pro_id ?>"><?= $pro->pro_name ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="text" name="price_pro[]" class="form-control" placeholder="Price" style="width:100px"></td> <td><input type="text" name="quantity_pro[]" class="form-control" placeholder="Total" style="width:60px"></td><td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
            });  
            $(document).on('click', '.btn_remove', function(){  
                 var button_id = $(this).attr("id");   
                 $('#row'+button_id+'').remove();  
            });  
            $('#submit').click(function(){            
                 $.ajax({  
                      url:"name.php",  
                      method:"POST",  
                      data:$('#add_name').serialize(),  
                      success:function(data)  
                      {  
                           alert(data);  
                           $('#add_name')[0].reset();  
                      }  
                 });  
            });  
      });  
      </script>

      <script>  
      $(document).ready(function(){  
            var i=1;  
             $('#add1').click(function(){  
                 i++;  
               $('#dynamic_field1').append('<tr id="row1'+i+'"> <td><select class="form-control" name="spare[]" > <option value="">Select Spare</option><?php foreach ($spares as $spare): ?> <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?></option><?php endforeach ?> </select>                                                   </td> <td><input type="text" name="price_spare[]" class="form-control" placeholder="Total" style="width:100px"></td> <td><input type="text" name="quantity_spare[]" class="form-control" placeholder="Total" style="width:60px"></td> <td><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></td></tr>'); 
            });   
            $(document).on('click', '.btn_remove', function(){  
                 var button_id = $(this).attr("id");   
                 $('#row1'+button_id+'').remove();  
            });  
            $('#submit').click(function(){            
                 $.ajax({  
                      url:"name.php",  
                      method:"POST",  
                      data:$('#add_name').serialize(),  
                      success:function(data)  
                      {  
                           alert(data);  
                           $('#add_name')[0].reset();  
                      }  
                 });  
            });  
      });  
      </script>

   </body>
</html>



      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Sales Dashboard</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Sales Dashboard</span>
                     </div>
                  </div>
          
          <div class="row pt-3">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                CRE Data
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  <?php echo form_open_multipart('admin/sale_report_dept_data') ?> 
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="exampleInputName1">Select CRE</label>
                        <select class="form-control" name="telecaller" required="">
                          
                          <option value="">Select Telecaller</option>
                          <option value="all">All</option>
                          <?php foreach ($cre as $cre1): ?>
                            <option value="<?= $cre1->emp_id ?>"><?= $cre1->emp_name ?></option>
                          <?php endforeach ?>
                        </select>  
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                       <label for="exampleInputName1">Start Date</label>
                        <?php echo form_input(['name' => 'sdate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "" , 'value' => set_value('sdate')  ]) ?>  
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                       <label for="exampleInputName1">End Date</label>
                        <?php echo form_input(['name' => 'edate' , 'type' => 'date' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "" , 'value' => set_value('edate')  ]) ?> 
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                       <label for="exampleInputName1">Spare / Product</label>
                       <select class="form-control" name="status" required="">
                          <option value="">Please Select</option>
                          <option value="1" >Spare</option>
                          <option value="2">Product</option>
                        </select> 
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                       <button type="submit" class="btn btn-success mr-2">Submit</button>
                      </div>
                    </div>
                  </div>
                  </form>
                  
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>S. No.</th>
                          <th>Spare / Product</th>
                          <th>Quantity</th>
                          <th>Amount</th>                                     
                        </tr>
                      </thead>
                      <tbody>
                        <?php if ($telecaller): ?>
                        <?php if ($status == '1'): ?>
                            <?php $spares = $this->adminmodel->view_spares_all(); ?>
                            <?php $sn = 1;  ?>
                            <?php foreach ($spares as $spare): ?>
                              <tr>
                                <td><?= $sn ?> </td>
                                <td><?= $spare->spare_name ?></td>
                                <td>
                                  <?php if ($telecaller == 'all'): ?>
                                    <?php $total_spare = $this->db->select_sum('ts_quan')
                                                      ->from('transport_spare')
                                                      ->join('transport', 'transport.trans_id = transport_spare.ts_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('ts_spare_id', $spare->spare_id)
                                                      ->where('t_date >=', $sdate)
                                                      ->where('t_date <=', $edate)
                                                      ->where('t_dc_print', '1')
                                                      ->where('t_cancel', '0')
                                                      ->get();
                                    $ts = $total_spare->row();  ?> 
                                    <?= (int)$ts->ts_quan ?>
                                  <?php else: ?>
                                    <?php $total_spare = $this->db->select_sum('ts_quan')
                                                      ->from('transport_spare')
                                                      ->join('transport', 'transport.trans_id = transport_spare.ts_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('ts_spare_id', $spare->spare_id)
                                                      ->where('t_date >=', $sdate)
                                                      ->where('t_date <=', $edate)
                                                      ->where('t_source', $telecaller)
                                                      ->where('t_dc_print', '1')
                                                      ->where('t_cancel', '0')
                                                      ->get();
                                    $ts = $total_spare->row();  ?> 
                                    <?= (int)$ts->ts_quan ?>
                                  <?php endif ?>
                                   
                                </td>
                                <td>
                                  <?php if ($telecaller == 'all'): ?>
                                    <?php $total_spare_value = $this->db->select_sum('ts_value')
                                                      ->from('transport_spare')
                                                      ->join('transport', 'transport.trans_id = transport_spare.ts_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('ts_spare_id', $spare->spare_id)
                                                      ->where('t_date >=', $sdate)
                                                      ->where('t_date <=', $edate)
                                                      ->where('t_dc_print', '1')
                                                      ->where('t_cancel', '0')
                                                      ->get();
                                    $tsv = $total_spare_value->row();  ?> 
                                    <?= (int)$tsv->ts_value ?>
                                  <?php else: ?>
                                    <?php $total_spare_value = $this->db->select_sum('ts_value')
                                                      ->from('transport_spare')
                                                      ->join('transport', 'transport.trans_id = transport_spare.ts_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('ts_spare_id', $spare->spare_id)
                                                      ->where('t_date >=', $sdate)
                                                      ->where('t_date <=', $edate)
                                                      ->where('t_source', $telecaller)
                                                      ->where('t_dc_print', '1')
                                                      ->where('t_cancel', '0')
                                                      ->get();
                                    $tsv = $total_spare_value->row();  ?> 
                                    <?= (int)$tsv->ts_value ?>
                                  <?php endif ?>
                                  
                                </td> 
                              </tr>  
                              <?php $sn++;  ?>
                            <?php endforeach ?>
                           
                        <?php else: ?>
                            <?php $product = $this->adminmodel->view_all_products(); ?>
                            <?php $snp = 1;  ?>
                            <?php foreach ($product as $product): ?>
                              <tr>
                                <td><?= $snp ?> </td>
                                <td><?= $product->pro_name ?></td>
                                <td>
                                  <?php if ($telecaller == 'all'): ?>
                                    <?php $total_product = $this->db->select_sum('tp_quan')
                                                      ->from('transport_product')
                                                      ->join('transport', 'transport.trans_id = transport_product.tp_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('tp_pro_id', $product->pro_id)
                                                      ->where('t_date >=', $sdate)
                                                      ->where('t_date <=', $edate)
                                                      ->where('t_dc_print', '1')
                                                      ->where('t_cancel', '0')
                                                      ->get();
                                    $tp = $total_product->row();  ?> 
                                    <?= (int)$tp->tp_quan ?>
                                  <?php else: ?>
                                    <?php $total_product = $this->db->select_sum('tp_quan')
                                                      ->from('transport_product')
                                                      ->join('transport', 'transport.trans_id = transport_product.tp_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('tp_pro_id', $product->pro_id)
                                                      ->where('t_date >=', $sdate)
                                                      ->where('t_date <=', $edate)
                                                      ->where('t_source', $telecaller)
                                                      ->where('t_dc_print', '1')
                                                      ->where('t_cancel', '0')
                                                      ->get();
                                    $tp = $total_product->row();  ?> 
                                    <?= (int)$tp->tp_quan ?>
                                  <?php endif ?>
                                  
                                </td>
                                <td>
                                  <?php if ($telecaller == 'all'): ?>
                                    <?php $total_product_value = $this->db->select_sum('tp_value')
                                                      ->from('transport_product')
                                                      ->join('transport', 'transport.trans_id = transport_product.tp_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('tp_pro_id', $product->pro_id)
                                                      ->where('t_date >=', $sdate)
                                                      ->where('t_date <=', $edate)
                                                      ->where('t_dc_print', '1')
                                                      ->where('t_cancel', '0')
                                                      ->get();
                                    $tpv = $total_product_value->row();  ?> 
                                    <?= (int)$tpv->tp_value ?>
                                  <?php else: ?>
                                    <?php $total_product_value = $this->db->select_sum('tp_value')
                                                      ->from('transport_product')
                                                      ->join('transport', 'transport.trans_id = transport_product.tp_trans_id', 'left')
                                                      ->order_by('trans_id', 'DESC')
                                                      ->where('tp_pro_id', $product->pro_id)
                                                      ->where('t_date >=', $sdate)
                                                      ->where('t_date <=', $edate)
                                                      ->where('t_source', $telecaller)
                                                      ->get();
                                    $tpv = $total_product_value->row();  ?> 
                                    <?= (int)$tpv->tp_value ?>
                                  <?php endif ?>
                                  
                                </td> 
                              </tr>  
                              <?php $snp++;  ?>
                            <?php endforeach ?>
                        <?php endif ?>

                        <?php else: ?>
                          
                      <?php endif ?>
                      </tbody>
                    </table>
                  </div>
                </div>


                


                
              </div>
            </div>
            
          </div>

          
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
         <footer class="page-footer">
               <div class="pd-t-4 pd-b-0 pd-x-20">
                  <div class="tx-10 tx-uppercase">
                     <p class="pd-y-10 mb-0">Copyright&copy; 2021 | All rights reserved.</p>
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
      <!-- Setting Sidebar Start -->
      <!--================================-->   
      
      <!--/ Setting Sidebar End  -->      
      <!--================================-->
      <!-- Demo Sidebar Start -->
      <!--================================-->   
      
      <!--/ Demo Sidebar End  -->
      <!--================================-->
      <!-- Footer Script -->
      <!--================================-->
      <script src="<?= base_url();?>assets/plugins/jquery/jquery.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/jquery-ui/jquery-ui.js"></script>
      <script src="<?= base_url();?>assets/plugins/popper/popper.js"></script>
      <script src="<?= base_url();?>assets/plugins/feather-icon/feather.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/bootstrap/js/bootstrap.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/chartjs/chartjs.js"></script> 
      <script src="<?= base_url();?>assets/plugins/countup/counterup.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/waypoints/waypoints.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/apex-chart/apexcharts.min.js"></script>   
      <script src="<?= base_url();?>assets/plugins/apex-chart/apex-sample.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>    
      <script src="<?= base_url();?>assets/js/dashboard/helpdesk-dashboard-init.js"></script>      
      <script src="<?= base_url();?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url();?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url();?>assets/js/app.js"></script>
      <script src="<?= base_url();?>assets/js/custom.js"></script>

      <script src="<?= base_url();?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url();?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
      <!-- End custom js for this page-->
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {
    $('#myTable').DataTable( {
      "lengthMenu": [[ 50, 100, -1], [50, 100, "All"]],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]

    } );
} );
  </script>
</body>

</html>
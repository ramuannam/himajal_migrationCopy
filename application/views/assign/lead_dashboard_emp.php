
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Leads Dashboard</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Leads</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Leads Emp
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
                  <?php echo form_open_multipart('assign/lead_dashboard_emp') ?> 
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label for="exampleInputName1">Select EMP</label>
                        <select class="form-control" name="cre" required="">
                          <option value="">Select CRE</option>
                          <?php foreach ($cre as $cred): ?>
                            <option value="<?= $cred->emp_id ?>"><?= $cred->emp_name ?></option>
                          <?php endforeach ?>
                          <option value="all">All</option>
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
                       <button type="submit" class="btn btn-success mr-2">Submit</button>
                      </div>
                    </div>
                  </div>
                  </form>
                  
                  <div class="table-responsive">
                    <table id="myTable" class="table table-striped">
                      <thead>
                        <tr>
                          
                          <th>
                            Source - 
                            <?php if ($emp != null): ?>
                              <?php if ($emp != 'all'): ?>
                                <b><?= $emp_details->emp_name ?></b>
                              <?php endif ?>
                            <?php endif ?>
                          </th>
                          <th>Grand Total</th>
                          <th>Not Accepeted</th>
                          <th>Demo Visited</th>
                          <th>Demo Pending</th>
                          <th>Closed</th>
                          <th>Sale done</th>
                          <th>FOLLOW UP 1</th>
                          <th>FOLLOW UP 2</th>  
                          <th>FOLLOW UP 3</th> 
                          <th>FOLLOW UP 4</th> 
                          <th>FOLLOW UP 5</th> 
                          <th>FOLLOW UP 6</th>  
                          <th>MORE THEN 6</th>    
                          <th>No FOLLOW UP</th>               
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (isset($dashboard_rows)): ?>
                        <?php foreach ($dashboard_rows as $row): ?>
                        <tr>
                          <td><?= html_escape($row->lead_source) ?></td>
                          <td><?= (int) $row->grand_total ?></td>
                          <td><?= (int) $row->not_accepted ?></td>
                          <td><?= (int) $row->demo_visited ?></td>
                          <td><?= (int) $row->demo_pending ?></td>
                          <td><?= (int) $row->closed ?></td>
                          <td><?= (int) $row->sale_done ?></td>
                          <td><?= (int) $row->follow_up_1 ?></td>
                          <td><?= (int) $row->follow_up_2 ?></td>
                          <td><?= (int) $row->follow_up_3 ?></td>
                          <td><?= (int) $row->follow_up_4 ?></td>
                          <td><?= (int) $row->follow_up_5 ?></td>
                          <td><?= (int) $row->follow_up_6 ?></td>
                          <td><?= (int) $row->follow_up_more_than_6 ?></td>
                          <td><?= (int) $row->no_follow_up ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php elseif ($emp && $emp != 'all'): ?>
                        <?php foreach ($adtype as $data ) { ?>
                        <?php $total_leads = $this->adminmodel->total_leads_by_source_and_emp($emp, $data->lead_source, $sdate, $edate); ?>
                        <?php if ($total_leads > 0): ?>

                        <tr>
                          <?php $total = $this->adminmodel->total_leads_by_source_and_emp_result($emp, $data->lead_source, $sdate, $edate); ?>
                          <td>
                            <?php if ($data->lead_source): ?>
                              <?= $data->lead_source ?>
                            <?php else: ?>
                              - EMP Leads  
                            <?php endif ?>
                            
                          </td>
                          
                          <td>
                            <?= $total_leads = $this->adminmodel->total_leads_by_source_and_emp($emp, $data->lead_source, $sdate, $edate); ?>
                          </td>
                          <td>
                            <?= $total_no_acc = $this->adminmodel->total_leads_by_source_and_emp_not_acc($emp, $data->lead_source, $sdate, $edate); ?>
                          </td>
                          


                          <td>
                            <?= $demo_done = $this->adminmodel->demo_done_leads_by_source_and_emp($emp, $data->lead_source, $sdate, $edate); ?>
                          </td>
                          <td>
                            <?= $demo_done = $this->adminmodel->demo_pending_leads_by_source_and_emp($emp, $data->lead_source, $sdate, $edate); ?>
                          </td>  



                          <td>
                            <?= $closed_leads = $this->adminmodel->closed_leads_by_source_and_emp($emp, $data->lead_source, $sdate, $edate); ?>
                          </td>
                          <td>
                            <?= $sale_leads = $this->adminmodel->saledone_leads_by_source_and_emp($emp, $data->lead_source, $sdate, $edate); ?>
                          </td>
                          <td>
                            <?php  $sum = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_1 = $this->adminmodel->follow_1_leads_by_source_and_emp($tot->lead_id, $emp, $data->lead_source);?> 
                              <?php 
                              if($follow_1 == 1)
                              {
                                $sum ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum ?>
                          </td>
                          <td>
                            <?php  $sum1 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_2 = $this->adminmodel->follow_2_leads_by_source_and_emp($tot->lead_id, $emp, $data->lead_source);?> 
                              <?php 
                              if($follow_2 == 2)
                              {
                                $sum1 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum1 ?>
                          </td>
                          <td>
                            <?php  $sum3 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_3 = $this->adminmodel->follow_3_leads_by_source_and_emp($tot->lead_id, $emp, $data->lead_source);?> 
                              <?php 
                              if($follow_3 == 3)
                              {
                                $sum3 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum3 ?>
                          </td>
                          <td>
                            <?php  $sum4 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_4 = $this->adminmodel->follow_4_leads_by_source_and_emp($tot->lead_id, $emp, $data->lead_source);?> 
                              <?php 
                              if($follow_4 == 4)
                              {
                                $sum4 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum4 ?>
                          </td>
                          <td>
                            <?php  $sum5 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_5 = $this->adminmodel->follow_5_leads_by_source_and_emp($tot->lead_id, $emp, $data->lead_source);?> 
                              <?php 
                              if($follow_5 == 5)
                              {
                                $sum5 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum5 ?>
                          </td>
                          <td>
                            <?php  $sum6 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_6 = $this->adminmodel->follow_6_leads_by_source_and_emp($tot->lead_id, $emp, $data->lead_source);?> 
                              <?php 
                              if($follow_6 == 6)
                              {
                                $sum6 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum6 ?>
                          </td>
                          <td>
                            <?php  $sum7 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_7 = $this->adminmodel->follow_morethen_6_leads_by_source_and_emp($tot->lead_id, $emp, $data->lead_source);?> 
                              <?php 
                              if($follow_7 >= 7)
                              {
                                $sum7 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum7 ?>
                          </td>
                          <td>
                            <?php 
                              $lead_ids = array_column($total, 'lead_id');

                                  $this->db->select('leads.lead_id')
                                      ->from('leads')
                                      ->join('lead_action', 'lead_action.action_lead_id = leads.lead_id', 'left')
                                      ->where('leads.lead_closed', '0')
                                      ->where('leads.lead_sale_done', '0')
                                      ->where('leads.lead_emp_id', $emp)
                                      ->where_in('leads.lead_id', $lead_ids)
                                      ->where('lead_action.action_lead_id', NULL); // CI3 converts null value to "IS NULL"

                                  $result = $this->db->get()->result();
                                  $lead_ids_without_action = array_column($result, 'lead_id');
                                  print_r(count($lead_ids_without_action));
                            ?>
                          </td>
                        </tr>

                        <?php endif ?>
                        
                        <?php } ?>
                      
                        <?php elseif($emp == 'all'): ?>
                        <?php foreach ($adtype as $data ) { ?>
                        <?php $total_leads = $this->adminmodel->total_leads_by_source_and_emp_all( $data->lead_source, $sdate, $edate); ?>
                        <?php if ($total_leads > 0): ?>

                        <tr>
                          <?php $total = $this->adminmodel->total_leads_by_source_and_emp_result_all( $data->lead_source, $sdate, $edate); ?>
                          <td>
                            <?php if ($data->lead_source): ?>
                              <?= $data->lead_source ?>
                            <?php else: ?>
                              - EMP Leads  
                            <?php endif ?>
                            
                          </td>
                          <td>
                            <?= $total_leads = $this->adminmodel->total_leads_by_source_and_emp_all( $data->lead_source, $sdate, $edate); ?>
                          </td>
                          <td>
                            <?= $total_no_acc = $this->adminmodel->total_leads_by_source_and_emp_all_not_acc($data->lead_source, $sdate, $edate); ?>
                          </td>


                          <td>
                            <?= $demo_done = $this->adminmodel->demo_done_leads_by_source_all($data->lead_source, $sdate, $edate); ?>
                          </td>
                          <td>
                            <?= $demo_pending = $this->adminmodel->demo_pending_leads_by_source_all($data->lead_source, $sdate, $edate); ?>
                          </td>


                          <td>
                            <?= $closed_leads = $this->adminmodel->closed_leads_by_source_and_emp_all($data->lead_source, $sdate, $edate); ?>
                          </td>
                          <td>
                            <?= $sale_leads = $this->adminmodel->saledone_leads_by_source_and_emp_all($data->lead_source, $sdate, $edate); ?> 
                          </td>
                          <td>
                            <?php  $sum = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_1 = $this->adminmodel->follow_1_leads_by_source_and_emp_all($tot->lead_id , $data->lead_source);?> 
                              <?php 
                              if($follow_1 == 1)
                              {
                                $sum ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum ?>
                          </td>
                          <td>
                            <?php  $sum1 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_2 = $this->adminmodel->follow_2_leads_by_source_and_emp_all($tot->lead_id, $data->lead_source);?> 
                              <?php 
                              if($follow_2 == 2)
                              {
                                $sum1 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum1 ?>
                          </td>
                          <td>
                            <?php  $sum3 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_3 = $this->adminmodel->follow_3_leads_by_source_and_emp_all($tot->lead_id, $data->lead_source);?> 
                              <?php 
                              if($follow_3 == 3)
                              {
                                $sum3 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum3 ?>
                          </td>
                          <td>
                            <?php  $sum4 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_4 = $this->adminmodel->follow_4_leads_by_source_and_emp_all($tot->lead_id, $data->lead_source);?> 
                              <?php 
                              if($follow_4 == 4)
                              {
                                $sum4 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum4 ?>
                          </td>
                          <td>
                            <?php  $sum5 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_5 = $this->adminmodel->follow_5_leads_by_source_and_emp_all($tot->lead_id , $data->lead_source);?> 
                              <?php 
                              if($follow_5 == 5)
                              {
                                $sum5 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum5 ?>
                          </td>
                          <td>
                            <?php  $sum6 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_6 = $this->adminmodel->follow_6_leads_by_source_and_emp_all($tot->lead_id, $data->lead_source);?> 
                              <?php 
                              if($follow_6 == 6)
                              {
                                $sum6 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum6 ?>
                          </td>
                          <td>
                            <?php  $sum7 = 0; ?>
                            <?php foreach ($total as $tot): ?>
                              <?php $follow_7 = $this->adminmodel->follow_morethen_6_leads_by_source_and_emp_all($tot->lead_id , $data->lead_source);?> 
                              <?php 
                              if($follow_7 >= 7)
                              {
                                $sum7 ++;
                              } 
                              ?>
                            <?php endforeach ?>
                            <?= $sum7 ?>
                          </td>
                          <td>
                            <?php 
                              $lead_ids = array_column($total, 'lead_id');

                                  $this->db->select('leads.lead_id')
                                      ->from('leads')
                                      ->join('lead_action', 'lead_action.action_lead_id = leads.lead_id', 'left')
                                      ->where('leads.lead_closed', '0')
                                      ->where('leads.lead_sale_done', '0')
                                      ->where_in('leads.lead_id', $lead_ids)
                                      ->where('lead_action.action_lead_id', NULL); // CI3 converts null value to "IS NULL"

                                  $result = $this->db->get()->result();
                                  $lead_ids_without_action = array_column($result, 'lead_id');
                                  print_r(count($lead_ids_without_action));
                            ?>
                          </td>
                        </tr>
                        
                        <?php endif ?>
                        <?php } ?>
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
      <script src="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/responsive/dataTables.responsive.js"></script>
      <script src="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.js"></script>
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
        order: [[1, 'desc'], [0, 'desc']],
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]

    } );
} );
  </script>
</body>

</html>

          
            <div class="page-inner">
               <!--================================-->
               <!-- Main Wrapper Start -->
               <!--================================-->
               <div id="main-wrapper">
                  <!--================================-->
                  <!--  Breadcrumb Start-->
                  <!--================================-->                  
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Chartjs Charts</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="index.html"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <a class="breadcrumb-item" href="#">Charts</a>
                        <span class="breadcrumb-item active">Chartjs Charts</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->
                  
                  
                  
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Line Chart 1 Start -->
                     <!--================================-->
                     <div class="col-xl-12 col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Monthy Sales Details
                              </h4>
                              <div class="card-header-btn">
                                 <a href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse4" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse4">
                              <div class="clearfix">
                                 <div id="comboChart" style="height: 300px"></div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--/ Line Chart 1 End -->
                     <!--================================-->
                     <!-- Line Chart 2 Start -->
                     <!--================================-->
                     <div class="col-xl-8 col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Sale Done Till Today Year and Month Wise
                              </h4>
                              <div class="card-header-btn">
                                 <a href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse1">
                              <div class="clearfix">
                                 <div id="barChart" style="height: 500px"></div>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="col-xl-4 col-md-12 col-lg-12">
                           <div class="col-sm-12">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Compalaint Resolution This Year</span>                 
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark">₹<span class="counter"><?= (int)$complaint_amount->cus_gri_amount_updated ?></span></h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-left tx-11 tx-gray-500">Revenue Againt Complaint Till Date</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-up mr-1 tx-success"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-primary wd-100p" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-sm-12">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Compalaint Resolution This Month</span>                
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark">₹<span class="counter"><?= (int)$complaint_amount_month->cus_gri_amount_updated ?></span> </h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-left tx-11 tx-gray-500">Revenue Againt Complaint Till Date</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-up mr-1 tx-success"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-warning wd-100p" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-sm-12">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Total Complaints</span>                 
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter">0</span> </h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-left tx-11 tx-gray-500">Total Complaints Resolved This Year</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-down mr-1 tx-danger"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-danger wd-100p" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-sm-12">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Total Complaints</span>                 
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter">0</span> </h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-left tx-11 tx-gray-500">Total Complaints Resolved This Month</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-down mr-1 tx-danger"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-danger wd-100p" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                     </div>


                     <!--/ Line Chart 2 End -->
                  </div>
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Area Chart 1 Start -->
                     <!--================================-->
                     <div class="col-xl-7 col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Total Sale Done Through Leads State Wise
                              </h4>
                              <div class="card-header-btn">
                                 <a href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse7" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse7">
                              <div class="clearfix">
                                 <div id="regionGeoCharts" style="height: auto"></div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--/ Area Chart 1 End -->
                     <!--================================-->
                     <!--================================-->
                     <!-- Pie Chart Start -->
                     <!--================================-->
                     <div class="col-xl-5 col-md-12 col-lg-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Sales By Channel
                              </h4>
                              <div class="card-header-btn">
                                 <a href="#" data-toggle="collapse" class="btn card-collapse" data-target="#collapse8" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="collapse8">
                              <div class="clearfix">
                                 <div id="pieChart" style="height: 400px"></div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--/  Pie End -->
                  </div>
                  <div class="row row-xs clearfix">
                     
                     <!--================================-->
                     <!-- Doughnut Chart Start -->
                     <!--================================-->
                     <!--/ Doughnut Chart End -->
                  </div>
               </div>
               <!--/ Main Wrapper End -->
            </div>
            <!--/ Page Inner End -->
            <!--================================-->
            <!-- Page Footer Start --> 
            <!--================================-->
            <footer class="page-footer">
               <div class="pd-t-4 pd-b-0 pd-x-20">
                  <div class="tx-10 tx-uppercase">
                     <p class="pd-y-10 mb-0">Copyright&copy; 2036 | All rights reserved.</p>
                  </div>
               </div>
            </footer>
            <!--/ Page Footer End -->  
         </div>
         <!--/ Page Content End -->       
      </div>
      <!--/ Page Container End-->
      <!--================================-->
      <!-- Scroll To Top Start-->
      <!--================================-->   
      <a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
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
      <script src="<?= base_url('')?>assets/plugins/chartjs/chartjs.js"></script>
      <!-- <script src="<?= base_url('')?>assets/plugins/chartjs/chart-sample.js"></script> -->
      <script src="<?= base_url('')?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>
      <script src="<?= base_url('')?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url('')?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url('')?>assets/js/app.js"></script>
      <script src="<?= base_url('')?>assets/js/custom.js"></script>   

      <script src="<?= base_url('')?>assets/plugins/countup/counterup.min.js"></script>      
      <script src="<?= base_url('')?>assets/plugins/waypoints/waypoints.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/apex-chart/irregular-data-series.js"></script>
      <script src="<?= base_url('')?>assets/plugins/google-chart/google-chart.min.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.js"></script>
      <script src="<?= base_url('')?>assets/plugins/flot/jquery.flot.pie.js"></script>

      <script src="<?= base_url('')?>assets/plugins/google-chart/google-chart.min.js"></script>
      <script src="https://www.gstatic.com/charts/loader.js"></script>

      
      <!-- End custom js for this page-->
      <?php 
         $total_exp_sale = $this->adminmodel->target_sum_sales();
         $jan = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-01-01'), date('Y-01-31') );
         $feb = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-02-01'), date('Y-02-31') );
         $mar = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-03-01'), date('Y-03-31') );
         $apr = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-04-01'), date('Y-04-31') );
         $may = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-05-01'), date('Y-05-31') );
         $jun = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-06-01'), date('Y-06-31') );
         $jul = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-07-01'), date('Y-07-31') );
         $aug = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-08-01'), date('Y-08-31') );
         $sep = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-09-01'), date('Y-09-31') );
         $oct = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-10-01'), date('Y-10-31') );
         $nov = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-11-01'), date('Y-11-31') );
         $dec = $this->adminmodel->view_sales_target_acheived_in_month_gst( date('Y-12-01'), date('Y-12-31') );

         $sales_target = $this->adminmodel->sum_all_cre_active_above_zero_target();

         $first_day_this_year = date('Y-01-01'); // hard-coded '01' for first day
         $now = date('Y-m-d');

         $firstDate = date('Y-m-01');
         $lastDate  = date('Y-m-t');

      ?> 
      <script type="text/javascript">
         var randomScalingFactor = function () {
            return Math.round(Math.random() * 100);
         };

         // pastel color generator

         var datapie = {
            labels: [
               <?php foreach ($adtype as $ls1) { ?>
                  <?php if ($ls1->lead_source): ?>
                     '<?= $ls1->lead_source ?>',
                  <?php else: ?>
                     'Emp Leads',
                  <?php endif ?>
                     
               <?php }?>
            ],
            datasets: [{
               data: [
                  <?php foreach ($adtype as $ls) { ?>
                     <?php  $ls_count = $this->adminmodel->total_leads_by_source_and_emp_all( $ls->lead_source, $first_day_this_year, $now);  ?>
                     <?= $ls_count ?>,
                  <?php }?>
               ],
               backgroundColor: [
                  <?php foreach($adtype as $color){ ?>
                     '#'+Math.floor(Math.random()*16777215).toString(16),
                  <?php } ?>
               ],
            }]
         };

         var optionpie = {
            responsive: true,
            legend: {
               display: true,
            },
            animation: {
               animateScale: true,
               animateRotate: true
            }
           
         };
         // For a doughnut chart 
         var ctx6 = document.getElementById('chartDonut');
         var myPieChart6 = new Chart(ctx6, {
            type: 'doughnut',
            data: datapie,
            options: optionpie
         });
      </script>

      <?php  $states = $this->adminmodel->all_states() ?>

      <script type="text/javascript">
         $(function () {
               'use strict';

               // Combo Chart
               google.charts.load('current', {
                  'packages': ['corechart']
               });
               google.charts.setOnLoadCallback(drawVisualization);

               function drawVisualization() {
                  // Some raw data (not necessarily accurate)
                  var data = google.visualization.arrayToDataTable([
                     ['Month', 'Sale Done In Month', 'Sales Target Given'],
                     ['January', <?= $jan ?>, <?= $sales_target->tar_ruppees ?>],
                     ['Feb', <?= $feb ?>, <?= $sales_target->tar_ruppees ?>],
                     ['March', <?= $mar ?>, <?= $sales_target->tar_ruppees ?>],
                     ['April', <?= $apr ?>,  <?= $sales_target->tar_ruppees ?>],
                     ['May', <?= $may ?>,  <?= $sales_target->tar_ruppees ?>],
                     ['June', <?= $jun ?>, <?= $sales_target->tar_ruppees ?>],
                     ['July', <?= $jul?>, <?= $sales_target->tar_ruppees ?>],
                     ['August', <?= $aug ?>, <?= $sales_target->tar_ruppees ?>],
                     ['Sept', <?= $sep ?>, <?= $sales_target->tar_ruppees ?>],
                     ['October', <?= $oct ?>, <?= $sales_target->tar_ruppees ?>],
                     ['Nov', <?= $nov?>, <?= $sales_target->tar_ruppees ?>],
                     ['Dec', <?= $dec ?>, <?= $sales_target->tar_ruppees ?>]
                  ]);

                  var options = {
                     title: 'Monthly Sales Acheived Vs Target',
                     vAxis: {
                        title: 'Cups'
                     },
                     hAxis: {
                        title: 'Month'
                     },
                     colors: ['#63CF72', '#5D78FF', '#C9D5FA', '#FABA66', '#EE8CE5'],
                     seriesType: 'bars',
                     series: {
                        5: {
                           type: 'line'
                        }
                     }
                  };

                  var chart = new google.visualization.ComboChart(document.getElementById('comboChart'));
                  chart.draw(data, options);
               }








               //Region GeoCharts
               google.charts.load('current', {
                  'packages': ['geochart'],
                  // Note: you will need to get a mapsApiKey for your project.
                  // See: https://developers.google.com/chart/interactive/docs/basic_load_libs#load-settings
                  'mapsApiKey': 'AIzaSyBelqgaKVAERMfzI8A0jF1ZQeo9eF8ATNg'
               });
               google.charts.setOnLoadCallback(drawRegionsMap);

               function drawRegionsMap() {
                  var data = google.visualization.arrayToDataTable([
                      ['State', 'Value'],
                      <?php foreach ($states as $state): ?>
                        <?php  $total_sales_states = $this->adminmodel->total_sale_done_by_state($state->state_id, $first_day_this_year, $now) ?>
                        ['<?= $state->state_name ?>', <?=$total_sales_states?>],
                      <?php endforeach ?>
                      /*['IN-TG', 500], // Telangana
                      ['IN-AP', 300], // Andhra Pradesh
                      ['IN-DL', 200], // Delhi
                      ['IN-MH', 400]  // Maharashtra*/
                  ]);

                  var options = {
                     region: 'IN',
                     resolution: 'provinces',
                     colorAxis: {
                        colors: ['#C9D5FA', '#5D78FF']
                     }
                  };

                  var chart = new google.visualization.GeoChart(document.getElementById('regionGeoCharts'));

                  chart.draw(data, options);
               }










               // Bar Charts Starts

               <?php $cre = $this->adminmodel->view_all_cre_active_above_zero_target(); ?>

               google.charts.load('current', {
                  packages: ['corechart', 'bar']
               });
               google.charts.setOnLoadCallback(drawMultSeries);

               function drawMultSeries() {
                  var data = google.visualization.arrayToDataTable([
                     ['City', 'Year Sale Done', 'Current Month Sale Done'],
                     <?php foreach ($cre as $cre): ?>
                        <?php $year_sale = $this->adminmodel->monthly_target_acheived($cre->emp_id, $first_day_this_year, $lastDate) ?>
                        <?php $month_sale = $this->adminmodel->monthly_target_acheived($cre->emp_id, $firstDate, $lastDate) ?>
                         ['<?= ucwords($cre->emp_name) ?>', <?= $year_sale ?>, <?= $month_sale ?>],
                     <?php endforeach ?>
                     
                  ]);

                  var options = {
                     title: 'Sale Done Till Today Year and Month',
                     chartArea: {
                        width: '60%'
                     },
                     hAxis: {
                        title: 'Sales Done',
                        minValue: 0
                     },
                     vAxis: {
                        title: 'CRE Details'
                     },
                     colors: ['#5D78FF', '#C9D5FA'],


                     histogram: {
                        bucketSize: 0.02,
                        maxNumBuckets: 350,
                        minValue: -1,
                        maxValue: 1
                     }
                  };

                  var chart = new google.visualization.BarChart(document.getElementById('barChart'));
                  chart.draw(data, options);
               }









               // Pie Chart
               (function ($) {
                  google.charts.load('current', {
                     'packages': ['corechart']
                  });
                  google.charts.setOnLoadCallback(drawChart);

                  function drawChart() {

                     var data = google.visualization.arrayToDataTable([
                        ['Leads', 'Leads By Source'],
                        <?php foreach ($adtype as $ls) { ?>
                           <?php  $ls_count = $this->adminmodel->total_leads_by_source_and_emp_all( $ls->lead_source, $first_day_this_year, $now);  ?>
                        ['<?= $ls->lead_source ?>', <?= $ls_count ?>],
                        <?php }?>
                     ]);

                     var options = {
                        title: 'Leads By Different Source',
                        colors: [
                           <?php foreach($adtype as $color){ ?>
                               '#<?= substr(md5(rand()), 0, 6); ?>',
                           <?php } ?>
                           ],
                        chartArea: {
                            left: 20,
                            top: 20,
                            width: '95%',
                            height: '95%'
                        },
                     };

                     var chart = new google.visualization.PieChart(document.getElementById('pieChart'));

                     chart.draw(data, options);
                  }


               })(jQuery);


            });
      </script>

   </body>
</html>


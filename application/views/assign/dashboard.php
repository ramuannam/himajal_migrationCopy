


      <div class="page-inner">
               <!-- Main Wrapper -->
               <div id="main-wrapper">
                  <!--================================-->
                  <!-- Breadcrumb Start -->
                  <!--================================-->
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Assign Dashboard</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <a class="breadcrumb-item" href="<?= base_url('assign/index') ?>">Dashboard</a>
                        <span class="breadcrumb-item active">Assign Analytics</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->    
                  <!--================================-->
                  <!-- Audience Metrics Start -->
                  <!--================================-->

                  <div class="row row-xs clearfix">
                     <div class="col-lg-12 col-xl-8 col-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 CRE Lead Metrics
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#eventsMetrics" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="collapse show" id="eventsMetrics">
                              <div class="card-body pd-t-0 pd-b-20">
                                 <div class="row row-xs clearfix">
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">To Assign Followups</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $to_assing ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span>.</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-md-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10 op-5"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Pending Followups</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $pending ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span>.</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Postponed Followups</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $postponed?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i>+</span>.</div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="d-block clearfix">
                                    <div id="audienceOverviewBar" style="height: 300px"></div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="card mg-b-20">
                           <div class="card card-body">
                              <div class="d-flex">
                                 <span class="wd-80 ht-80 card-icon-primary d-flex align-items-center justify-content-center rounded hidden-xs"><i class="ion-ios-speedometer-outline tx-50"></i></span>
                                 <div class="mg-l-0 mg-md-l-20">
                                    <h6 class="mg-b-5">Leads By Nature</h6>
                                    <p class="tx-12 mg-b-5">All leads by Nature.</p>
                                    <p class="mg-b-0">
                                       <a href="" class="btn btn-sm btn-label-primary mg-t-5"><i class="mdi mdi-file-pdf"></i> Hot Leads</a>
                                       <a href="" class="btn btn-sm btn-label-danger mg-t-5"><i class="mdi mdi-file-pdf"></i> Cold Leads</a>
                                       <a href="" class="btn btn-sm btn-label-success mg-t-5"><i class="mdi mdi-file-pdf"></i> Warm Leads</a>
                                       <a href="" class="btn btn-sm btn-label-warning mg-t-5"><i class="mdi mdi-file-pdf"></i> Closed</a>
                                    </p>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-4 mg-t-10 mg-lg-t-0">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Leads Details
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#eventsInterest" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="eventsInterest">
                              <div class="clearfix">
                                 <div id="sessionsDeviceDonut" style="height: 220px"></div>
                              </div>
                              <div class="row">
                                 <div class="col-sm-12 col-md-6 col-xl-12 mg-t-40">
                                    <div class="d-flex justify-content-between">
                                       <h6 class="tx-uppercase tx-10 mg-b-0 tx-gray-500">Total Leads</h6>
                                       <span class="tx-10 tx-gray-500">Total Leads Count</span>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mg-b-5">
                                       <h5 class="mg-b-0 tx-dark tx-rubik tx-normal"><span class="counter"><?= $total_leads ?></span></h5>
                                       <div class="d-flex align-items-center tx-gray-600"><span class="small text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span></div>
                                    </div>
                                    <div class="progress ht-3 mg-b-0">
                                       <div class="progress-bar bg-teal wd-70p" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                                 <div class="col-sm-12 col-md-6 col-xl-12 mg-t-40">
                                    <div class="d-flex justify-content-between">
                                       <h6 class="tx-uppercase tx-10 mg-b-0 tx-gray-500">Total Open</h6>
                                       <span class="tx-10 tx-gray-500">Total Open Leads</span>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mg-b-5">
                                       <h5 class="mg-b-0 tx-dark tx-rubik tx-normal"><span class="counter"><?= $open ?></span></h5>
                                       <div class="d-flex align-items-center tx-gray-600"><span class="small text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span></div>
                                    </div>
                                    <div class="progress ht-3 mg-b-0">
                                       <div class="progress-bar bg-danger wd-80p" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                                 <div class="col-sm-12 col-md-6 col-xl-12 mg-t-40">
                                    <div class="d-flex justify-content-between">
                                       <h6 class="tx-uppercase tx-10 mg-b-0 tx-gray-500">Closed Leads</h6>
                                       <span class="tx-10 tx-gray-500">Total Closed Leads</span>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mg-b-5">
                                       <h5 class="mg-b-0 tx-dark tx-rubik tx-normal"><span class="counter"><?= $closed_leads ?></span></h5>
                                       <div class="d-flex align-items-center tx-gray-600"><span class="small text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span></div>
                                    </div>
                                    <div class="progress ht-3 mg-b-0">
                                       <div class="progress-bar bg-warning wd-70p" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                                 <div class="col-sm-12 col-md-6 col-xl-12 mg-t-40">
                                    <div class="d-flex justify-content-between">
                                       <h6 class="tx-uppercase tx-10 mg-b-0 tx-gray-500">Sale Done</h6>
                                       <span class="tx-10 tx-gray-500">Total Sale Done</span>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mg-b-5">
                                       <h5 class="mg-b-0 tx-dark tx-rubik tx-normal"><span class="counter"><?= $sale_done ?></span></h5>
                                       <div class="d-flex align-items-center tx-gray-600"><span class="small text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span></div>
                                    </div>
                                    <div class="progress ht-3 mg-b-0">
                                       <div class="progress-bar bg-primary wd-65p" role="progressbar" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!--/ Audience Metrics End -->
                  



                  


                  <div class="row row-xs clearfix">
                     <div class="col-lg-12 col-xl-12 col-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Leads Assignment
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#audienceMetrics" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="collapse show" id="audienceMetrics">
                              <div class="card-body pd-t-0 pd-b-20">
                                 <div class="row row-xs clearfix">
                                    <div class="col-lg-3 col-md-3 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Leads Assigned Pending</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $assign_pending ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Leads Assigned Pending</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Leads Assigned Complete</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $demo_assigned ?>
                                          </span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Leads Assigned Complete</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Demo Pending</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $demo_pending ?>
                                          </span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Demo Pending</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Demo Complete</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $demo_complete ?>
                                          </span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Demo Complete</div>
                                       </div>
                                    </div>

                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                  
                  <!--/ Audience Metrics End -->        
                  <!--================================-->
                  <!-- Behavior/Conversions Start -->
                  <!--================================-->
                  
                  <!--/ Behavior/Conversions End -->
                  
                  
                  <!--/  Visitors By Country End -->
               </div>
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
      <script src="<?= base_url();?>assets/plugins/apex-chart/irregular-data-series.js"></script>
      
      <script src="<?= base_url();?>assets/plugins/flot/jquery.flot.js"></script>
      <script src="<?= base_url();?>assets/plugins/flot/jquery.flot.pie.js"></script>
      <script src="<?= base_url();?>assets/plugins/google-chart/google-chart.min.js"></script>
     
      
      <script src="<?= base_url();?>assets/plugins/apex-chart/apex-sample.min.js"></script>
      <script src="<?= base_url();?>assets/plugins/simpler-sidebar/jquery.simpler-sidebar.min.js"></script>    
      <script src="<?= base_url();?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url();?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url();?>assets/js/app.js"></script>
      <script src="<?= base_url();?>assets/js/custom.js"></script>

      <script type="text/javascript">
         $(function () {
          $(document).ready(function () {
              setTimeout(function () {
                  toastr.options = { positionClass: "toast-top-right", closeButton: true, progressBar: true, showMethod: "slideDown", timeOut: 5000 };
                  toastr.info("Multipurpose Admin Template", "Hi, welcome to Metrical");
              }, 300);
          });
          var b = {
              chart: { height: 350, type: "line", fontFamily: "IBM Plex Sans, sans-serif", foreColor: "#6780B1" },
              plotOptions: { bar: { horizontal: false, columnWidth: "50%" } },
              dataLabels: { enabled: true },
              stroke: { show: true, width: 1, colors: ["transparent"] },
              series: [
                  { name: "Open", data: [<?php foreach ($cre1 as $cre1) { $open_l = $this->adminmodel->open_leads_of_emp($cre1->emp_id); ?> <?= $open_l ?>,          <?php } ?>] },
                  { name: "Closed", data: [<?php foreach ($cre2 as $cre2) { $closed_l = $this->adminmodel->closed_leads_of_emp($cre2->emp_id); ?> <?= $closed_l ?>,          <?php } ?>] },
                  { name: "Sale Done", data: [<?php foreach ($cre3 as $cre3) { $saledone_l = $this->adminmodel->saledone_leads_of_emp($cre3->emp_id); ?> <?= $saledone_l ?>,          <?php } ?>] },
              ],
              colors: ["#5D78FF", "#C9D5FA", "#63CF72"],
              markers: { size: 5, strokeColor: "#fff", strokeWidth: 3, strokeOpacity: 1, fillOpacity: 1, hover: { size: 6 } },
              xaxis: { categories: [<?php foreach ($cre as $cre) { ?> "<?= $cre->emp_name ?>" ,          <?php } ?>] },
              yaxis: { title: { text: "No." } },
              fill: { opacity: 1 },
              tooltip: {
                  y: {
                      formatter: function (e) {
                          return "" + e + "";
                      },
                  },
              },
          };
          var d = new ApexCharts(document.querySelector("#audienceOverviewBar"), b);
          d.render();
          var a = [
              { label: "Leads Open", fontFamily: "IBM Plex Sans, sans-serif", foreColor: "#6780B1", data: [[1, <?= $open ?>]], color: "#66a4fb" },
              { label: "Leads Closed", data: [[1, <?= $closed_leads ?>]], color: "#e4eaff" },
              { label: "Sale Done", data: [[1, <?= $sale_done ?>]], color: "#65e0e0" },
              /*{ label: "Lead Lost", data: [[1, 0]], color: "#EE8CE5" },*/
          ];
          $.plot("#sessionsDeviceDonut", a, { series: { pie: { show: true, radius: 1, label: { show: true, radius: 2 / 3, formatter: c, threshold: 0.1 } } }, grid: { hoverable: true, clickable: true } });
          function c(e, f) {
              return "<div style='font-size:7pt; text-align:center; padding:2px; color:white;'>" + e + "<br/>" + Math.round(f.percent) + "%</div>";
          }
      });

      </script>

  <!-- End custom js for this page-->
</body>

</html>
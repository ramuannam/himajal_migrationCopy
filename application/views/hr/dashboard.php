
            <!--/ Page Header End -->  
            <!--================================-->
            <!-- Page Inner Start -->
            <!--================================-->
            <div class="page-inner">
               <!-- Main Wrapper -->
               <div id="main-wrapper">
                  <!--================================-->
                  <!-- Breadcrumb Start -->
                  <!--================================-->
                  <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Website Analytics</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('hr/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Website Analytics</span>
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
                                 Audience Metrics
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
                                    <div class="col-lg-6 col-md-6 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Total Employees</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"> <?= $total_emp ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>All employees count</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 pd-md-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10 op-5"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Sales Team</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"> <?= $sales_emp ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Sales team members count</div>
                                       </div>
                                    </div>
                                 </div>
                                 <!-- <div class="d-block clearfix">
                                    <div id="audienceOverviewBar" style="height: 300px"></div>
                                 </div> -->
                              </div>
                           </div>
                        </div>
                        
                     </div>
                     <!-- <div class="col-xl-4 mg-t-10 mg-lg-t-0">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Sessions By Channel
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#sessionsChannel" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="sessionsChannel">
                              <div class="clearfix">
                                 <div id="sessionsDeviceDonut" style="height: 220px"></div>
                              </div>
                              <div class="row">
                                 <div class="col-sm-12 col-md-6 col-xl-12 mg-t-40">
                                    <div class="d-flex justify-content-between">
                                       <h6 class="tx-uppercase tx-10 mg-b-0 tx-gray-500">New Users</h6>
                                       <span class="tx-10 tx-gray-500">65% goal reached</span>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mg-b-5">
                                       <h5 class="mg-b-0 tx-dark tx-rubik tx-normal"><span class="counter">3,860</span></h5>
                                       <div class="d-flex align-items-center tx-gray-600"><span class="small text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+351</span></div>
                                    </div>
                                    <div class="progress ht-3 mg-b-0 op-5">
                                       <div class="progress-bar bg-teal wd-70p" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                                 <div class="col-sm-12 col-md-6 col-xl-12 mg-t-40">
                                    <div class="d-flex justify-content-between">
                                       <h6 class="tx-uppercase tx-10 mg-b-0 tx-gray-500">Page Views</h6>
                                       <span class="tx-10 tx-gray-500">65% goal reached</span>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mg-b-5">
                                       <h5 class="mg-b-0 tx-dark tx-rubik tx-normal"><span class="counter">64,530</span></h5>
                                       <div class="d-flex align-items-center tx-gray-600"><span class="small text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+425</span></div>
                                    </div>
                                    <div class="progress ht-3 mg-b-0 op-5">
                                       <div class="progress-bar bg-danger wd-80p" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div> -->
                  </div>
                  <!--/ Audience Metrics End -->			  
                  <!--================================-->
                  <!-- Behavior/Conversions Start -->
                  <!--================================-->
                  
                  <!--/ Behavior/Conversions End -->
                  
                  
                  <!--/  Visitors By Country End -->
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
      
      <script src="<?= base_url('')?>assets/js/jquery.slimscroll.min.js"></script>
      <script src="<?= base_url('')?>assets/js/highlight.min.js"></script>
      <script src="<?= base_url('')?>assets/js/app.js"></script>
      <script src="<?= base_url('')?>assets/js/custom.js"></script>
      <script type="text/javascript">
         $(function () {
    
             var b = {
                 chart: { height: 350, type: "bar", fontFamily: "IBM Plex Sans, sans-serif", foreColor: "#6780B1" },
                 plotOptions: { bar: { horizontal: false, columnWidth: "50%" } },
                 dataLabels: { enabled: false },
                 stroke: { show: true, width: 2, colors: ["transparent"] },
                 series: [
                     { name: "New Visitors", data: [44, 55, 57, 56, 61, 58, 63, 60, 66] },
                     { name: "Unique Visitors", data: [76, 85, 101, 98, 87, 105, 91, 114, 94] },
                 ],
                 colors: ["#66a4fb", "#e4eaff", "#65e0e0"],
                 xaxis: { categories: ["Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct"] },
                 yaxis: { title: { text: "K" } },
                 fill: { opacity: 1 },
                 tooltip: {
                     y: {
                         formatter: function (e) {
                             return "" + e + "K";
                         },
                     },
                 },
             };
             var d = new ApexCharts(document.querySelector("#audienceOverviewBar"), b);
             d.render();
             var a = [
                 { label: "New User", fontFamily: "IBM Plex Sans, sans-serif", foreColor: "#6780B1", data: [[1, 50]], color: "#66a4fb" },
                 { label: "Page Views", data: [[1, 40]], color: "#e4eaff" },
                 { label: "Page Session", data: [[1, 90]], color: "#65e0e0" },
                 { label: "Bounce Rate", data: [[1, 70]], color: "#EE8CE5" },
             ];
             $.plot("#sessionsDeviceDonut", a, { series: { pie: { show: true, radius: 1, innerRadius: 0.5, label: { show: true, radius: 2 / 3, formatter: c, threshold: 0.1 } } }, grid: { hoverable: true, clickable: true } });
             function c(e, f) {
                 return "<div style='font-size:7pt; text-align:center; padding:2px; color:white;'>" + e + "<br/>" + Math.round(f.percent) + "%</div>";
             }
             var b = {
                 chart: { height: 200, type: "bar", stacked: true, fontFamily: "IBM Plex Sans, sans-serif", foreColor: "#8392a5", toolbar: { show: false } },
                 plotOptions: { bar: { horizontal: false } },
                 stroke: { width: 1, colors: ["#fff"] },
                 dataLabels: { enabled: false },
                 series: [
                     { name: "Marine Sprite", data: [44, 55, 41, 37, 22, 43, 21, 44, 55, 41, 37, 22, 43, 21, 44, 55, 41, 37, 22, 43, 21, 44, 55, 41, 37, 22, 43, 21, 44, 55, 41, 37, 22, 43, 21, 44, 55, 41, 37, 22, 43, 21] },
                     { name: "Striking Calf", data: [53, 32, 33, 52, 13, 43, 32, 53, 32, 33, 52, 13, 43, 32, 53, 32, 33, 52, 13, 43, 32, 53, 32, 33, 52, 13, 43, 32, 53, 32, 33, 52, 13, 43, 32, 53, 32, 33, 52, 13, 43, 32] },
                 ],
                 fill: { opacity: 0.7 },
                 colors: ["#66a4fb", "#e4eaff"],
                 legend: { show: false },
             };
             var d = new ApexCharts(document.querySelector("#behaviorAreaChart"), b);
             d.render();
             
             
         });
      </script>
   </body>
</html>
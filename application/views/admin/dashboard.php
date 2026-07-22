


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
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <a class="breadcrumb-item" href="<?= base_url('stock/index') ?>">Dashboard</a>
                        <span class="breadcrumb-item active">Website Analytics</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->    
                  <!--================================-->
                  <!-- Audience Metrics Start -->
                  <!--================================-->
                  <div class="row clearfix">
                     <div class="col-lg-12 col-xl-6">
                        <div class="row row-xs">
                           <!-- <div class="col-sm-6">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Customers</span>                 
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $total_customers ?></span></h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-left tx-11 tx-gray-500">Total Customers</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-up mr-1 tx-success"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-primary wd-100p" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div> -->
                           <!-- <div class="col-sm-6">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">AMC</span>                
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $total_amc?></span> </h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-left tx-11 tx-gray-500">Total AMC</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-up mr-1 tx-success"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-warning wd-100p" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div> -->
                           <div class="col-sm-6">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Open Complaints</span>                 
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $open_comp  ?></span> </h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-left tx-11 tx-gray-500">Total Open Complaints</span> 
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
                           <!-- <div class="col-sm-6">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Closed Complaints</span>                 
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $closed_comp ?></span> </h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-lef tx-11 tx-gray-500">Total Closed Complaint</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-up mr-1 tx-success"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-teal wd-100p" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div> -->

                           <div class="col-sm-6">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">New Orders</span>                 
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $new_orders - $cancel ?></span> </h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-left tx-11 tx-gray-500">New Orders</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-down mr-1 tx-pink"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-indigo wd-100p" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="card mg-b-20">
                                 <div class="card-body">
                                    <div class="media d-inline-flex">
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Active Orders</span>                 
                                          <h2 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $active_orders ?></span> </h2>
                                       </div>
                                    </div>
                                    <div class="clearfix"> 
                                       <span class="float-lef tx-11 tx-gray-500">Active Orders</span> 
                                       <span class="float-right">
                                       <i class="ion-android-arrow-up mr-1 tx-success"></i><span class="tx-dark">100</span><span class="small mg-b-0">/100</span>
                                       </span>
                                    </div>
                                    <div class="progress ht-3 op-5">
                                       <div class="progress-bar bg-dark wd-100p" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           
                        </div>
                     </div>
                     <!-- <div class="col-lg-12 col-xl-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Dealers / Distributors / OEM
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#projectsBudget" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body pd-y-0 collapse show" id="projectsBudget">
                              <div class="row clearfix">
                                 <div class="col-lg-4 col-md-4 col-sm-12 pd-t-20 d-flex align-items-center justify-content-center">
                                    <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                    <div>
                                       <span class="tx-uppercase tx-10 mg-b-10">Total Dealers</span>
                                       <h3 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $dealer ?></span></h3>
                                       <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span>Dealer Count</div>
                                    </div>
                                 </div>
                                 <div class="col-lg-4 col-md-4 col-sm-12 pd-t-20 d-flex align-items-center justify-content-center">
                                    <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10 op-5"></div>
                                    <div>
                                       <span class="tx-uppercase tx-10 mg-b-10">Total Distributors</span>
                                       <h3 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $dis ?></span></h3>
                                       <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span>Distributor Count</div>
                                    </div>
                                 </div>
                                 <div class="col-lg-4 col-md-4 col-sm-12 pd-t-20 d-flex align-items-center justify-content-center">
                                    <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                    <div>
                                       <span class="tx-uppercase tx-10 mg-b-10">Total OEM</span>
                                       <h3 class="tx-20 tx-sm-18 tx-md-24 mb-0 mt-2 mt-sm-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $oem ?></span></h3>
                                       <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i>+</span>OEM Count</div>
                                    </div>
                                 </div>
                              </div>
                              <div class="clearfix pb-4" id="sessionsChannel">
                                 <div id="sessionsDeviceDonut" style="height: 220px"></div>
                              </div>
                           </div>
                        </div>
                     </div> -->
                     <div class="col-xl-6 mg-t-10 mg-lg-t-0">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Financial Year
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#sessionsChannel" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body collapse show" id="">
                              <div class="clearfix">
                                 Current Financial Year Dates
                                 <br><br>
                                 Start Date : <b><?= $session->fy_start_date ?></b> <br>
                                 End Date : <b><?= $session->fy_end_date ?></b> 
                                 <br><br>
                                 Change Financial Year<br><br>
                                 <?php echo form_open_multipart('common/change_financial_year') ?> 
                                 <div class="row">
                                    
                                    <div class="col-12 col-md-12">
                                       <select class="form-control" name="year" style="width: 100%;">
                                          <option value="">Select Year</option>
                                          <option value="2019">2019-2020</option>
                                          <option value="2020">2020-2021</option>
                                          <option value="2021">2021-2022</option>
                                          <option value="2022">2022-2023</option>
                                          <option value="2023">2023-2024</option>
                                          <option value="2024">2024-2025</option>
                                          <option value="2025">2025-2026</option>
                                          <option value="2026">2026-2027</option>
                                          <option value="2027">2027-2028</option>
                                       </select>
                                    </div>
                                    <div class="col-12 col-md-12 mt-3">
                                       <button class="btn btn-custom-primary">Change Year</button>
                                    </div>
                                    
                                 </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- <div class="row row-xs clearfix">
                     <div class="col-lg-12 col-xl-12 col-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Stock Metrics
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
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Spares</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $sp_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Total Number of Spares</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-md-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10 op-5"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Poducts</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $pro_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Total Number of Products</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Vendors</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $vendor_total ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Total Vendors</div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div> -->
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
                                 <div class="d-block clearfix">
                                    <div id="audienceOverviewBar" style="height: 300px"></div>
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
                  <div class="row row-xs clearfix">
                     <!--================================-->
                     <!-- Social Traffic Start -->
                     <!--================================-->
                     <!-- <div class="col-md-12 col-xl-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Sales Team Target Details
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="#" data-toggle="collapse" class="btn card-collapse" data-target="#customarDetails" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="#" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="#" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="#" data-toggle="remove" class="btn card-remove"><i class="ion-ios-trash-outline"></i></a>
                              </div>
                           </div>
                           <div class="card-body pd-0 collapse show" id="customarDetails">
                              <div class="table-responsive">
                                 <table class="table table-hover mg-0">
                                    <thead class="tx-dark tx-uppercase tx-10 tx-bold">
                                       <tr>
                                          <th>Name</th>
                                          <th>Store</th>
                                          <th>Target Asigned</th>
                                          <th>Target Acheived</th>
                                          <th>Target Pending</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($sales_employee as $se): ?>
                                       <?php 
                                          $first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
                                          $last_day_this_month  = date('Y-m-t'); 
                                          $target_ach = $this->adminmodel->view_sales_transport_target_acheived($se->emp_id, $first_day_this_month, $last_day_this_month);
                                       ?>  
                                       <tr>
                                          <td class="d-flex align-items-center">
                                             <div class="avatar mr-2">
                                                <?php if ($se->emp_photo): ?>
                                                   <img src="<?= base_url($se->emp_photo )?>" class="img-fluid wd-40 ht-40 rounded-circle" alt="">
                                                <?php else: ?>
                                                    <img src="https://via.placeholder.com/100x100" class="img-fluid wd-40 ht-40 rounded-circle" alt="">
                                                <?php endif ?>
                                                
                                             </div>
                                             <div class="d-block">
                                                <a href="" class="my-0 mt-1 tx-13"><?= $se->emp_id ?> - <?= $se->emp_name ?></a>     
                                                <p class="tx-12 mg-0 tx-gray-500"><?= $se->emp_designation ?></p>
                                             </div>
                                          </td>
                                          <td>
                                             <a href="" class="my-0 mt-1 tx-13"><?= $se->emp_email ?></a>
                                             <p class="tx-12 mb-0 tx-gray-500"><?= $se->emp_phone ?></p>
                                          </td>
                                          <td>
                                             <a href="" class="my-0 mt-1 tx-13">₹ <?= $se->tar_ruppees ?></a>
                                             <p class="tx-12 mb-0 tx-gray-500">Sales Target</p>
                                          </td>
                                          <td>
                                             <a href="" class="my-0 mt-1 tx-13">₹ <?= $target_ach->ta_gst_amount + $target_ach->ta_cash_amount  ?></a>
                                             <p class="tx-12 mb-0 tx-gray-500">Target Acheived</p>
                                          </td>
                                          <td>
                                             <a href="" class="my-0 mt-1 tx-13">₹ <?=  $se->tar_ruppees - $target_ach->ta_gst_amount - $target_ach->ta_cash_amount  ?></a>
                                             <p class="tx-12 mb-0 tx-gray-500">Pending Amount</p>
                                          </td>
                                       </tr>
                                       <?php endforeach ?>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div> -->
                     <div class="col-sm-12 col-xl-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Spare Balance
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#socialTraffic" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body pd-0 collapse show" id="socialTraffic">
                              <div class="table-responsive">
                                 <table class="table table-hover my-0">
                                    <thead class="tx-10 tx-uppercase">
                                       <tr>
                                          <th>Spare Name</th>
                                          <th class="text-right">Total Stock Invert</th>
                                          <th class="text-right">Good Stock</th>
                                          <th class="text-right">Damaged</th>
                                          <th class="text-right">Damaged Returned</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($spare_stock as $sp_stock ): ?>
                                       <tr>
                                          <td><a href=""><?= $sp_stock->spare_name ?></a></td>
                                          <td class="text-right"><?= $sp_stock->st_add_quantity ?></td>
                                          <td class="text-right"><?= $sp_stock->st_add_good ?></td>
                                          <td class="text-right"><?= $sp_stock->st_add_damage ?><small> <i class="fa fa-arrow-up text-success ml-1"></i> </small></td>
                                          <td class="text-right"><?= $sp_stock->st_add_damage_return_quantity ?></td>
                                       </tr>
                                       <?php endforeach ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--/ Social Traffic End --> 
                     <!--================================-->
                     <!--  Start -->
                     <!--================================-->
                     <div class="col-sm-12 col-xl-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Product Balance
                              </h4>
                              <div class="card-header-btn">
                                 <a href="" data-toggle="collapse" class="btn card-collapse" data-target="#trafficSources" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                           <div class="card-body pd-0 collapse show" id="trafficSources">
                              <div class="table-responsive" >
                                 <table class="table table-hover my-0">
                                    <thead class="tx-10 tx-uppercase">
                                       <tr>
                                          <th>Product Name</th>
                                          <th class="text-left">Code</th>
                                          <th class="text-right">Quantity Issued</th>
                                          <th class="text-right">Barcode Produced</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($product_stock as $pro ) { ?>
                                       <tr>
                                          <?php $cc2 = $this->adminmodel->check_product_barcode_created($pro->pro_id);?>
                                          <td><a href=""><?= $pro->pro_name ?></a></td>
                                          <td class="text-left"><?= $pro->pro_code ?></td>
                                          <td class="text-right"><?= $pro->pro_st_pro_quan  ?></td>
                                          <td class="text-right"><?= $pro->pro_st_pro_quan ?><small><i class="fa fa-arrow-up text-success ml-1"></i> </small></td>
                                          <td class="text-right"></td>
                                       </tr>
                                       <?php } ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!--/  End -->        
                  </div>
                  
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

      
      <!-- End custom js for this page-->
      <?php 
         $total_exp_sale = $this->adminmodel->target_sum_sales();
         $jan = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-01-01'), date('Y-01-31') );
         $feb = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-02-01'), date('Y-02-31') );
         $mar = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-03-01'), date('Y-03-31') );
         $apr = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-04-01'), date('Y-04-31') );
         $may = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-05-01'), date('Y-05-31') );
         $jun = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-06-01'), date('Y-06-31') );
         $jul = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-07-01'), date('Y-07-31') );
         $aug = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-08-01'), date('Y-08-31') );
         $sep = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-09-01'), date('Y-09-31') );
         $oct = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-10-01'), date('Y-10-31') );
         $nov = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-11-01'), date('Y-11-31') );
         $dec = $this->adminmodel->view_sales_target_acheived_in_month( date('Y-12-01'), date('Y-12-31') );

      ?>
      <script type="text/javascript">
         $(function () {
    
             var b = {
                 chart: { height: 350, type: "bar", fontFamily: "IBM Plex Sans, sans-serif", foreColor: "#6780B1" },
                 plotOptions: { bar: { horizontal: false, columnWidth: "50%" } },
                 dataLabels: { enabled: false },
                 stroke: { show: true, width: 2, colors: ["transparent"] },
                 series: [
                     { name: "Sale Target Acheived", data: [<?= (int)$jan->ta_gst_amount +  (int)$jan->ta_cash_amount ?>, <?= (int)$feb->ta_gst_amount +  (int)$feb->ta_cash_amount ?>,<?= (int)$mar->ta_gst_amount +  (int)$mar->ta_cash_amount ?>,<?= (int)$apr->ta_gst_amount +  (int)$apr->ta_cash_amount ?>,<?= (int)$may->ta_gst_amount +  (int)$may->ta_cash_amount ?>,<?= (int)$jun->ta_gst_amount +  (int)$jun->ta_cash_amount ?>,<?= (int)$jul->ta_gst_amount +  (int)$jul->ta_cash_amount ?>,<?= (int)$aug->ta_gst_amount +  (int)$aug->ta_cash_amount ?>,<?= (int)$sep->ta_gst_amount +  (int)$sep->ta_cash_amount ?>,<?= (int)$oct->ta_gst_amount +  (int)$oct->ta_cash_amount ?>,<?= (int)$nov->ta_gst_amount +  (int)$nov->ta_cash_amount ?>,<?= (int)$dec->ta_gst_amount +  (int)$dec->ta_cash_amount ?>,] },

                     { name: "Minimum Sale Required", data: [<?= $total_exp_sale->tar_ruppees ?>, <?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>,<?= $total_exp_sale->tar_ruppees ?>] },
                 ],
                 colors: ["#66a4fb", "#e4eaff", "#65e0e0"],
                 xaxis: { categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"] },
                 yaxis: { title: { text: "Sales in ₹" } },
                 fill: { opacity: 1 },
                 tooltip: {
                     y: {
                         formatter: function (e) {
                             return "" + "₹ " + e;
                         },
                     },
                 },
             };
             var d = new ApexCharts(document.querySelector("#audienceOverviewBar"), b);
             d.render();
             
             
             
         });
      </script>
</body>

</html>
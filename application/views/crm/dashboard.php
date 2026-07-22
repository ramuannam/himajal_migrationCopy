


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
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <a class="breadcrumb-item" href="<?= base_url('crm/index') ?>">Dashboard</a>
                        <span class="breadcrumb-item active">Website Analytics</span>
                     </div>
                  </div>
                  <!--/ Breadcrumb End -->    
                  <!--================================-->
                  <!-- Audience Metrics Start -->
                  <!--================================-->
                  <div class="row row-xs clearfix">
                     <div class="col-lg-12 col-xl-12 col-12">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Data Metrics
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
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Customers</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $customer ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Total Customers Count</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-md-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-info mg-r-10 op-5"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Active AMC</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $amc_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-up mr-1"></i></span>Active AMC</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Assigned Complaints</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $open_comp ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Assigned Cpmplaint Count </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Check & Closed Complaints</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $closed_comp ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Check & Closed Complaint Count</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Cancelled Complaints</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $cancel ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Cancelled Complaint Count</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">To Assign Complaints</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $assign ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Assign Complaint Count</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Closed Complaints Current Month</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $closed_comp_current ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Closed Complaint Count</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">New Customers From Sales</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $convert_cus_count ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Customer From Sales</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Pending Postponed Complaints Purifier</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $pending_postoponed_water_pur ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Pending Postponed Complaints</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12 pd-y-15 d-flex align-items-center justify-content-center">
                                       <div class="wd-10 ht-10 rounded-circle bd bd-3 bd-success mg-r-10"></div>
                                       <div>
                                          <span class="tx-uppercase tx-10 mg-b-10">Pending Postponed Complaints Conditioner</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $pending_postoponed_water_con ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500"><span class="text-success mr-2 d-flex align-items-center"><i class="ion-android-arrow-down mr-1"></i></span>Pending Postponed Complaints</div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12 pd-y-15 align-items-center justify-content-center">
                                       <div class="row">
                                       <div class="col">
                                          <span class="tx-uppercase tx-10 mg-b-10">Water <br>Conditioner</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $inwarrenty_con ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500">In Warrenty</div>
                                       </div>
                                       <div class="col">
                                          <span class="tx-uppercase tx-10 mg-b-10">Water<br> Conditioner</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $outwarrenty_con ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500">Not In Warrenty </div>
                                       </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12 pd-y-15 align-items-center justify-content-center">
                                       <div class="row">
                                       <div class="col">
                                          <span class="tx-uppercase tx-10 mg-b-10">Water <br>Purifier</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $inwarrenty_pur ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500">In Warrenty</div>
                                       </div>
                                       <div class="col">
                                          <span class="tx-uppercase tx-10 mg-b-10">Water<br> Purifier</span>
                                          <h3 class="tx-20 tx-sm-18 tx-md-24 mg-b-0 tx-normal tx-rubik tx-dark"><span class="counter"><?= $outwarrenty_pur ?></span></h3>
                                          <div class="tx-11 d-flex tx-gray-500">Not In Warrenty </div>
                                       </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <!-- <div class="col-xl-4 mg-t-10 mg-lg-t-0">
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
                     </div> -->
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
                     <div class="col-sm-12 col-xl-6">
                        <div class="card mg-b-20">
                           <div class="card-header">
                              <h4 class="card-header-title">
                                 Complaints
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
                                          <th>Comp. ID</th>
                          <th>Print</th>
                          <th style="width: 100px;">Reply & Close</th>
                          <th>Edit</th>
                          <th>Customer Name</th>
                          <th>Purchase Date</th>
                          <th>Filter Warranty</th>
                          <th>Electric Warranty</th>
                          <th>Contact No.</th>
                          <th>Location</th>
                          <th>Opened</th>
                          <th>Comp.</th>
                          <th>Comp. Status</th>
                          <th>Customer Feedback</th>
                          <th>Service Provider Company</th>
                          <th>Service Provider Name</th>
                          <th>Service Provider Phone</th>
                          <th>Comp. Reply</th>
                          
                          <th>Comp. Date</th>
                                       </tr>
                                    </thead>
                                    <tbody id="block">
                        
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
                                 Traffic Sources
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
                                          <th>AMC Id</th>
                          <th>Customer Name</th>
                          <th>Machine Details</th>
                          <th>Action</th>
                          <th>Address</th>
                          <th>Phone</th>
                          <th>AMC Date</th>
                          <th>AMC Status</th>
                          <th>AMC Value</th>
                            
                                       </tr>
                                    </thead>
                                    <tbody>
                        <?php foreach ($amc as $data ) { ?>
                        <tr>
                         
                          <td><?= $data->amc_id ?> </td>
                          <td><?= $data->cus_name ?> </td>
                          <td>
                            <p><b><?= $data->amc_machine ?></b></p>
                            <?php $items = $this->adminmodel->view_amc_items_of_machine($data->amc_id); ?>
                            <p><?php foreach ($items as $i): ?>
                              <?= $i->ait_name ?> ,
                            <?php endforeach ?></p>
                          </td>
                          <td>
                            <a href="" class="btn-info btn btn-sm" data-toggle="modal" data-target="#m_modal_1<?= $data->amc_id?>">View</a> | <a href="" class="btn-primary btn btn-sm" data-toggle="modal" data-target="#m_modal_<?= $data->amc_id?>">Edit</a> | <a href="" class="btn-danger btn btn-sm">Delete</a>
                          </td>
                          <td><?= $data->cus_address ?> </td>
                          <td><?= $data->cus_phone ?></td>
                          <td><?= $data->amc_startdate ?></td>
                          <td>
                            <?php if ($data->amc_status == '1'): ?>
                              <span class="text-success">Active</span>  
                            <?php else: ?>
                              <span class="text-danger">Inactive</span>
                            <?php endif ?>
                          </td>
                          <td>
                            <?php if ($data->amc_plan == '1'): ?>
                              <b>Rs. 999</b>
                            <?php else: ?>
                              <b>Rs. 4999</b>
                            <?php endif ?>
                            
                          </td>
                          
                          <div class="modal" id="m_modal_<?= $data->amc_id?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_1" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalLabel_1">Edit Membership Type</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <?php echo form_open_multipart('common/update_amc') ?> 
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <input type="hidden" name="amc_id" value="<?= $data->amc_id ?>">
                                          <label for="exampleInputPassword4">Select Customer</label>
                                          <select class="form-control" required="" name="customer" disabled="">
                                            <option value=""><?= $data->cus_name?></option>
                                            <option value="">Select Customer</option>
                                            <?php foreach ($customer as $data): ?>
                                              <option value="<?= $data->cus_id ?>"><?= $data->cus_name ?></option>  
                                            <?php endforeach ?>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputName1">AMC Start Date</label>
                                          <input name="amc_date" type="date" class="form-control" placeholder="AMC Date" value="<?= $data->amc_startdate ?>">
                                        </div>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputName1">AMC Value</label>
                                          <select class="form-control" required="" name="plan">
                                            <?php if ($data->amc_plan == '1'): ?>
                                              <option value="1">Plan 1 - 999</option>
                                            <?php else: ?>
                                              <option value="2">Plan 2 - 4999</option>
                                            <?php endif ?>
                                            <option value="">Change AMC Plan</option>
                                            <option value="1">Plan 1 - 999</option>
                                            <option value="2">Plan 2 - 4999</option>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputEmail3">Machine Name </label>
                                          <?php echo form_input(['name' => 'machine' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Machine Details" , 'value' => set_value('machine', $data->amc_machine)  ]) ?>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputEmail3">Machine Details 
                                          <?php foreach ($amc_items as $data1): ?>
                                          <div class="form-check form-check-flat">
                                              <label class="form-check-label">
                                                <input type="checkbox" name="amc_item[]" value="<?= $data1->ait_id?>" class="form-check-input"> <?= $data1->ait_name ?>
                                              <i class="input-helper"></i></label>
                                          </div>  
                                          <?php endforeach ?>
                                          
                                          
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label for="exampleInputEmail3">Machine Details</label> 
                                          
                                          <div class="form-check form-check-flat">
                                              <?php $items1 = $this->adminmodel->view_amc_items_of_machine($data->amc_id); ?>
                                              <?php foreach ($items1 as $i): ?>
                                              <p>  <?= $i->ait_name ?> <a href="<?= base_url('common/delete_amc_item/'.$i->ai_id) ?>" class="btn btn-danger btn-xs">X</a></p>
                                              <?php endforeach ?>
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






                          <div class="modal" id="m_modal_1<?= $data->amc_id?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_1" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="exampleModalLabel_1">Edit Membership Type</h5>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true"><i class="ion-ios-close-empty"></i></span>
                                  </button>
                                </div>
                                <div class="modal-body">
                                  <div class="row">
                                    
                                      <?php $records = $this->adminmodel->view_amc_records($data->amc_id); ?>
                                      <?php foreach ($records as $r): ?>
                                        <div class="col-3">
                                          <?php if ($r->ar_amc_plan == '1'): ?>
                                            <b>Rs. 999</b>
                                          <?php else: ?>
                                            <b>Rs. 4999</b>
                                          <?php endif ?>
                                        </div>
                                        <div class="col-3">
                                          
                                        </div>
                                        <div class="col-3">
                                        </div>
                                      <?php endforeach ?>
                                    
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>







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

      <script type="text/javascript">
         // Hoverable DataTable  
          $('#myTable').DataTable({
            language: {
              searchPlaceholder: 'Search...',
              sSearch: ''
            },
            dom: 'Bfrtip',
           buttons: [
               'copy', 'csv', 'excel', 'print'
           ]

           });
      </script>
      <script src="<?= base_url();?>assets/plugins/modal/bootbox.js"></script>
      <script src="<?= base_url();?>assets/plugins/modal/ui-modals.js"></script>
  <!-- End custom js for this page-->
  <script type="text/javascript">
          var load_flag = 0;
          loadMore(load_flag);
          function loadMore(start) {
              jQuery.ajax({
                  url:"<?php echo base_url(); ?>crm/view_customer_complaints_data",
                  data:'start='+start,
                  type:'post',
                  success : function (result) {
                      jQuery('#block').append(result);
                       load_flag+=40;
                  }
              });   
          }
          jQuery(document).ready(function(){

              jQuery(window).scroll(function(){
                  if(jQuery(window).scrollTop() >= jQuery(document).height() - jQuery(window).height())
                  {
                      loadMore(load_flag);

                  }
              });
          });
      </script>
</body>

</html>
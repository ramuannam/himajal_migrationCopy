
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
                        <h1 class="pd-0 mg-0 tx-20 text-overflow">Add Employee</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('hr/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Add Employee</span>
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
                                 Add Employee
                              </h4>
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
                           <?php echo form_open_multipart('hr/add_employee') ?> 
                           <div class="card-body" id="divToPrint">
                              <p class="card-description">
                      <b>Personal info</b>
                    </p>
                    <div class="row">
                      <!-- <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Employee Code</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'emp_code' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Employee Code" , 'value' => set_value('emp_code')  ]) ?>
                          </div>
                        </div>
                      </div> -->
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Designation</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'emp_designation' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Employee Designation" , 'value' => set_value('emp_designation')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Full Name</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'fullname' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Full Name" , 'value' => set_value('fullname')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Email</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'email' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Email" , 'value' => set_value('email')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Username</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'username' , 'type' => 'text' , 'required' => '', 'class' => 'form-control' , 'required' => '' ,'placeholder' => "User Name" , 'value' => set_value('username')  ]) ?>
                            <span style="font-size: 14px"><?php echo form_error('username')  ?></span> 
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'phone' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Phone Number" , 'value' => set_value('phone')  ]) ?> 
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Password</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'password' , 'type' => 'password', 'required' => '' , 'class' => 'form-control' ,'placeholder' => "Password" , 'value' => set_value('password')  ]) ?>
                            <span style="font-size: 14px"><?php echo form_error('password')  ?></span> 
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-4 col-form-label">Re TypePassword</label>
                          <div class="col-sm-8">
                            <?php echo form_input(['name' => 'repassword' , 'type' => 'password' , 'required' => '' , 'class' => 'form-control' , 'placeholder' => "Re-type Password" , 'value' => set_value('repassword')  ]) ?>
                            <span style="font-size: 14px"><?php echo form_error('repassword')  ?></span> 
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Gender</label>
                          <div class="col-sm-9">
                            <select name="gender" class="form-control">
                              <option value="1">Male</option>
                              <option value="2">Female</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Date of Birth</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'dob' , 'type' => 'date' , 'class' => 'form-control' , 'placeholder' => "Date Of Birth" , 'value' => set_value('dob')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Job Role</label>
                          <div class="col-sm-9">
                            <select name="role" class="form-control" required="">
                                <option value="">Select Job role</option>
                              <?php foreach ($role as $role ) {?>
                                <option value="<?= $role->job_id?>"><?= $role->job_profile_name ?></option>
                              <?php } ?>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-4 col-form-label">Anniversary Date</label>
                          <div class="col-sm-8">
                            <?php echo form_input(['name' => 'anidate' , 'type' => 'date' , 'class' => 'form-control' , 'placeholder' => "Anniversary Date" , 'value' => set_value('anidate')  ]) ?>
                          </div>
                        </div>
                      </div>  
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Bio</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'bio' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Short Description About User" , 'value' => set_value('bio')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Job Descrption</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'des' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Job Description" , 'value' => set_value('des')  ]) ?>
                          </div>
                        </div>
                      </div>  
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Joining Date</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'join_date' , 'type' => 'date' , 'class' => 'form-control'  ,'placeholder' => "Joining Date" , 'value' => set_value('join_date')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Emergency Number</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'emg_num' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Emergency Phone Number" , 'value' => set_value('emg_num')  ]) ?>
                          </div>
                        </div>
                      </div>  
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Emp. Image</label>
                          <div class="col-sm-9">
                            <input type="file" name="emp_img" class="form-control"  />
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Rel Name</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'rel_name' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Emergency Phone Number" , 'value' => set_value('rel_name')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Relative Image</label>
                          <div class="col-sm-9">
                            <input type="file" name="rel_image" class="form-control" />
                          </div>
                        </div>
                      </div>  
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Qualification</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'qualification' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Qualification" , 'value' => set_value('qualification')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Year of Passing</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'yop' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Year of Passing" , 'value' => set_value('yop')  ]) ?>
                          </div>
                        </div>
                      </div>  
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Aadhar No</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'aadhar' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Aadhar Number" , 'value' => set_value('aadhar')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">PAN Card No.</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'pan' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "PAN Card No" , 'value' => set_value('pan')  ]) ?>
                          </div>
                        </div>
                      </div>  
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Blood Group</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'blood' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Blood Group" , 'value' => set_value('blood')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">T-shirt Size</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'tshirt' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "T-shirt Size" , 'value' => set_value('tshirt')  ]) ?>
                          </div>
                        </div>
                      </div>  
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Area Covered</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'area' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Area Covered" , 'value' => set_value('area')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>

                    <p class="card-description">
                      <b>Address</b>
                    </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'address' , 'type' => 'text' , 'class' => 'form-control' , 'placeholder' => "Address" , 'value' => set_value('address')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Postcode</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'postcode' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Post Code" , 'value' => set_value('postcode')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <p class="card-description">
                      <b>Salary</b>
                    </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">CTC</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'ctc' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "CTC" , 'value' => set_value('ctc')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Basic Salary</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'basic' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Basic Salary" , 'value' => set_value('basic')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Dearness Allowance </label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'da' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "" , 'value' => set_value('da')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">HRA</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'hra' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "House rent allowance" , 'value' => set_value('hra')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <!-- <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Salary</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'salary' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Add Salary" , 'value' => set_value('salary')  ]) ?>
                          </div>
                        </div>
                      </div> -->
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Education Allowance</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'edu_all' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Education allowance" , 'value' => set_value('edu_all')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Medical Allowance </label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'med_all' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Medical allowance" , 'value' => set_value('med_all')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Extra Allowance</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'ex_all' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Any extra allowance e.g. Travelling, Phone" , 'value' => set_value('ex_all')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <p class="card-description">
                      <b>Bank Details</b>
                    </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Destination Account Number</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'acc_no' , 'type' => 'text' , 'class' => 'form-control' , 'placeholder' => "Destination Account Number" , 'value' => set_value('acc_no')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Destination Bank</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'bank_name' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Destination Bank" , 'value' => set_value('bank_name')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Bank IFSC code</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'ifsc_code' , 'type' => 'text' , 'class' => 'form-control' , 'placeholder' => "Bank IFSC code" , 'value' => set_value('ifsc_code')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Beneficiary Name</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'bene_name' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Beneficiary Name" , 'value' => set_value('bene_name')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Beneficiary Account Type</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'account_type' , 'type' => 'text' , 'class' => 'form-control' , 'placeholder' => "Beneficiary Account Type" , 'value' => set_value('account_type')  ]) ?>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Bank Address</label>
                          <div class="col-sm-9">
                            <?php echo form_input(['name' => 'bank_add' , 'type' => 'text' , 'class' => 'form-control' , 'placeholder' => "Bank Address" , 'value' => set_value('bank_add')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    <p>
                      <b>Job Description</b>
                    </p>
                     <div class="row">
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Key Responsiblity Role</label>
                          <div class="col-sm-9">
                            <?php echo form_textarea(['name' => 'key_role' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Key job responsiblity points" , 'value' => set_value('key_role')  ]) ?>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success mr-2">Submit</button>             
                            </div>
                           </form>  
                        </div>
                     </div>
                     <!--/ Basic Table End -->
                               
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
                     <p class="pd-y-10 mb-0">Copyright&copy; 2019 | All rights reserved. | Created By <a href="http://themeforest.net/user/colorlibcode" target="_blank">ColorlibCode</a></p>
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


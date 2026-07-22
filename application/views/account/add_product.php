<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
      
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Add Product Details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('account/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Product Details</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Add Product Details
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>

                <div class="card-body">
                  <h4 class="card-title"></h4>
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
                   <?php echo form_open('common/add_product') ?> 
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Category</label>
                        <select class="form-control" name="category" id="category">
                          <option value='0'>Select Category</option>
                          <?php foreach ($category as $data): ?>
                            <option value="<?= $data->cat_id ?>"><?= $data->cat_name ?></option>
                          <?php endforeach ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Sub Category</label>
                        <select class="form-control" name="subcategory" id="subcategory">
                          <option value='0'>Select Sub-category</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Code</label>
                        <?php echo form_input(['name' => 'pro_code' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Product Code" , 'value' => set_value('pro_code')  ]) ?>
                        <p><?php echo form_error('spare_code') ?></p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product Name</label>
                        <?php echo form_input(['name' => 'pro_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Product Part Name" , 'value' => set_value('pro_name')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Price</label>
                        <?php echo form_input(['name' => 'pro_price' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Product price in ruppes" , 'value' => set_value('pro_price')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product Service Provider Price</label>
                        <?php echo form_input(['name' => 'pro_service_price' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Product price in ruppes" , 'value' => set_value('pro_service_price')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Distributor Price</label>
                        <?php echo form_input(['name' => 'pro_dist_price' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Product price in ruppes" , 'value' => set_value('pro_dist_price')  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product Description</label>
                        <?php echo form_input(['name' => 'pro_desc' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Product description" , 'value' => set_value('pro_desc')  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Installation Charge</label>
                        <?php echo form_input(['name' => 'pro_service_charge' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Product installation charge in ruppees" , 'value' => set_value('pro_service_charge')  ]) ?>
                      </div>
                    </div>

                  </div>
                  <!-- <div class="row">
                      <div class="col-md-12">
                      <div class="form-group mb-0">
                        <label for="exampleInputCity1">Select Product Spares</label>
                      </div>
                      </div>
                      <?php foreach ($spares as $spare) { ?>
                      <div class="col-md-6">
                        <div class="row form-group">
                          <div class=" col-8 form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="spare[]" value="<?= $spare->spare_id ?>" class="form-check-input"> 
                              <?= ucfirst($spare->spare_name) ?> (<?= $spare->spare_code ?>)
                            </label>
                          </div>
                          <div class="col-4">
                             <label for="exampleInputName1"> 
                              <?php echo form_input(['name' => 'quantity[]' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Spare Quantity" , 'value' => set_value('quantity')  ]) ?>
                              </label>
                          </div>
                        </div>
                      </div>
                      <?php } ?>
                  </div> -->

                  <button type="submit" class="btn btn-success mr-2">Submit</button>
                  </form> 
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

  <script>
$(document).ready(function(){
 $('#category').change(function(){
  var cat_id = $('#category').val();
  if(cat_id != '')
  {
   $.ajax({
    url:"<?php echo base_url(); ?>account/fetch_subcat_ajax",
    method:"POST",
    data:{cat_id:cat_id},
    success:function(data)
    {
     $('#subcategory').html(data);
    }
   });
  }
  else
  {
   $('#subcategory').html('<option value="">Select subcategory</option>');
  }
 });
 
});
</script>
</body>

</html>
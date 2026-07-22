<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
      <div class="page-inner">
        <!-- Main Wrapper -->
        <div id="main-wrapper">
          <div class="pageheader pd-t-25 pd-b-35">
                     <div class="pd-t-5 pd-b-5">
                        <h1 class="pd-0 mg-0 tx-20">Edit product Details</h1>
                     </div>
                     <div class="breadcrumb pd-0 mg-0">
                        <a class="breadcrumb-item" href="<?= base_url('admin/index') ?>"><i class="icon ion-ios-home-outline"></i> Home</a>
                        <span class="breadcrumb-item active">Product Details</span>
                     </div>
                  </div>
          
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                          <div class="card-header">
                              <h4 class="card-header-title">
                                Edit product Details
                              </h4>
                              <div class="card-header-btn">
                                 <a  href="" data-toggle="collapse" class="btn card-collapse" data-target="#collapse1" aria-expanded="true"><i class="ion-ios-arrow-down"></i></a>
                                 <a href="" data-toggle="refresh" class="btn card-refresh"><i class="ion-android-refresh"></i></a>
                                 <a href="" data-toggle="expand" class="btn card-expand"><i class="ion-android-expand"></i></a>
                                 <a href="" data-toggle="remove" class="btn card-remove"><i class="ion-android-close"></i></a>
                              </div>
                           </div>
                <div class="card-body">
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
                  <h4 class="card-title"></h4>
                  <?php echo form_open('common/update_product_admin') ?> 
                  <hr>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Category</label>
                        <select class="form-control" name="category" id="category">
                          <option value="<?= $pro_single->pro_cat ?>"><?= $pro_single->cat_name ?></option>
                          <option value='0'>Change Category</option>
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
                          <option value="<?= $pro_single->pro_subcat ?>"><?= $pro_single->subcat_name ?></option>
                          <option value='0'>Change Sub-Category</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <?= form_hidden('pro_id' , $pro_single->pro_id) ?>
                        <label for="exampleInputName1">Product Code</label>
                        <br>
                        <!-- <label for="exampleInputEmail3"><b><?= $pro_single->pro_code ?></b></label> -->
                        <?php echo form_input(['name' => 'pro_code' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Product Code" , 'value' => set_value('pro_code' , $pro_single->pro_code)  ]) ?> 
                        <p><?php echo form_error('spare_code') ?></p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product Name</label>
                        <br>
                       <!--  <label for="exampleInputEmail3"><b><?= $pro_single->pro_name ?></b></label> -->
                       <?php echo form_input(['name' => 'pro_name' , 'type' => 'text' , 'class' => 'form-control' , 'required' => '' ,'placeholder' => "Product Part Name" , 'value' => set_value('pro_name', $pro_single->pro_name)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Price</label>
                        <?php echo form_input(['name' => 'pro_price' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Product price in ruppees" , 'value' => set_value('pro_price' , $pro_single->pro_price)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product Channel Partner Price</label>
                        <?php echo form_input(['name' => 'pro_service_price' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Product price in ruppes" , 'value' => set_value('pro_service_price', $pro_single->pro_price_service)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Distributor Price</label>
                        <?php echo form_input(['name' => 'pro_dist_price' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Product price in ruppes" , 'value' => set_value('pro_dist_price',$pro_single->pro_price_dist)  ]) ?>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputEmail3">Product Description</label>
                        <?php echo form_input(['name' => 'pro_desc' , 'type' => 'text' , 'class' => 'form-control'  ,'placeholder' => "Product description" , 'value' => set_value('pro_desc', $pro_single->pro_desc)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="exampleInputName1">Product Installation Charge</label>
                        <?php echo form_input(['name' => 'pro_service_charge' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Product installation charge in ruppees" , 'value' => set_value('pro_service_charge', $pro_single->pro_service_charge)  ]) ?>
                      </div>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-md-8">
                      <div class="form-group mb-0">
                      <label for="exampleInputCity1"><b>Product Spares</b></label>
                    </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group mb-0">
                        <a href="" class="btn btn-sm btn-success" data-toggle="modal" data-target="#myModallead">+ Add Spare</a>
                      </div>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="table-responsive">
                    <table id="myTable" class="table">
                      <thead>
                      <tr>
                        <th>Spare Name - <?= $pro_single->pro_name ?></th>
                        <th>Quant.</th>
                        <th>Barcode Print</th>
                        <th>Action</th>
                      </tr>
                      </thead>
                      <tbody>
                      <?php foreach ($pro_spares as $spare) { ?>
                      <tr>
                        <td><label class="form-check-label">
                              <?= $spare->spare_name ?>-----<?= $spare->spare_code ?>
                            </label></td>
                        <td><?= $spare->ps_quantity ?></td>
                        <td><?php if ($spare->ps_code == '0') {
                          echo "NO";
                        } else {
                          echo "YES";
                        }  ?>
                        </td>
                        <td><a href="<?= base_url('common/delete_single_spare_from_product/'.$spare->ps_id) ?>" class="btn btn-sm btn-rounded btn-danger text-light" style="padding: 0.3rem">x</a></td>
                      </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                    </div>
                     <!--  <?php foreach ($pro_spares as $spare) { ?>
                      <div class="col-md-3 col-6">
                        <div class="form-group">
                          <div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" name="spare[]" checked="" value="<?= $spare->spare_id ?>" class="form-check-input"> <?= $spare->spare_name ?>
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-group pl-0">                          
                            <label class="form-group">
                             Quan. - <?= $spare->ps_quantity ?>
                            </label>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-group pl-0">                          
                            <label class="form-group">
                             Barcode. - <?= $spare->ps_code ?>
                            </label>
                        </div>
                      </div>
                      <div class="col-md-1 col-2">
                        <div class="form-check form-check-flat">                          
                            <a href="<?= base_url('common/delete_single_spare_from_product/'.$spare->ps_id) ?>" class="btn btn-xs btn-rounded btn-danger text-light" style="padding: 0.3rem"><i class="mdi mdi-close mr-0"></i></a>
                          
                        </div>
                      </div>
                      <?php } ?> -->
                  </div>
                  <button type="submit" class="btn btn-success mr-2">Update</button>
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

      <script src="<?= base_url();?>assets/plugins/modal/bootbox.js"></script>
      <script src="<?= base_url();?>assets/plugins/modal/ui-modals.js"></script>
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
 
  <!-- End custom js for this page-->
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

<div id="myModallead" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        
        <div class="modal-body">
          <?php echo form_open('common/add_single_spare_to_product/'.$pro_single->pro_id) ?> 
              <h4>Add Spare</h4>
              <div class="form-group">
                <label>Select Spare </label>
                <select class="form-control" name="new_pro_spare">
                  <option value="">Select Spare</option>
                  <?php foreach ($all_spares as $spare) { ?>
                    <option value="<?= $spare->spare_id ?>"><?= $spare->spare_name ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="form-group">
                <label>Quantity</label>
                 <?php echo form_input(['name' => 'quantity' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Enter Quantity" , 'required' => '', 'value' => set_value('quantity')  ]) ?>
              </div>
              <div class="form-group">
                <label>Barcode required</label>
                <select class="form-control" name="barcode" required="">
                    <option value="">Select</option>
                    <option value="0">NO</option>
                    <option value="1">YES</option>
                </select>
              </div>
              <button type="submit" class="btn btn-success mr-2">Submit</button>
              
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>
</body>

</html>
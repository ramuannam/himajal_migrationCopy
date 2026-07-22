<style type="text/css">
  .table th, .table td {
    padding: 18px 13px;
  }
  .none {
    display:none;
  }
</style>
<style>
  .webcanvas {
    display:block ;
  }
  .mobcanvas {
    display:none ;
  }

  @media only screen and (max-width: 600px) {
    .webcanvas {
      display:none ;
    }
    .mobcanvas {
      display:block ;
    }
  }
</style>
      <div class="container">
              <div class="row">
                      <div class="col-2"><a href="<?= base_url('service/add_rating/1/'.$cus_gri_id) ?>" class="btn btn-danger active btn-block mg-b-10">1 </a></div>
                      <div class="col-2"><a href="<?= base_url('service/add_rating/2/'.$cus_gri_id) ?>" class="btn btn-danger btn-block mg-b-10">2</a></div>
                      <div class="col-2"><a href="<?= base_url('service/add_rating/3/'.$cus_gri_id) ?>" class="btn btn-warning btn-block mg-b-10">3</a></div>
                      <div class="col-2"><a href="<?= base_url('service/add_rating/4/'.$cus_gri_id) ?>" class="btn btn-success btn-block mg-b-10">4</a></div>
                      <div class="col-2"><a href="<?= base_url('service/add_rating/5/'.$cus_gri_id) ?>" class="btn btn-success active btn-block mg-b-10">5</a></div>
              </div>
      </div>
      <div class="container">              
      <div class="row">
                      <div class="col-md-12 ">
                         <canvas id="myCanvas" width="300" height="400" style="border:1px solid black;">
                           
                         </canvas>
                      </div>
                      <?php if ($cus->cus_gri_rating): ?>
                      <div class="col-12 pt-2">
                        <button onclick="saveCanvasImage()" class="btn btn-success mr-2">Submit</button>
                      </div>    
                      <?php endif ?>
                      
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
  <script type="text/javascript">
  $(':radio').change(function (event) {
    var id = $(this).data('id');
    $('#' + id).addClass('none').siblings().removeClass('none');
});
</script>

    <script>
        const canvas = document.getElementById('myCanvas');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;
        let lastX = 0;
        let lastY = 0;

        canvas.addEventListener('mousedown', (e) => {
            isDrawing = true;
            [lastX, lastY] = [e.offsetX, e.offsetY];
        });

        canvas.addEventListener('touchstart', (e) => {
            isDrawing = true;
            const touch = e.touches[0];
            [lastX, lastY] = [touch.clientX - canvas.offsetLeft, touch.clientY - canvas.offsetTop];
        });

        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('touchmove', drawTouch);

        canvas.addEventListener('mouseup', () => isDrawing = false);
        canvas.addEventListener('mouseout', () => isDrawing = false);
        canvas.addEventListener('touchend', () => isDrawing = false);

        function draw(e) {
            if (!isDrawing) return;
            ctx.beginPath();
            ctx.moveTo(lastX, lastY);
            ctx.lineTo(e.offsetX, e.offsetY);
            ctx.stroke();
            [lastX, lastY] = [e.offsetX, e.offsetY];
        }

        function drawTouch(e) {
            if (!isDrawing) return;
            const touch = e.touches[0];
            ctx.beginPath();
            ctx.moveTo(lastX, lastY);
            ctx.lineTo(touch.clientX , touch.clientY );
            ctx.stroke();
            [lastX, lastY] = [touch.clientX , touch.clientY ];
        }

        function saveCanvasImage() {
            const imageData = canvas.toDataURL(); // Convert canvas image to base64 data
            cus = <?= $cus_gri_id ?>; // Convert canvas image to base64 data
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url('service/update_customer_feedback'); ?>',
                data: { image_data: imageData, cus_gri: cus },
                success: function (response) {
                    location.href = '<?= base_url('service/customer_feedback_thankyou') ?>';
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    alert('Failed to save image.');
                }
            });
        }

    </script>
</body>

</html>
<!DOCTYPE html>
<html>
<head>
   <title>created by Pakainfo.com : Codeigniter infinite scroll with pagination</title>
   
</head>
<body>
<div class="container">
   <h2 class="text-center">Codeigniter simple infinite scroll with pagination</h2>
   <br/>
   <div class="col-md-12" id="cust-data">
      <div id="block">
          
      </div>
   </div>
</div>
<script
  src="https://code.jquery.com/jquery-3.6.4.js"
  integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E="
  crossorigin="anonymous"></script>
<script type="text/javascript">

    var load_flag = 0;
    loadMore(load_flag);
    function loadMore(start) {
        jQuery.ajax({
            url:"<?php echo base_url(); ?>dispatch/view_product_return",
            data:'start='+start,
            type:'post',
            success : function (result) {
                jQuery('#block').append(result);
                 load_flag+=100;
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
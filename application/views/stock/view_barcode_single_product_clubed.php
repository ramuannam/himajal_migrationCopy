<!DOCTYPE html>
<html>
<head>
  <title></title>
  <script type="text/javascript">     
    window.print();
 </script>
 <style type="text/css">
    body {
        margin: 0;
        padding: 0;
    }
    * {
        box-sizing: border-box;
        -moz-box-sizing: border-box;
    }
    .page {
        width: 100cm;
        min-height: 29.7cm;
        padding: 2cm;
        margin: 1cm auto;
        border: 1px #D3D3D3 solid;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }
    .subpage {
        padding: 1cm;
        border: 5px red solid;
        height: 256mm;
        outline: 2cm #FFEAEA solid;
    }
    
    @page {
        size: 1in 4in;
        margin: 0in;
    }
    @media print {
        .page {
            margin: 0;
            border: initial;
            border-radius: initial;
            width: initial;
            min-height: initial;
            box-shadow: initial;
            background: initial;
            page-break-after: always;
        }
        p
        {
          font-size: 7px;
        }
    }
}
 </style>
</head>
<body>
<div class="book">                  
                    <?php foreach ($pro as $pro): ?>
                      <?php 
                        $s = $pro->bar_datetime;
                        $dt = new DateTime($s);

                        $date = $dt->format('d-m-Y');?>
                       <div class="col-md-2" style="height: 2in; overflow: hidden;">
                        <div class="form-group">
                          <p><img src="<?= base_url('assets/qrcode/'.$pro->bar_barcode.'.png') ?>"  style="transform: rotate(90deg); width:90% ; padding:5%"/></p>
                           <p style="transform: rotate(90deg); margin-top: 0.3in; width: 1in; font-family:calibri;  font-size:9px">Model : <?= $pro->pro_name?><br> QR Code : <?= $pro->bar_barcode?><!-- <br><span style="font-size:10px"><?= $date?></span> --><br>Himajal</p>

                        </div>
                      </div>
                      
                    <?php endforeach ?>
                     
                  </div>
</div>
</body>
</html>

</body>

</html>
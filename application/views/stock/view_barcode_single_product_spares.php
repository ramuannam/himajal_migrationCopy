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
   /* p:nth-child(odd) {
    margin-top:0.4in
    }

    p:nth-child(even) {
    margin-top:0.8in
    }*/
    .page {
        width: 80cm;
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
    .spare:nth-child(even)
    {
      //page-break-after: always;
    }
    @page {
        size: 0.6in 3.2in;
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
            //page-break-after: always;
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
                    
                      
                  
                    <?php foreach ($spare as $data): ?>
                       <div class="spare" style="height: 1.6in; overflow: hidden; ">
                        <div class="">
                          <div style="height:0.3in; padding-top: 0.1in; padding-left: 0.1in; font-family:calibri; font-size:10px;">
                            <?= $data->spare_code?>
                          </div>
                          <div style="height:1in;  padding-top: 0in;">
                            <p style="transform: rotate(90deg); font-family:calibri; font-size:9px; "><?= $pro->bar_barcode?><br><?= $data->bs_barcode?><br><?= $data->spare_name?></p>
                          </div>
                          

                        </div>
                      </div>
                    <?php endforeach ?>
                     
                  </div>
</div>
</body>
</html>

</body>

</html>
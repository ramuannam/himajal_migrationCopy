<!DOCTYPE html>
<html lang="zxx">
   <head>
      <!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="">
      <meta name="keyword" content="">
      <meta name="author"  content=""/>
      <!-- Page Title -->
      <title>Himajal</title>
      <!-- Main CSS -->       
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/bootstrap/css/bootstrap.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/font-awesome/css/font-awesome.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/flag-icon/flag-icon.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/simple-line-icons/css/simple-line-icons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/ionicons/css/ionicons.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/toastr/toastr.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/apex-chart/apexcharts.css">
      
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/app.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/style.min.css"/>
      <!-- Favicon -->  
      <link rel="icon" href="<?= base_url('')?>assets/images/favicon.ico" type="image/x-icon">

      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
   </head>
   <body>
      <!--================================-->
      <!-- Page Container Start -->
      <!--================================-->
      <div class="page-container">
         <!--================================-->
         <!-- Page Sidebar Start -->
         <!--================================-->
         <div class="page-sidebar">
            <div class="logo">
               <a class="logo-img" href="<?= base_url('stock/index') ?>">    
               <img class="desktop-logo" src="" alt="">
               <img class="small-logo" src="" alt="">
               </a>        
               <i class="ion-ios-close-empty" id="sidebar-toggle-button-close"></i>
            </div>
            <!--================================-->
            <!-- Sidebar Menu Start -->
            <!--================================-->
            <div class="page-sidebar">
            <div class="logo">
               <a class="logo-img" href="<?= base_url('stock/index') ?>">    
               <img class="desktop-logo" src="http://himajal.com/img/logo.png" alt="">
               <img class="small-logo" src="http://himajal.com/img/logo.png" alt="">
               </a>        
               <i class="ion-ios-close-empty" id="sidebar-toggle-button-close"></i>
            </div>
            <!--================================-->
            <!-- Sidebar Menu Start -->
            <!--================================-->
            <div class="page-sidebar-inner">
               <div class="page-sidebar-menu">
                  <ul class="accordion-menu">
                     <li class="">
                        <a href="<?= base_url('stock/index') ?>"><i data-feather="home"></i>
                        <span>Dashboard</span></a>
                     </li>
                     <li class="menu-divider mg-y-20-force"></li>
                     <li class="mg-20-force menu-others">Spare</li>
                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>Stock Spare</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('stock/add_stock_spare') ?>">Add Stock Spare</a></li>
                           <li><a href="<?= base_url('stock/view_added_stock') ?>">View Added Stock</a></li>
                           <li><a href="<?= base_url('stock/view_stock_vendor_wise') ?>">Vendor Wise Stock</a></li>
                           <li><a href="<?= base_url('stock/view_stock_spare_wise') ?>">Spare Wise Stock</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="aperture"></i>
                        <span>View Stock Spare</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('stock/view_remaining_stock_spares') ?>">View Total Spare Stock</a></li>
                           <li><a href="<?= base_url('stock/view_stock_low') ?>">Spares Low In Stock</a></li>
                        </ul>
                     </li>
                     
                     <li class="menu-divider mg-y-20-force"></li>
                     <li class="mg-20-force menu-others">Product</li>
                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span>Manage Product Stock</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('stock/issue_stock') ?>">Issue Stock </a></li>
                           <li><a href="<?= base_url('stock/view_issued_stock') ?>">View Issued Stock</a></li>
                           <li><a href="<?= base_url('stock/add_product_stock') ?>">Add Stock Product</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>View Stock Product</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('stock/product_stock_balance') ?>">Stock Balance</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>View Production</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('stock/view_product_production') ?>">Product Production</a></li>
                        </ul>
                     </li>

                     <li class="menu-divider mg-y-20-force"></li>
                     <li class="mg-20-force menu-others">Barcodes</li>

                     <li class="">
                        <a href=""><i data-feather="codesandbox"></i>
                        <span>Barcode Product</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('stock/create_barcode') ?>">Create Product Barcode</a></li>
                           <li><a href="<?= base_url('stock/view_barcode_product') ?>">View Product Barcode</a></li>
                           <li><a href="<?= base_url('stock/search_barcode') ?>">Search Barcode</a></li>
                           <li><a href="<?= base_url('stock/barcode_produced_after_august') ?>">Barcode Produced After August</a></li>
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="box"></i>
                        <span>Barcode Spare</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('stock/create_barcode_spare') ?>">Create Spare Barcode</a></li>
                           <li><a href="<?= base_url('stock/view_barcode_spare') ?>">View Spare Barcode</a></li>
                           <li><a href="<?= base_url('stock/search_barcode_spare') ?>">Search Barcode Spare</a></li>
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="box"></i>
                        <span>Barcode History</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('stock/history_barcode_product') ?>">Product Barcode</a></li>
                           <li><a href="<?= base_url('stock/history_barcode_spare') ?>">Spare Barcode</a></li>
                        </ul>
                     </li>

                     <li class="menu-divider mg-y-20-force"></li>
                     <li class="mg-20-force menu-others">Vendor</li>

                     <li class="">
                        <a href=""><i data-feather="codesandbox"></i>
                        <span>Manage Vendor</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('stock/add_vendor') ?>">Add Vendor</a></li>
                           <li><a href="<?= base_url('stock/view_vendor') ?>">View Vendor</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>New Customer</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('stock/add_new_customer') ?>">Add New Customer</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('stock/view_my_customer') ?>">View My Customers</a>
                           </li>
                        </ul>
                     </li>

                     <li class="menu-divider mg-y-20-force"></li>
                     
                                          
                     <li>
                        <a href="<?= base_url('Logins/logout')?>"><i data-feather="coffee"></i>
                        <span>Logout</span></a>
                     </li>
                  </ul>
               </div>
            </div>
            <!--/ Sidebar Menu End -->
            <!--================================-->
            <!-- Sidebar Footer Start -->
            <!--================================-->
            <div class="sidebar-footer">                          
               <a class="pull-left" href="<?= base_url('stock/index') ?>" data-toggle="tooltip" data-placement="top" data-original-title="Profile">
               <i data-feather="user" class="ht-15"></i></a>                           
               
               <a class="pull-left" href="<?= base_url('logins/logout') ?>" data-toggle="tooltip" data-placement="top" data-original-title="Sing Out">
               <i data-feather="log-out" class="ht-15"></i></a>
            </div>
            <!--/ Sidebar Footer End -->
         </div>
            <!--/ Sidebar Menu End -->
            <!--================================-->
            <!-- Sidebar Footer Start -->
            <!--================================-->
            
            <!--/ Sidebar Footer End -->
         </div>
         <!--/ Page Sidebar End -->
         <!--================================-->
         <!-- Page Content Start -->
         <!--================================-->
         <div class="page-content">
            <!--================================-->
            <!-- Page Header Start -->
            <!--================================-->
            <div class="page-header">
               <div class="search-form">
                  <form action="#" method="GET">
                     <div class="input-group">
                        <input class="form-control search-input" name="search" placeholder="Type something..." type="text"/>
                        <span class="input-group-btn">
                        <span id="close-search"><i class="ion-ios-close-empty"></i></span>
                        </span>
                     </div>
                  </form>
               </div>
               <!--================================-->
               <!-- Page Header  Start -->
               <!--================================-->
               <nav class="navbar navbar-expand-lg">
                  <ul class="list-inline list-unstyled mg-r-20">
                     <!-- Mobile Toggle and Logo -->
                     <li class="list-inline-item align-text-top"><a class="hidden-md hidden-lg" href="#" id="sidebar-toggle-button"><i class="ion-navicon tx-20"></i></a></li>
                     <!-- PC Toggle and Logo -->
                     <li class="list-inline-item align-text-top"><a class="hidden-xs hidden-sm" href="#" id="collapsed-sidebar-toggle-button"><i class="ion-navicon tx-20"></i></a></li>
                  </ul>
                  <!--================================-->
                  <!-- Mega Menu Start -->
                  <!--================================-->
                  <div class="collapse navbar-collapse">
                     <ul class="navbar-nav mr-auto">
                        <!-- Features -->
                        
                     </ul>
                  </div>
                  <!--/ Mega Menu End-->
                  <!--/ Brand and Logo End -->
                  <!--================================-->
                  <!-- Header Right Start -->
                  <!--================================-->
               </nav>
            </div>





         
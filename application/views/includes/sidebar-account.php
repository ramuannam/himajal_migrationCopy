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
               <a class="logo-img" href="<?= base_url('account/index') ?>">    
               <img class="desktop-logo" src="" alt="">
               <img class="small-logo" src="" alt="">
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
                        <a href="<?= base_url('account/index') ?>"><i data-feather="home"></i>
                        <span>Dashboard</span></a>
                     </li>
                     <!-- <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Categories</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_category') ?>">Add Category</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_subcategory') ?>">Add Subcategory</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_category') ?>">View Category</a>
                            </li> 
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_subcategory') ?>">View Sub Category</a>
                            </li>     
                        </ul>
                     </li> -->
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Spares</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_spares') ?>">Add Spares</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_spares') ?>">View Spares</a>
                            </li> 
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Product</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_product') ?>">Add Product</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_product') ?>">View Product</a>
                            </li>  
                        </ul>
                     </li>
                     <li class="mg-20-force menu-elements">IN OUT</li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Dealer/Distributor/OEM </span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_dealer') ?>">Add Dealer / Dis</a>
                            </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_dealer') ?>">View Dealer</a>
                            </li> 
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_distributor') ?>">View Distributor</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_oem') ?>">View OEM</a>
                            </li>
                        </ul>
                     </li>
                     <!-- <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Ledger </span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_ledger') ?>">Add Ledger</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_ledger_entry_record') ?>">View Ledger Records</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_ledger_of_deal') ?>">View Ledger Deal / Dis / OEM</a>
                           </li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Ledger SP</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_ledger_sp') ?>">Add Ledger</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_ledger_entry_record_sp') ?>">View Ledger Records</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_ledger_of_sp') ?>">View Ledger Service Provider</a>
                           </li>
                        </ul>
                     </li> -->
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>New Customer</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_new_customer') ?>">Add New Customer</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_my_customer') ?>">View My Customers</a>
                           </li>
                           <!-- <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_lead_source') ?>">Add Customers Source </a>
                           </li> -->
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Petty Cash</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_expenses') ?>">Add Expenses</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/view_expense_value') ?>">View Expenses</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/add_expense_type') ?>">Expense Type</a>
                            </li> 
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Product Sales</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('account/product_sales') ?>">Product Sales</a>
                           </li>
                        </ul>
                     </li>
                     <li class="menu-divider mg-y-20-force"></li>
                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>View Service Claims</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('account/view_claims') ?>">New SP Claims</a></li>
                           <li><a href="<?= base_url('account/view_claims_settled') ?>">Settled Claims</a></li>
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Add SP Advance</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('account/add_sp_claims_advance') ?>">Add SP Advance</a></li>
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>View Claims Logs</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('account/view_claims_log') ?>">View Claims Logs</a></li>
                        </ul>
                     </li>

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
               <a class="pull-left" href="page-profile.html" data-toggle="tooltip" data-placement="top" data-original-title="Profile">
               <i data-feather="user" class="ht-15"></i></a>                           
               <a class="pull-left " href="mailbox.html" data-toggle="tooltip" data-placement="top" data-original-title="Mailbox">
               <i data-feather="mail" class="ht-15"></i></a>
               <a class="pull-left" href="page-unlock.html" data-toggle="tooltip" data-placement="top" data-original-title="Lockscreen">
               <i data-feather="lock" class="ht-15"></i></a>
               <a class="pull-left" href="page-singin.html" data-toggle="tooltip" data-placement="top" data-original-title="Sing Out">
               <i data-feather="log-out" class="ht-15"></i></a>
            </div>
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




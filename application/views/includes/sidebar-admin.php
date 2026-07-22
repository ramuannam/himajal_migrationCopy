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
               <a class="logo-img" href="<?= base_url('admin/index') ?>">    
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
                        <a href="<?= base_url('admin/index') ?>"><i data-feather="home"></i>
                        <span>Dashboard</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('admin/dashboard') ?>"><i data-feather="home"></i>
                        <span>YTD Dashboard</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('admin/sale_report_dept') ?>"><i data-feather="home"></i>
                        <span>Sales Report Dept.</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('admin/sale_report_service_provider') ?>"><i data-feather="home"></i>
                        <span>Sales Report Ser. Pro.</span></a>
                     </li>
                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>Manage Target</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/view_target') ?>">View Target</a></li>
                           <li><a href="<?= base_url('admin/view_financial_year_target_whole') ?>">Whole Team Target</a></li>
                           <li><a href="<?= base_url('admin/view_financial_year_target') ?>">Individual Target</a></li>
                           <li><a href="<?= base_url('admin/current_month_bills_total') ?>">Current Month Orders</a>
                           <li><a href="<?= base_url('admin/current_month_bills_total_emp') ?>">Current Month Orders Employees</a>   
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>Manage Zone City State</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/add_zone') ?>">Zone City State</a></li>
                           <li><a href="<?= base_url('admin/view_zone') ?>">View Zone </a></li>
                           <li><a href="<?= base_url('admin/view_state') ?>">View State</a></li>
                           <li><a href="<?= base_url('admin/view_city') ?>">View City</a></li>
                           <li><a href="<?= base_url('admin/view_town') ?>">View Town / District</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Categories</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/add_category') ?>">Add Category</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/add_subcategory') ?>">Add Subcategory</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_category') ?>">View Category</a>
                            </li> 
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_subcategory') ?>">View Sub Category</a>
                            </li>     
                        </ul>
                     </li>
                     <!-- <li>
                        <a href=""><i data-feather="aperture"></i>
                        <span> Customer</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/view_customers') ?>">View Customer</a></li>
                        </ul>
                     </li> -->
                     <!-- <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span> AMC</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/view_amc') ?>">View AMC</a></li>
                        </ul>
                     </li> -->
                     <!-- <li>
                        <a href=""><i data-feather="archive"></i>
                        <span> Product Service</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/month_service') ?>">Product Service</a></li>
                          
                        </ul>
                     </li> -->
                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span> Manage Payments</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/view_payments') ?>">View Payments</a></li>
                          
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Complaints</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('admin/view_customer_complaints') ?>">View Open Complaints</a></li>
                            <li><a href="<?= base_url('admin/view_customer_complaints_closed') ?>">View CLosed Complaints</a></li>
                            <li><a href="<?= base_url('admin/view_customer_complaints_cancelled') ?>">View Cancelled Complaints</a></li> 
                            <li><a href="<?= base_url('admin/view_service_provider_complaints') ?>">View Complaints Service Provider</a></li> 
                            <li><a href="<?= base_url('admin/view_complaint_types') ?>">View Complaints Types</a></li>
                            <li><a href="<?= base_url('admin/view_other_brands') ?>">View Other Brands</a></li> 
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Manage Customers</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('admin/view_customers') ?>">View Customers</a></li>
                           <!-- <li><a href="<?= base_url('admin/view_customer_complaints_closed') ?>">View Closed Complaints</a></li> -->
                        </ul>
                     </li>

                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Manage AMC</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('admin/view_amc') ?>">View AMC</a></li>
                           <li><a href="<?= base_url('admin/amc_plan') ?>">AMC Plans</a></li> 
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="user"></i>
                        <span>Service Provider</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('admin/view_service_provider') ?>">View Service Provider</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Spares</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_spares') ?>">View Spares</a>
                            </li> 
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="file-text"></i>
                        <span>Manage Product</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_product') ?>">View Product</a>
                            </li>  
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span> Dealer/Distributor/OEM </span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_dealer') ?>">View Dealer / Dis / OEM</a>
                            </li> 
                            <!-- <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_distributor') ?>">View Distributor</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_oem') ?>">View OEM</a>
                            </li> -->
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span> Order</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/view_transport_picklist') ?>">View Orders</a></li>
                           <li><a href="<?= base_url('admin/view_transport_cancelled') ?>">Cancelled Orders</a></li>
                           <li><a href="<?= base_url('admin/view_orders_without_barcodes') ?>">Order Without Barcodes</a></li>
                        </ul>
                     </li>

                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Return</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('admin/view_product_return_panel') ?>">View Return</a></li>
                           <li><a href="<?= base_url('admin/view_product_return_single') ?>">Search For Return</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="users"></i>
                        <span>Employees</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/view_employee') ?>">View Employee</a></li>
                        </ul>
                     </li>
                     
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Payments Accounts Wise</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                            <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_payments_account_wise') ?>">Pay. Account Wise</a>
                            </li> 
                        </ul>
                     </li>
                     

                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>Stock Spare</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/view_added_stock') ?>">View Added Stock</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="aperture"></i>
                        <span>View Stock Spare</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/view_remaining_stock_spares') ?>">View Total Spare Stock</a></li>
                           <li><a href="<?= base_url('admin/view_stock_low') ?>">Spares Low In Stock</a></li>
                        </ul>
                     </li>

                      <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>View Stock Product</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('admin/product_stock_balance') ?>">Stock Balance</a></li>
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="codesandbox"></i>
                        <span>Vendor</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('admin/view_vendor') ?>">View Vendor</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Product Sales</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/product_sales') ?>">Product Sales</a>
                           </li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Delivery Transport Charge</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_delivery_tranport_charge') ?>">Delivery Transport Charge</a>
                           </li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Manage Ledger</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_ledger_of_deal') ?>">View Ledger Deal / Dis / OEM</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('admin/view_ledger_of_sp') ?>">View Ledger Service Provider</a>
                           </li>
                        </ul>
                     </li>


                     <li class="menu-divider mg-y-20-force"></li>
                     
                     <li class="mg-20-force menu-others"></li>
                     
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




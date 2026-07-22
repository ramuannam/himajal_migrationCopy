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
               <a class="logo-img" href="<?= base_url('crm/index') ?>">    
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
                        <a href="<?= base_url('crm/index') ?>"><i data-feather="home"></i>
                        <span>Dashboard</span></a>
                     </li>
                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>Manage Zone City State</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('crm/add_zone') ?>">Zone City State</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="aperture"></i>
                        <span>Manage Customer</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('crm/add_customer') ?>">Add Customer</a></li>
                           <li><a href="<?= base_url('crm/view_customers') ?>">View Customer</a></li>
                           <li><a href="<?= base_url('crm/view_customers_convert') ?>">View Customers From Sales</a></li>
                           <li><a href="<?= base_url('crm/select_barcode_range') ?>">Change Range</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>Manage AMC</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('crm/add_amc') ?>">Add AMC</a></li>
                           <li><a href="<?= base_url('crm/view_amc') ?>">View AMC</a></li>
                        </ul>
                     </li>
                     <!-- <li>
                        <a href=""><i data-feather="archive"></i>
                        <span>Manage Product Service</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('crm/month_service') ?>">Product Service</a></li>
                           <li><a href="<?= base_url('crm/eight_month_service') ?>">8 Month Service</a></li>
                        </ul>
                     </li> -->
                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Manage Complaints</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm2/customer_complaints_assign_service_provider') ?>">To Assign Complaints </a></li>
                           <li><a href="<?= base_url('crm2/view_customer_complaints') ?>">Assigned Complaints</a></li>
                           <li><a href="<?= base_url('crm2/view_customer_complaints_open_postponed') ?>">Pending Postponed Complaints</a></li>
                           <li><a href="<?= base_url('crm2/view_customer_complaints_postponed') ?>">All Postponed Complaints</a></li>
                           <!-- <li><a href="<?= base_url('crm2/view_customer_complaints_closed_sp') ?>">Check Closed Complaints </a></li> -->
                           <li><a href="<?= base_url('crm2/view_customer_complaints_closed') ?>">View Closed Complaints</a></li>
                           <li><a href="<?= base_url('crm/complaint_amount') ?>">View Complaints Amount</a></li>
                           <li><a href="<?= base_url('crm/view_service_provider_complaints') ?>">Complaints Of Service Provider</a></li>
                           <li><a href="<?= base_url('crm2/view_customer_complaints_cancelled') ?>">View Customer Complaint Cancelled</a></li>
                           <li><a href="<?= base_url('crm/view_customer_complaints_closed_curr_month') ?>">View Customer Complaint Closed Current Month</a></li>
                           <li><a href="<?= base_url('crm/view_complaints_btw_dates') ?>">View Complaint Btw Dates</a></li>
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Manage Product Services</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <!-- <li><a href="<?= base_url('crm/four_month_service') ?>">4 Month Service</a></li>
                           <li><a href="<?= base_url('crm/eight_month_service') ?>">8 Month Service</a></li> -->
                           <li><a href="<?= base_url('crm/water_purifier_services') ?>">Water Purifier Service</a></li>
                           <li><a href="<?= base_url('crm/water_conditioner_services') ?>">Water Conditioner Service</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>New Customer</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('crm/add_new_customer') ?>">Add New Customer</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('crm/view_my_customer') ?>">View My Customers</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('crm/add_lead_source') ?>">Add Customers Source </a>
                           </li>
                        </ul>
                     </li>


                      <li class="menu-divider mg-y-20-force"></li>
                     <li class="">
                        <a href=""><i data-feather="user"></i>
                        <span>Manage Service Provider</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/add_service_provider') ?>">Add Service Provider</a></li>
                           <li><a href="<?= base_url('crm/view_service_provider') ?>">View Service Provider</a></li>
                        </ul>
                     </li>

                     <!-- <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Approve Service Claims</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/view_claims') ?>">Approve Claims SP</a></li>
                           <li><a href="<?= base_url('crm/view_claims_all_new') ?>">All New Claims</a></li>
                        </ul>
                     </li> -->

                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>View Service Claims</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/view_claims_settled') ?>">Settled Claims SP</a></li>
                           <li><a href="<?= base_url('crm/view_claims_settled_all') ?>">All Settled Claims</a></li>
                        </ul>
                     </li>
                     <!-- <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Add SP Advance</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/add_sp_claims_advance') ?>">Add SP Advance</a></li>
                        </ul>
                     </li> -->

                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>View Claims Logs</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/view_claims_log') ?>">View Claims Logs</a></li>
                        </ul>
                     </li>

                     <!-- <li class="">
                        <a href=""><i data-feather="user"></i>
                        <span>Service Provider Complaint</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/service_provider_complaints') ?>">Service Provider Complaints</a></li>
                        </ul>
                     </li> -->

                     

                     <li class="menu-divider mg-y-20-force"></li>
                     <li class="">
                        <a href=""><i data-feather="box"></i>
                        <span>Barcode History</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/history_barcode_product') ?>">Product Barcode</a></li>
                           <li><a href="<?= base_url('crm/history_barcode_spare') ?>">Spare Barcode</a></li>
                        </ul>
                     </li>
                     <li class="menu-divider mg-y-20-force"></li>
                     <li class="">
                        <a href=""><i data-feather="box"></i>
                        <span>Coupon Code </span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/add_coupon') ?>">Add Coupon</a></li>
                           <li><a href="<?= base_url('crm/view_coupon') ?>">View Coupon </a></li>
                        </ul>
                     </li>
                     <!-- <li>
                        <a href="<?= base_url('dispatch/check_barcode_is_billed') ?>"><i data-feather="life-buoy"></i>
                        <span>Barcode Status</span></a>
                     </li> -->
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

            




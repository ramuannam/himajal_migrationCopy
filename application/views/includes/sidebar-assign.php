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
               <a class="logo-img" href="<?= base_url('cre/index') ?>">    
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
                        <a href="<?= base_url('assign/index') ?>"><i data-feather="home"></i>
                        <span>Dashboard</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('assign/lead_status_cre') ?>"><i data-feather="home"></i>
                        <span>Lead Status CRE</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('assign/lead_dashboard') ?>"><i data-feather="home"></i>
                        <span>Dashboard EMP</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('assign/state_sales_dashboard') ?>"><i data-feather="map-pin"></i>
                        <span>State-wise Sales Dashboard</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('assign/lead_dashboard_campaign') ?>"><i data-feather="home"></i>
                        <span>Dashboard Campaign</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('assign/lead_dashboard_close_reason') ?>"><i data-feather="home"></i>
                        <span>Dashboard Close Reason</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('assign/lead_dashboard_demo') ?>"><i data-feather="home"></i>
                        <span>Dashboard Demo Person Wise</span></a>
                     </li>
                     <li class="">
                        <a href="<?= base_url('assign/lead_dashboard_demo_cre') ?>"><i data-feather="home"></i>
                        <span>Dashboard Demo Telecaller Wise </span></a>
                     </li>
                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>Manage Leads</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('assign/demo_leads') ?>">To Assign</a></li>
                           <li><a href="<?= base_url('assign/assigned') ?>">Assigned</a></li>
                           <li><a href="<?= base_url('assign/pending') ?>">Pending</a></li>
                           <li><a href="<?= base_url('assign/postponed') ?>">Pending Postponed</a></li>
                           <li><a href="<?= base_url('assign/all_postponed') ?>">All Postponed</a></li>
                           <li><a href="<?= base_url('assign/complete') ?>">Complete</a></li>
                           <li><a href="<?= base_url('assign/emp_wise') ?>">Emp. Wise</a></li>
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="user"></i>
                        <span>Upload_leads</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('assign/upload_leads') ?>">Upload Leads Meta</a></li>
                           <li><a href="<?= base_url('assign/upload_leads_ivr') ?>">Upload Leads IVR</a></li>
                           <li><a href="<?= base_url('assign/view_uploaded_leads') ?>">Assign CRE</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span>Lead Source</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('assign/add_lead_source') ?>">Add Lead Source</a></li>
                           <li><a href="<?= base_url('assign/view_lead_source') ?>">View Lead Source</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span>Closed Reason</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('assign/add_close_reason') ?>">Add Reason</a></li>
                           <li><a href="<?= base_url('assign/view_close_reason') ?>">View Reason</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span>Manage Claim</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('assign/view_pending_claims') ?>">View Pending Claims</a></li>
                           <li><a href="<?= base_url('assign/view_approved_claims') ?>">View Approved Claims</a></li>
						   <li><a href="<?= base_url('assign/field_executive_ledger') ?>">Ledger of Field Executive</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href="<?= base_url('assign/add_field_executive_advance') ?>"><i data-feather="dollar-sign"></i>
                        <span>Add Field Executive Advance</span></a>
                     </li>
                     
                     

                     <!--  -->

                     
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

            




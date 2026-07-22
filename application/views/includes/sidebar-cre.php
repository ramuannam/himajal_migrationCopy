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
                        <a href="<?= base_url('cre/index') ?>"><i data-feather="home"></i>
                        <span>Dashboard</span></a>
                     </li>
                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span>New Assigned Leads</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('cre/my_leads_uploaded_not_accepted') ?>">New Leads</a></li>
                           <li><a href="<?= base_url('cre/my_leads_uploaded_accepted') ?>">Accepted Leads</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>Manage Leads</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('cre/add_lead') ?>">Add Lead</a></li>
                           <li><a href="<?= base_url('cre/my_leads') ?>">View Lead</a></li>
                           <li><a href="<?= base_url('cre/demo_requested') ?>">Demo Requested</a></li>
                           <li><a href="<?= base_url('cre/demo_completed') ?>">Demo Completed</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>Demo Status</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('cre/pending_demo') ?>">Pending Demo</a></li>
                           <li><a href="<?= base_url('cre/completed_demo') ?>">Completed Demo</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="aperture"></i>
                        <span>Manage Lead Follow Up</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('cre/today_follow') ?>">View Today Follow Up</a></li>
                           <li><a href="<?= base_url('cre/tomm_follow') ?>">View Tomm Follow Up</a></li>
                           <li><a href="<?= base_url('cre/pending_follow') ?>">View Missed Follow Up</a></li>
                           <li><a href="<?= base_url('cre/all_follow') ?>">View Future Follow Up</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>Create Order</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <!-- <li><a href="<?= base_url('cre/add_transport') ?>">Add Order</a></li> -->
                           <li><a href="<?= base_url('cre/view_transport') ?>">View Order</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>Order B/W Dates</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('cre/view_transport_between_dates') ?>">View Order</a></li>
                        </ul>
                     </li>
                     
                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span>Manage Claims</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('cre/add_claim') ?>">Add Claim</a></li>
                           <li><a href="<?= base_url('cre/view_claim') ?>">View Claim</a></li>
                        </ul>
                     </li>
                     
                     

                     <!-- <li class="">
                        <a href=""><i data-feather="user"></i>
                        <span>Service Provider Complaint</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('crm/service_provider_complaints') ?>">Service Provider Complaints</a></li>
                        </ul>
                     </li> -->

                     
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

            




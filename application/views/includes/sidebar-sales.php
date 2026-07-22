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
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/datatables/jquery.dataTables.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/plugins/datatables/extensions/dataTables.jqueryui.min.css">
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/app.min.css"/>
      <link type="text/css" rel="stylesheet" href="<?= base_url('')?>assets/css/style.min.css"/>
      <!-- Favicon -->  
      <link rel="icon" href="<?= base_url('')?>assets/images/favicon.ico" type="image/x-icon">
      <script type="text/javascript">    
function changetextbox() {  
if (document.getElementById("bill_to").value === "1")  
{      
  document.getElementById("dist").disabled = '';
  /*document.getElementById("service").disabled = 'true';*/
  document.getElementById("consignee").disabled = 'true';
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true'; 
  document.getElementById("state").disabled = 'true';  
/*} else if (document.getElementById("bill_to").value === "2") {  
  document.getElementById("dist").disabled = 'true';
  document.getElementById("service").disabled = '';
  document.getElementById("consignee").disabled = 'true'; 
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true';
  document.getElementById("state").disabled = 'true'; */
} else if (document.getElementById("bill_to").value === "3") {  
  document.getElementById("dist").disabled = 'true';
  /*document.getElementById("service").disabled = 'true';*/
  document.getElementById("consignee").disabled = ''; 
  document.getElementById("mobile").disabled = '';
  document.getElementById("address").disabled = '';
  document.getElementById("pincode").disabled = '';
  document.getElementById("state").disabled = ''; 
} else {
  document.getElementById("dist").disabled = 'true';
  /*document.getElementById("service").disabled = 'true';*/
  document.getElementById("consignee").disabled = 'true'; 
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true';
  document.getElementById("state").disabled = 'true'; 
}  
} 
</script>

<script type="text/javascript">    
function changetextbox1() {  
if (document.getElementById("bill_to1").value === "2") {  
  /*document.getElementById("dist").disabled = 'true';*/
  document.getElementById("service").disabled = '';
  document.getElementById("consignee").disabled = 'true'; 
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true';
  document.getElementById("state").disabled = 'true'; 
} else if (document.getElementById("bill_to1").value === "3") {  
  document.getElementById("service").disabled = 'true';
  document.getElementById("consignee").disabled = ''; 
  document.getElementById("mobile").disabled = '';
  document.getElementById("address").disabled = '';
  document.getElementById("pincode").disabled = '';
  document.getElementById("state").disabled = ''; 
} else {
  /*document.getElementById("dist").disabled = 'true';*/
  document.getElementById("service").disabled = 'true';
  document.getElementById("consignee").disabled = 'true'; 
  document.getElementById("mobile").disabled = 'true';
  document.getElementById("address").disabled = 'true';
  document.getElementById("pincode").disabled = 'true';
  document.getElementById("state").disabled = 'true'; 
}  
} 
</script>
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
               <a class="logo-img" href="<?= base_url('sales/index') ?>">    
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
                        <a href="<?= base_url('sales/index') ?>"><i data-feather="home"></i>
                        <span>Dashboard</span></a>
                     </li>
                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>Create Order</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('sales/add_transport') ?>">Add Order</a></li>
                           <li><a href="<?= base_url('sales/view_transport') ?>">View Order</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>Order B/W Dates</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('sales/view_transport_between_dates') ?>">View Order</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>New Customer</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('sales/add_new_customer') ?>">Add New Customer</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('sales/view_my_customer') ?>">View My Customers</a>
                           </li>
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
               <a class="pull-left" href="<?= base_url('sales/index') ?>" data-toggle="tooltip" data-placement="top" data-original-title="Profile">
               <i data-feather="user" class="ht-15"></i></a>                           
               
               <a class="pull-left" href="<?= base_url('logins/logout') ?>" data-toggle="tooltip" data-placement="top" data-original-title="Sing Out">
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




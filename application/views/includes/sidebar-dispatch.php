<div class="page-sidebar">
            <div class="logo">
               <a class="logo-img" href="<?= base_url('dispatch/index') ?>">		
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
                        <a href="<?= base_url('dispatch/index') ?>"><i data-feather="home"></i>
                        <span>Dashboard</span></a>
                     </li>
                     <li>
                        <a href=""><i data-feather="grid"></i>
                        <span>Stock Product</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('dispatch/total_product_stock') ?>">Stock Balance</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="aperture"></i>
                        <span>Manage Transporter</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('dispatch/add_transporter') ?>">Add Transporter</a></li>
                           <li><a href="<?= base_url('dispatch/view_transporter') ?>">View Transporter</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="codesandbox"></i>
                        <span>Manage Delivery Agent</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('dispatch/add_delivery_agent') ?>">Add Delivery Agent</a></li>
                           <li><a href="<?= base_url('dispatch/view_delivery_agent') ?>">View Delivery Agent</a></li>
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>Create Order</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('dispatch/add_transport') ?>">Add Order</a></li>
                           <li><a href="<?= base_url('dispatch/view_transport') ?>">View My Order</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="archive"></i>
                        <span>Manage Order</span><span class="badge badge-warning ft-right"><?= $order_count ?></span></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('dispatch/view_transport_picklist') ?>">View Orders</a></li>
                           <li><a href="<?= base_url('dispatch/view_transport_cancelled') ?>">Cancelled Orders</a></li>
                           <li><a href="<?= base_url('dispatch/search_transport') ?>">Search Order</a></li>
                        </ul>
                     </li>
                     <li class="">
                        <a href=""><i data-feather="home"></i>
                        <span>Manage Return</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu" style="display: block;">
                           <li><a href="<?= base_url('dispatch/view_transport_return_records') ?>">View Return</a></li> 
                           <li><a href="<?= base_url('dispatch/view_product_return_single') ?>">Search For Return</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="book-open"></i>
                        <span>Order B/W Dates</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li><a href="<?= base_url('dispatch/view_transport_between_dates') ?>">View Order</a></li>
                        </ul>
                     </li>
                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>New Customer</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('dispatch/add_new_customer') ?>">Add New Customer</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('dispatch/view_my_customer') ?>">View My Customers</a>
                           </li>
                           <!-- <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('dispatch/add_lead_source') ?>">Add Customers Source </a>
                           </li> -->
                        </ul>
                     </li>

                     <li>
                        <a href=""><i data-feather="mail"></i>
                        <span>Delivery Transport Charge</span><i class="accordion-icon fa fa-angle-left"></i></a>
                        <ul class="sub-menu">
                           <li class="nav-item">
                              <a class="nav-link" href="<?= base_url('dispatch/view_delivery_tranport_charge') ?>">Delivery Transport Charge</a>
                           </li>
                        </ul>
                     </li>

                     <li class="menu-divider mg-y-20-force"></li>
                     
                     <li class="mg-20-force menu-others"></li>
                     <li>
                        <a href="<?= base_url('dispatch/check_barcode_is_billed') ?>"><i data-feather="life-buoy"></i>
                        <span>Barcode Status</span></a>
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
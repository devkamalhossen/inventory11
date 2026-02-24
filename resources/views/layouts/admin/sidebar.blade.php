<div class="app-sidebar-menu">
   <div class="h-100" data-simplebar>
      <!--- Sidemenu -->
      <div id="sidebar-menu">
         <div class="logo-box">
            <a href="{{ route('dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="">
            </a>
         </div>
         <ul id="side-menu">
            <li class="menu-title">Menu</li>
            <li>
               <a href="{{ route('dashboard') }}">
               <i data-feather="home"></i>
               <span> Dashboard </span>
               </a>
            </li>
            <li class="menu-title">Pages</li>
            <li>
               <a href="#sidebarAuth" data-bs-toggle="collapse">
               <i data-feather="globe"></i>
               <span> Products </span>
               <span class="menu-arrow"></span>
               </a>
               <div class="collapse" id="sidebarAuth">
                  <ul class="nav-second-level">
                     <li>
                        <a href="{{ route('list_product') }}" class="tp-link">Products</a>
                     </li>
                     <li>
                        <a href="{{ route('view_category') }}" class="tp-link">Product Category</a>
                     </li>
                     <li>
                        <a href="{{ route('view_brand') }}" class="tp-link">Brand</a>
                     </li>
                  </ul>
               </div>
            </li>
            <li>
               <a href="#sidebarError" data-bs-toggle="collapse">
               <i data-feather="alert-octagon"></i>
               <span> Parchases </span>
               <span class="menu-arrow"></span>
               </a>
               <div class="collapse" id="sidebarError">
                  <ul class="nav-second-level">
                     <li>
                        <a href="{{ route('view_purchase') }}" class="tp-link">Parchases</a>
                     </li>
                     <li>
                        <a href="{{ route('view_purchase_return') }}" class="tp-link">Parchase Return</a>
                     </li>
                  </ul>
               </div>
            </li>
            <li>
               <a href="#sidebarExpages" data-bs-toggle="collapse">
               <i data-feather="file-text"></i>
               <span> Sales </span>
               <span class="menu-arrow"></span>
               </a>
               <div class="collapse" id="sidebarExpages">
                  <ul class="nav-second-level">
                     <li>
                        <a href="{{ route('view_sale') }}" class="tp-link">Sales</a>
                     </li>
                     <li>
                        <a href="{{ route('view_sale_return') }}" class="tp-link">Sale Return</a>
                     </li>
                  </ul>
               </div>
            </li>
            <li>
               <a href="#sidebarBaseui" data-bs-toggle="collapse">
               <i data-feather="package"></i>
               <span> Transfers </span>
               <span class="menu-arrow"></span>
               </a>
               <div class="collapse" id="sidebarBaseui">
                  <ul class="nav-second-level">
                     <li>
                        <a href="{{ route('view_transfer') }}" class="tp-link">Transfers</a>
                     </li>
                  </ul>
               </div>
            </li>
            <li>
               <a href="#sidebarAdvancedUI" data-bs-toggle="collapse">
               <i data-feather="cpu"></i>
               <span> Peoples </span>
               <span class="menu-arrow"></span>
               </a>
               <div class="collapse" id="sidebarAdvancedUI">
                  <ul class="nav-second-level">
                     <li>
                        <a href="{{ route('view_supplier') }}" class="tp-link">Suppliers</a>
                     </li>
                     <li>
                        <a href="{{ route('view_customer') }}" class="tp-link">Customers</a>
                     </li>
                  </ul>
               </div>
            </li>
            <li>
               <a href="{{ route('view_warehouse') }}">
               <i data-feather="home"></i>
               <span> Warehouse </span>
               </a>
            </li>
            <li>
               <a href="#due" data-bs-toggle="collapse">
               <i data-feather="briefcase"></i>
               <span> Due </span>
               <span class="menu-arrow"></span>
               </a>
               <div class="collapse" id="due">
                  <ul class="nav-second-level">
                     <li>
                        <a href="{{ route('view_due') }}" class="tp-link">Due List</a>
                     </li>
                  </ul>
               </div>
            </li>
            <li>
               <a href="#sidebarForms" data-bs-toggle="collapse">
               <i data-feather="briefcase"></i>
               <span> Reports </span>
               <span class="menu-arrow"></span>
               </a>
               <div class="collapse" id="sidebarForms">
                  <ul class="nav-second-level">
                     <li>
                        <a href="{{ route('view_report') }}" class="tp-link">Reports</a>
                     </li>
                  </ul>
               </div>
            </li>
         </ul>
      </div>
      <!-- End Sidebar -->
      <div class="clearfix"></div>
   </div>
</div>
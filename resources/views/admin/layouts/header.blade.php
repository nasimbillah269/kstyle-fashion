@php
    $kadPending = App\Models\Order::where('order_status', 'pending')->count();
@endphp
 <!-- BEGIN: Header-->
 <nav class="header-navbar navbar-expand-lg navbar navbar-with-menu fixed-top navbar-semi-dark navbar-shadow kad-topbar">
   <div class="navbar-wrapper">
     <div class="navbar-header">
       <ul class="nav navbar-nav flex-row">
         <li class="nav-item mobile-menu d-lg-none mr-auto">
           <a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="fas fa-bars"></i></a>
         </li>
         <li class="nav-item mr-auto">
           <a class="navbar-brand kad-brand" href="{{ route('admin.dashboard') }}">
             <img class="brand-logo" src="{{ asset(general()->favicon()) }}" alt="{{ general()->title }}" />
             <span class="brand-text">
               <span class="kad-brand-name">{{ general()->title }}</span>
               <span class="kad-brand-sub">Admin Panel</span>
             </span>
           </a>
         </li>
         <li class="nav-item d-none d-lg-block nav-toggle">
           <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="fas fa-bars"></i></a>
         </li>
       </ul>
     </div>
     <div class="navbar-container content">
       <div class="collapse navbar-collapse" id="navbar-mobile">
         <ul class="nav navbar-nav mr-auto float-left kad-top-left">
           <li class="nav-item d-none d-md-block">
             <a class="nav-link nav-link-expand kad-top-icon" href="#" title="Fullscreen"><i class="fas fa-expand"></i></a>
           </li>
           <li class="nav-item d-none d-md-block">
             <a href="{{ route('admin.orders') }}" class="nav-link kad-top-pill">
               <i class="fa fa-bag-shopping"></i> Customer Orders
               @if($kadPending)<span class="kad-top-badge">{{ $kadPending }}</span>@endif
             </a>
           </li>
           <li class="nav-item d-none d-md-block">
             <a href="{{ route('admin.productsCreate') }}" class="nav-link kad-top-link"><i class="fa fa-plus"></i> Add Product</a>
           </li>
         </ul>
         <ul class="nav navbar-nav float-right kad-top-right">
           <li class="nav-item d-none d-md-block">
             <a href="{{ route('index') }}" target="_blank" class="nav-link kad-top-link"><i class="fa fa-store"></i> View Store</a>
           </li>
           <li class="dropdown dropdown-user nav-item">
             <a class="dropdown-toggle nav-link dropdown-user-link kad-user" href="javascript:void(0)" data-toggle="dropdown">
               <div class="avatar avatar-online">
                 <img src="{{ asset(Auth::user()->image()) }}" alt="avatar" /><i></i>
               </div>
               <span class="kad-user-meta">
                 <span class="user-name">{{ Str::limit(Auth::user()->name, 15) }}</span>
                 <span class="kad-user-role">Administrator</span>
               </span>
             </a>
             <div class="dropdown-menu dropdown-menu-right kad-user-menu">
               <div class="kad-user-head">
                 <img src="{{ asset(Auth::user()->image()) }}" alt="" />
                 <div>
                   <strong>{{ Str::limit(Auth::user()->name, 22) }}</strong>
                   <small>{{ Str::limit(Auth::user()->email, 26) }}</small>
                 </div>
               </div>
               <a class="dropdown-item" href="{{ route('admin.myProfile') }}"><i class="fa fa-user"></i> My Profile</a>
               <a class="dropdown-item" href="{{ route('customer.dashboard') }}"><i class="fas fa-th-large"></i> Customer Dashboard</a>
               <a class="dropdown-item" href="{{ route('index') }}" target="_blank"><i class="fa fa-store"></i> View Store</a>
               <div class="dropdown-divider"></div>
               <a class="dropdown-item kad-logout" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                 <i class="fas fa-power-off"></i> Logout
               </a>
               <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                 @csrf
               </form>
             </div>
           </li>
         </ul>
       </div>
     </div>
   </div>
 </nav>
 <!-- END: Header-->

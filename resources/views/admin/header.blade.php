<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>FAS INNOVATION ADMIN PAGE</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

       <!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="adminhome">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-rocket"></i>
        </div>
        <div class="sidebar-brand-text mx-3">FAS INNOVATION</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

  <!-- Website Sections -->
<li class="nav-item">
  <a class="nav-link collapsed d-flex align-items-center"
     href="#" data-toggle="collapse" data-target="#collapseWebsiteSections"
     aria-expanded="false" aria-controls="collapseWebsiteSections">
    <i class="fas fa-fw fa-layer-group mr-2"></i>
    <span class="flex-grow-1">Website Sections</span>
  </a>

  <div id="collapseWebsiteSections" class="collapse" data-parent="#accordionSidebar">
    <div class="bg-white py-2 collapse-inner rounded shadow-sm">
      <h6 class="collapse-header text-uppercase text-muted small">Manage Content</h6>

      <!-- Important First -->
      {{-- <a class="collapse-item d-flex align-items-center" href="/admin/main-container">
        <i class="fas fa-fw fa-home text-primary mr-2"></i>
        <span>Main / Hero</span>
      </a> --}}

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.servies.index') }}">
        <i class="fas fa-fw fa-table text-info mr-2"></i>
        <span>Services (Cards)</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.why-us.index') }}">
        <i class="fas fa-fw fa-list-ul text-success mr-2"></i>
        <span>Why Us</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.pricing.index') }}">
        <i class="fas fa-fw fa-tags text-danger mr-2"></i>
        <span>Pricing</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.statistics.index') }}">
        <i class="fas fa-fw fa-chart-line text-primary mr-2"></i>
        <span>Counters / Stats</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.team.index') }}">
        <i class="fas fa-fw fa-users text-secondary mr-2"></i>
        <span>Our Team</span>
      </a>

      <!-- Secondary Below -->
      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.PortfolioCategory.index') }}">
        <i class="fas fa-fw fa-list-alt text-warning mr-2"></i>
        <span>Portfolio Category</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.PortfolioItem.index') }}">
        <i class="fas fa-fw fa-images text-warning mr-2"></i>
        <span>Portfolio Items</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.faqs.index') }}">
        <i class="fas fa-fw fa-question-circle text-secondary mr-2"></i>
        <span>FAQ</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.contact.index') }}">
        <i class="fas fa-fw fa-bolt text-warning mr-2"></i>
        <span>Build / CTA</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.blogs.index') }}">
        <i class="fas fa-fw fa-newspaper text-dark mr-2"></i>
        <span>Blog</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.Newsletter.index') }}">
        <i class="fas fa-fw fa-paper-plane text-info mr-2"></i>
        <span>Newsletter</span>
      </a>

      <a class="collapse-item d-flex align-items-center" href="{{ route('admin.footer.index') }}">
    <i class="fas fa-fw fa-shoe-prints text-success mr-2"></i>
    <span>Footer</span>
</a>

    </div>
  </div>
</li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

               <!-- resources/views/layouts/topbar.blade.php -->

<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- User Info -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>

    </ul>
</nav>

                <!-- End of Topbar -->
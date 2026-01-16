<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Admin Panel')</title>
  <link rel="icon" type="image/png" href="{{ asset('images/basecamp.png') }}">

  {{-- AdminLTE look --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Roboto', sans-serif; color: #111827; }
    .main-sidebar { background: #bddaff; border-right: none; color: #000000; }
    .sidebar { background: #bddaff; color: #000000; }
    .sidebar-header { background: #bddaff; padding: 16px; border-bottom: 1px solid #9fc8ff; }
    .sidebar-header img { width: 42px; height: 42px; object-fit: cover; }
    .sidebar-header .user-name { font-weight: 700; color: #000000; }
    .main-sidebar .nav-link,
    .main-sidebar .nav-link p,
    .main-sidebar .nav-link .nav-icon { color: #000000 !important; }
    .nav-sidebar .nav-link { font-weight: 700; border-radius: 10px; margin: 6px 8px; transition: background-color .2s ease, color .2s ease; border: 1px solid #000000; }
    .nav-sidebar .nav-link:hover { background: #9fc8ff; color: #000000 !important; }
    .nav-sidebar .nav-link.active { background: #9fc8ff; color: #000000 !important; }
    .nav-sidebar .nav-link.active .nav-icon { color: #000000 !important; }
    .card { border: 1px solid #000000 !important; }
    .card-header { border-bottom: 1px solid #000000 !important; }
    .table { border: 1px solid #000000 !important; }
    .table th, .table td { border: 1px solid #000000 !important; }
    .small-box { border: 1px solid #000000 !important; }
    .info-box { border: 1px solid #000000 !important; }
    .callout { border: 1px solid #000000 !important; }
    .content-wrapper { background: #fdfefe; min-height: 100vh; }
    .main-header.navbar { background: #ffffff !important; color: #111827 !important; border-bottom: 1px solid #e5e7eb; }
    .main-header .nav-link { color: #111827 !important; }
    .elevation-2 { box-shadow: 0 .5rem 1rem rgba(0,0,0,.06)!important; }
    .card { color: #111827; border: none; }
  </style>
  @stack('head')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  {{-- Navbar --}}
  <nav class="main-header navbar navbar-expand navbar-dark" style="background:#ffffff; color:#111827;">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <span class="nav-link text-dark fw-semibold">@yield('title','Admin')</span>
      </li>
    </ul>

  </nav>

  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
  </form>

  {{-- Sidebar --}}
  <aside class="main-sidebar elevation-2">
    <div class="sidebar-header d-flex align-items-center gap-3">
      <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
        <img src="{{ asset('images/basecamp.png') }}" alt="Logo" class="img-circle elevation-2">
      </a>
      <div class="d-flex flex-column">
        <span class="user-name">Admin</span>
      </div>
    </div>

    <div class="sidebar">

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.kuota.index') }}" class="nav-link {{ request()->routeIs('admin.kuota.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-chart-line"></i>
              <p>Kuota Pendakian</p>
            </a>
          </li>
          <li class="nav-item has-treeview {{ request()->routeIs('admin.pendaki.*') || request()->routeIs('admin.blacklist.*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.pendaki.*') || request()->routeIs('admin.blacklist.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Pendaki
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.pendaki.index', ['status' => 'pending']) }}"
                   class="nav-link {{ request()->routeIs('admin.pendaki.*') && request('status','pending') === 'pending' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pendaftar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.pendaki.index', ['status' => 'verified']) }}"
                   class="nav-link {{ request()->routeIs('admin.pendaki.*') && request('status') === 'verified' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pendaki Terverifikasi</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.blacklist.index') }}" class="nav-link {{ request()->routeIs('admin.blacklist.*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Blacklist Pendaki</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview {{ (request()->routeIs('admin.reservasi.*') && !request()->routeIs('admin.reservasi.history*')) || request()->routeIs('admin.reservasi.history*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{ (request()->routeIs('admin.reservasi.*') && !request()->routeIs('admin.reservasi.history*')) || request()->routeIs('admin.reservasi.history*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-mountain"></i>
              <p>
                Pendakian
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('admin.reservasi.index') }}" class="nav-link {{ (request()->routeIs('admin.reservasi.*') && !request()->routeIs('admin.reservasi.history*')) ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Registrasi Masuk</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('admin.reservasi.history') }}" class="nav-link {{ request()->routeIs('admin.reservasi.history*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Riwayat Pendakian</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.berita.index') }}" class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-newspaper"></i>
              <p>Berita</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.admins.index') }}" class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user-shield"></i>
              <p>Kelola Admin</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('logout') }}" class="nav-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  {{-- Content Wrapper --}}
  <div class="content-wrapper">
    <section class="content pt-3">
      <div class="container-fluid">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @yield('content')
      </div>
    </section>
  </div>

  <footer class="main-footer text-sm">
    <div class="float-end d-none d-sm-inline">Sistem Pendakian</div>
    <strong>&copy; {{ date('Y') }} Basecamp Dipajaya.</strong> All rights reserved.
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>

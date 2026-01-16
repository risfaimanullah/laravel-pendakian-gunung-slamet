<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-light fixed-top py-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center text-success me-2" href="{{ url('/') }}">
      <img src="{{ asset('images/basecamp.png') }}" alt="Logo" width="42" height="42" class="me-1 rounded-circle border border-success border-opacity-25">
      <img src="{{ asset('images/perhutani.png') }}" alt="Perhutani" width="44" height="44" class="me-1">
      <img src="{{ asset('images/rescue.jpg') }}" alt="Rescue" width="44" height="44" class="me-1 rounded-circle">
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon" style="filter: invert(36%) sepia(12%) saturate(1232%) hue-rotate(99deg) brightness(94%) contrast(86%);"></span>
    </button>

    <div class="collapse navbar-collapse align-items-center" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center gap-2 me-lg-auto">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle {{ request()->routeIs('panduan.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
            Panduan
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item {{ request()->routeIs('panduan.reservasi') ? 'active' : '' }}" href="{{ route('panduan.reservasi') }}">Panduan Pendakian</a></li>
            <li><a class="dropdown-item {{ request()->routeIs('panduan.registrasi') ? 'active' : '' }}" href="{{ route('panduan.registrasi') }}">Panduan Registrasi Akun</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle {{ request()->routeIs('berita.*') || request()->routeIs('kuota.*') || request()->routeIs('blacklist.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
            Informasi Pendakian
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Berita Pendakian</a></li>
            <li><a class="dropdown-item {{ request()->routeIs('kuota.*') ? 'active' : '' }}" href="{{ route('kuota.index') }}">Kuota Pendakian</a></li>
            <li><a class="dropdown-item {{ request()->routeIs('blacklist.*') ? 'active' : '' }}" href="{{ route('blacklist.index') }}">Blacklist Pendaki</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle {{ request()->routeIs('peraturan.*') || request()->routeIs('peta.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
            SOP
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item {{ request()->routeIs('peraturan.*') ? 'active' : '' }}" href="{{ route('peraturan.tatatertib') }}">Peraturan Pendakian</a></li>
            <li><a class="dropdown-item {{ request()->routeIs('peta.*') ? 'active' : '' }}" href="{{ route('peta.pendakian') }}">Peta Pendakian</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="#footer">About Us</a></li>
      </ul>

      <ul class="navbar-nav align-items-lg-center gap-2">
        @guest
          <li class="nav-item">
            <a class="btn btn-sm btn-outline-ghost px-3 me-2" href="{{ route('login') }}">Login</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-sm btn-outline-ghost px-3" href="{{ route('register') }}">Daftar</a>
          </li>
        @else
          @php
            $user = Auth::user();
            $pendaki = $user->pendaki;
            $statusBadge = 'secondary';
            $statusText = 'Akun';
            $isBlacklisted = false;
            if ($user->role === 'admin' && !$pendaki) {
                $statusBadge = 'dark';
                $statusText = 'Admin';
            } elseif ($pendaki) {
                $isBlacklisted = $pendaki->isBlacklistActive();
                $statusBadge = (int) $pendaki->is_verified === 1 ? 'success' : 'warning';
                $statusText = $isBlacklisted ? 'Blacklist' : ((int) $pendaki->is_verified === 1 ? 'Verified' : 'Menunggu');
            }
          @endphp
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 fw-semibold text-dark" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              <span class="d-none d-lg-inline">{{ $pendaki->nama_lengkap ?? $user->username }}</span>
              <span class="badge bg-{{ $statusBadge }}">{{ $statusText }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
              @if($user->role === 'admin')
                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-kanban me-2"></i>Dashboard Admin</a></li>
                <li><a class="dropdown-item" href="{{ route('landing') }}">Halaman Utama</a></li>
              @else
                <li><a class="dropdown-item" href="{{ route('profil.show') }}">Profil Pendaki</a></li>
                <li><a class="dropdown-item" href="{{ route('reservasi.index') }}">Riwayat Pendakian</a></li>
                <li><a class="dropdown-item {{ ($pendaki->is_verified ?? 0) && !$isBlacklisted ? '' : 'disabled' }}" href="{{ route('reservasi.create') }}">Form Pendakian</a></li>
              @endif
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button class="dropdown-item" type="submit">Logout</button>
                </form>
              </li>
            </ul>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo text-primary">
        <i class="bx bx-coffee fs-2"></i>
      </span>
      <span class="app-brand-text demo menu-text fw-bold ms-2 text-capitalize">KopiKita</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <li class="menu-item {{ request()->is('/') ? 'active' : '' }}">
      <a href="{{ route('dashboard') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div class="text-truncate">Dashboard</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Operasional Kafe</span>
    </li>

    <li class="menu-item {{ request()->is('outlets*') ? 'active' : '' }}">
      <a href="{{ route('outlets.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-store"></i>
        <div class="text-truncate">Cabang Outlet</div>
      </a>
    </li>

    <li class="menu-item {{ request()->is('suppliers*') ? 'active' : '' }}">
      <a href="{{ route('suppliers.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-package"></i>
        <div class="text-truncate">Pemasok Bahan</div>
      </a>
    </li>

    <li class="menu-item {{ request()->is('menus*') ? 'active' : '' }}">
      <a href="{{ route('menus.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-food-menu"></i>
        <div class="text-truncate">Daftar Menu</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Sistem &amp; Akses</span>
    </li>

    <li class="menu-item {{ request()->is('users*') ? 'active' : '' }}">
      <a href="{{ route('users.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-user"></i>
        <div class="text-truncate">Manajemen Pengguna</div>
      </a>
    </li>
  </ul>
</aside>

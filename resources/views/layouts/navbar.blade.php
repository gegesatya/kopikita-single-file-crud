<nav
  class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
  id="layout-navbar">
  <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
    <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
      <i class="bx bx-menu bx-sm"></i>
    </a>
  </div>

  <div class="navbar-nav-right d-flex align-items-center justify-content-between w-100" id="navbar-collapse">
    <span class="fw-medium text-muted d-none d-sm-inline">Praktikum Single-File CRUD — Sneat &amp; Blade Components</span>

    <ul class="navbar-nav flex-row align-items-center ms-auto">
      <li class="nav-item navbar-dropdown dropdown-user dropdown">
        <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
          <div class="avatar avatar-online">
            <img src="{{ asset('assets/img/avatars/1.png') }}" alt="Avatar" class="w-px-40 h-auto rounded-circle" />
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item" href="{{ route('users.index', ['edit' => Auth::id()]) }}">
              <div class="d-flex">
                <div class="flex-shrink-0 me-3">
                  <div class="avatar avatar-online">
                    <img src="{{ asset('assets/img/avatars/1.png') }}" alt="Avatar" class="w-px-40 h-auto rounded-circle" />
                  </div>
                </div>
                <div class="flex-grow-1">
                  <span class="fw-medium d-block">{{ Auth::user()->name ?? 'Pengguna' }}</span>
                  <small class="text-muted">{{ Auth::user()->email ?? '' }}</small>
                </div>
              </div>
            </a>
          </li>
          <li><div class="dropdown-divider"></div></li>
          <li>
            <a class="dropdown-item" href="{{ route('users.index', ['edit' => Auth::id()]) }}">
              <i class="bx bx-user me-2"></i>
              <span class="align-middle">Profil Saya</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="{{ route('users.index') }}">
              <i class="bx bx-group me-2"></i>
              <span class="align-middle">Manajemen Pengguna</span>
            </a>
          </li>
          <li><div class="dropdown-divider"></div></li>
          <li>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="dropdown-item text-danger border-0 bg-transparent w-100 text-start">
                <i class="bx bx-power-off me-2"></i>
                <span class="align-middle">Keluar</span>
              </button>
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

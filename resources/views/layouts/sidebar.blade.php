<div id="layoutSidenav_nav">
  <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
      <div class="nav">
        <div class="sb-sidenav-menu-heading">Core</div>
        <a class="nav-link {{ request()->getRequestUri() == '/' ? 'active' : '' }}" href="{{ url('/') }}">
          <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
          Dashboard
        </a>
        <a class="nav-link {{ request()->getRequestUri() == '/data-lembaga' ? 'active' : '' }}"
          href="{{ url('/data-lembaga') }}">
          <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
          Data Lembaga
        </a>
      </div>
    </div>
  </nav>
</div>
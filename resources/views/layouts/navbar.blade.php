<!-- SIDEBAR -->
 @unless(Auth::user() && Auth::user()->id_rol == 3)
<nav class="sidebar shadow-sm" id="sidebar">
  <div class="sidebar-header">
    <div class="sidebar-header-content">
      <button class="sidebar-toggle-sidebar" id="sidebarToggle">
        <i class="ri-menu-line"></i>
      </button>
      <h5 class="sidebar-header-title">Menú Principal</h5>
    </div>
  </div>

  <ul class="nav flex-column sidebar-menu">

    <!-- Inicio -->
    <li class="nav-item">
      <a class="nav-link" href="{{ route('home') }}">
        <div class="nav-icon-wrapper">
          <i class="ri-home-4-fill"></i>
        </div>
        <span>Inicio</span>
      </a>
    </li>
@endunless
    <!-- Submenú Procesos (solo para Técnico y Admin) -->
    @unless(Auth::user() && Auth::user()->id_rol == 3)
    <li class="nav-item">
      <a class="nav-link d-flex justify-content-between align-items-center" 
         data-bs-toggle="collapse"
         data-bs-target="#submenuProcesos"
         href="#submenuProcesos"
         aria-expanded="false"
         aria-controls="submenuProcesos">
        <div class="nav-link-content">
          <div class="nav-icon-wrapper">
            <i class="ri-folder-3-fill"></i>
          </div>
          <span>Procesos</span>
        </div>
        <i class="bi bi-chevron-down chevron"></i>
      </a>

      <ul class="collapse nav flex-column ms-4" id="submenuProcesos">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('procesos.nueva') }}">
            <div class="nav-icon-wrapper submenu-icon">
              <i class="ri-file-add-line"></i>
            </div>
            <span>Autorización Nueva</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('procesos.renovacion') }}">
            <div class="nav-icon-wrapper submenu-icon">
              <i class="ri-refresh-line"></i>
            </div>
            <span>Renovación</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('procesos.transferencia') }}">
            <div class="nav-icon-wrapper submenu-icon">
              <i class="ri-exchange-line"></i>
            </div>
            <span>Transferencia</span>
          </a>
        </li>
      </ul>
    </li>
    @endunless

    <!-- Carga de Procesos (solo para Técnico y Admin) -->
    @unless(Auth::user() && Auth::user()->id_rol == 3)
    <li class="nav-item">
      <a class="nav-link" href="{{ route('procesos.carga') }}">
        <div class="nav-icon-wrapper">
          <i class="ri-upload-cloud-2-fill"></i>
        </div>
        <span>Carga de Procesos</span>
      </a>
    </li>
    @endunless

    <!-- Búsqueda de Proceso (para todos) -->
     @unless(Auth::user() && Auth::user()->id_rol == 3)
    <li class="nav-item">
      <a class="nav-link" href="{{ route('procesos.busqueda') }}">
        <div class="nav-icon-wrapper">
          <i class="ri-search-2-fill"></i>
        </div>
        <span>Búsqueda de Proceso</span>
      </a>
    </li>
    @endunless

    <!-- Dashboard (para Admi) -->
     @if(Auth::user() && Auth::user()->id_rol == 1)
    <li class="nav-item mt-3">
      <a class="nav-link" href="{{ route('procesos.dashboard') }}">
        <div class="nav-icon-wrapper">
          <i class="ri-dashboard-3-fill"></i>
        </div>
        <span>Dashboard</span>
      </a>
    </li>
    @endif


    <!-- Dashboard (para Admi) -->
     @if(Auth::user() && Auth::user()->id_rol == 1)
    <li class="nav-item mt-3">
      <a class="nav-link" href="{{ route('procesos.reporte') }}">
        <div class="nav-icon-wrapper">
          <i class="bi bi-file-earmark-text me-2"></i>
        </div>
        <span>Reporte</span>
      </a>
    </li>
    @endif

    <!-- Gestión de Usuarios (solo para Admin) -->
    @if(Auth::user() && Auth::user()->id_rol == 1)
    <li class="nav-item mt-2">
      <a class="nav-link" href="{{ route('admin.usuarios') }}">
        <div class="nav-icon-wrapper">
          <i class="ri-shield-user-fill"></i>
        </div>
        <span>Gestión de Usuarios</span>
      </a>
    </li>
    @endif

  </ul>
</nav>


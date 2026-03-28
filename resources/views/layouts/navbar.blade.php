<!-- SIDEBAR -->
<nav class="sidebar shadow-sm" id="sidebar">
  <div class="sidebar-header">
    <div class="sidebar-top">
      <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
      </button>
      <h5 class="sidebar-header-title">Menú Principal</h5>
    </div>
    <div class="sidebar-user-info">
      <div class="user-avatar-large">
        <i class="fas fa-user-circle"></i>
      </div>
      <div class="user-details-centered">
        <span class="user-name">{{ Auth::user()->nombre }}</span>
        <span class="user-role">
          @if(Auth::user()->rol == 1)
            Administrador
          @elseif(Auth::user()->rol == 2)
            Técnico
          @elseif(Auth::user()->rol == 3)
            Observador
          @else
            Usuario
          @endif
        </span>
      </div>      <div class="user-welcome">
        <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; margin: 10px 0 0 0; text-align: center;">Bienvenido, {{ Auth::user()->usuario }}</p>
      </div>    </div>
  </div>

  <div class="sidebar-menu-container">
  @unless(Auth::user() && Auth::user()->rol == 3)
  <ul class="nav flex-column sidebar-menu">

    <!-- Inicio -->
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
        <div class="nav-icon-wrapper">
          <i class="fas fa-home"></i>
        </div>
        <span>Inicio</span>
      </a>
    </li>


    @if(Auth::user() && (Auth::user()->rol == 1 || Auth::user()->rol == 2))
    <li class="nav-item mt-2">
      <a class="nav-link" href="{{ route('procesos.importar') }}">
        <div class="nav-icon-wrapper">
          <i class="fas fa-file-import"></i>
        </div>
        <span>Importar Trámites</span>
      </a>
    </li>
    @endif


    <!-- Submenú Procesos (solo para Técnico y Admin) -->
    @unless(Auth::user() && Auth::user()->rol == 3)
    <li class="nav-item">
      <a class="nav-link d-flex justify-content-between align-items-center" 
         data-bs-toggle="collapse"
         data-bs-target="#submenuProcesos"
         href="#submenuProcesos"
         aria-expanded="false"
         aria-controls="submenuProcesos">
        <div class="nav-link-content">
          <div class="nav-icon-wrapper">
            <i class="fas fa-folder"></i>
          </div>
          <span>Procesos</span>
        </div>
        <i class="fas fa-chevron-down chevron"></i>
      </a>

      <ul class="collapse nav flex-column ms-4" id="submenuProcesos">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('procesos.nueva') }}">
            <div class="nav-icon-wrapper submenu-icon">
              <i class="fas fa-check-circle"></i>
            </div>
            <span>Autorización Nueva</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('procesos.renovacion') }}">
            <div class="nav-icon-wrapper submenu-icon">
              <i class="fas fa-sync"></i>
            </div>
            <span>Renovación</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('procesos.transferencia') }}">
            <div class="nav-icon-wrapper submenu-icon">
              <i class="fas fa-exchange-alt"></i>
            </div>
            <span>Transferencia</span>
          </a>
        </li>
      </ul>
    </li>
    @endunless

    <!-- Carga de Procesos (solo para Técnico y Admin) -->
    @unless(Auth::user() && Auth::user()->rol == 3)
    <li class="nav-item">
      <a class="nav-link" href="{{ route('procesos.carga') }}">
        <div class="nav-icon-wrapper">
          <i class="fas fa-cloud-upload-alt"></i>
        </div>
        <span>Carga de Procesos</span>
      </a>
    </li>
    @endunless

    <!-- Búsqueda de Proceso (para todos) -->
     @unless(Auth::user() && Auth::user()->rol == 3)
    <li class="nav-item">
      <a class="nav-link" href="{{ route('procesos.busqueda') }}">
        <div class="nav-icon-wrapper">
          <i class="fas fa-search"></i>
        </div>
        <span>Búsqueda de Proceso</span>
      </a>
    </li>
    @endunless

    <!-- Dashboard (para Admi) -->
     @if(Auth::user() && Auth::user()->rol == 1)
    <li class="nav-item mt-3">
      <a class="nav-link" href="{{ route('procesos.dashboard') }}">
        <div class="nav-icon-wrapper">
          <i class="fas fa-tachometer-alt"></i>
        </div>
        <span>Dashboard</span>
      </a>
    </li>
    @endif


    <!-- Dashboard (para Admi) -->
     @if(Auth::user() && Auth::user()->rol == 1)
    <li class="nav-item mt-3">
      <a class="nav-link" href="{{ route('procesos.reporte') }}">
        <div class="nav-icon-wrapper">
          <i class="fas fa-file-alt"></i>
        </div>
        <span>Reporte</span>
      </a>
    </li>
    @endif

    <!-- Gestión de Usuarios (solo para Admin) -->
    @if(Auth::user() && Auth::user()->rol == 1)
    <li class="nav-item mt-2">
      <a class="nav-link" href="{{ route('admin.usuarios') }}">
        <div class="nav-icon-wrapper">
          <i class="fas fa-users"></i>
        </div>
        <span>Gestión de Usuarios</span>
      </a>
    </li>
    @endif

  </ul>
  @endunless

  <ul class="nav flex-column sidebar-menu">
    <!-- Salir -->
    <li class="nav-item mt-3">
      <form method="POST" action="{{ route('logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent" onclick="return confirm('¿Estás seguro de que deseas cerrar sesión?');">
          <div class="nav-icon-wrapper">
            <i class="fas fa-sign-out-alt"></i>
          </div>
          <span>Salir</span>
        </button>
      </form>
    </li>

  </ul>
</nav>


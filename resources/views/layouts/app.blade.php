<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Sistema MAATE</title>
    <!-- Bootstrap primero para que nuestros estilos lo sobrescriban -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css">
    <!-- Nuestros estilos personalizados (van al final para sobrescribir) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<!-- HEADER SUPERIOR -->
<header class="topbar">
  <div class="topbar-inner">
    <div class="topbar-left">
      <div class="topbar-logo-wrapper">
        <img src="{{ asset('img/TU_LOGO.png') }}" class="topbar-logo" alt="MAATE">
      </div>
      <div class="topbar-brand">
        <h2>MAATE</h2>
        <p>Ministerio de Ambiente, Agua y Transición Ecológica</p>
      </div>
    </div>

    <div class="user-box dropdown">
  <div class="user-info">
    <span class="username">{{ Auth::user()->usuario }}</span>
    <span class="user-role">
      @if(Auth::user()->id_rol == 1)
        Administrador
      @elseif(Auth::user()->id_rol == 2)
        Tecnico
      @else
        Observador
      @endif
    </span>
  </div>

  <!-- Botón circular -->
  <div class="user-circle dropdown-toggle"
       id="userDropdown"
       data-bs-toggle="dropdown"
       aria-expanded="false"
       style="cursor: pointer;">
    <i class="ri-user-3-fill"></i>
  </div>

  <!-- Menú desplegable -->
  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
    <li>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="dropdown-item text-danger">
          <i class="ri-logout-box-r-line"></i> Salir
        </button>
      </form>
    </li>
  </ul>
</div>
  </div>
</header>

<div class="d-flex">
  @include('layouts.navbar')

  <!-- CONTENIDO -->
  <main class="content">
    @yield('content')
  </main>
</div>

<footer class="footer">
  © 2025 MAATE — Todos los derechos reservados.
</footer>

<script>
// Toggle del sidebar
document.addEventListener('DOMContentLoaded', function() {
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  const content = document.querySelector('.content');
  
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function() {
      sidebar.classList.toggle('collapsed');
      document.body.classList.toggle('sidebar-collapsed');
      
      // Guardar estado en localStorage
      if (sidebar.classList.contains('collapsed')) {
        localStorage.setItem('sidebarCollapsed', 'true');
      } else {
        localStorage.setItem('sidebarCollapsed', 'false');
      }
    });
    
    // Restaurar estado del sidebar
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
      sidebar.classList.add('collapsed');
      document.body.classList.add('sidebar-collapsed');
    }
  }
  
  // Manejar la rotación del chevron cuando se expande/colapsa el submenú
  const collapseElement = document.getElementById('submenuProcesos');
  const toggleLink = document.querySelector('[data-bs-target="#submenuProcesos"]');
  
  if (collapseElement && toggleLink) {
    const chevron = toggleLink.querySelector('.chevron');
    
    // Verificar si estamos en una página del submenú
    const currentPage = window.location.pathname;
    const submenuPages = ['nueva', 'renovacion', 'transferencia'];
    const isSubmenuPage = submenuPages.some(page => currentPage.includes(page));
    
    // Si estamos en una página del submenú, expandir automáticamente
    if (isSubmenuPage) {
      collapseElement.classList.add('show');
      toggleLink.classList.remove('collapsed');
      toggleLink.setAttribute('aria-expanded', 'true');
      if (chevron) {
        chevron.style.transform = 'rotate(0deg)';
      }
    }
    
    collapseElement.addEventListener('show.bs.collapse', function() {
      if (chevron) {
        toggleLink.classList.remove('collapsed');
        chevron.style.transform = 'rotate(0deg)';
      }
    });
    
    collapseElement.addEventListener('hide.bs.collapse', function(e) {
      // Si estamos en una página del submenú, prevenir que se cierre
      if (isSubmenuPage) {
        e.preventDefault();
        e.stopPropagation();
        return false;
      }
      
      if (chevron) {
        toggleLink.classList.add('collapsed');
        chevron.style.transform = 'rotate(-90deg)';
      }
    });
  }
  
});
</script>

</body>
</html>


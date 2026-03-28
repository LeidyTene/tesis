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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Nuestros estilos personalizados (van al final para sobrescribir) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<!-- HEADER -->
<header class="main-header">
  <div class="header-content">
    <div class="header-center">
      <h1 class="maate-title">MAATE</h1>
      <p class="maate-subtitle">Ministerio de Ambiente, Territorio y Agua</p>
    </div>
    <div class="header-logo-right">
      <!-- Logo institucional -->
      <img src="{{ asset('img/TU_LOGO.png') }}" alt="Logo Institucional" class="institutional-logo">
    </div>
  </div>
</header>

<div class="d-flex">
  <!-- Overlay for mobile -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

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
// Toggle del sidebar desde el header
document.addEventListener('DOMContentLoaded', function() {
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const content = document.querySelector('.content');
  
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function() {
      // Always toggle collapsed
      sidebar.classList.toggle('collapsed');
      document.body.classList.toggle('sidebar-collapsed');
      
      // Guardar estado en localStorage
      if (sidebar.classList.contains('collapsed')) {
        localStorage.setItem('sidebarCollapsed', 'true');
      } else {
        localStorage.setItem('sidebarCollapsed', 'false');
      }
    });
    
    // Close sidebar when clicking overlay on mobile
    if (overlay) {
      overlay.addEventListener('click', function() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
      });
    }
  }
  
  // Restaurar estado del sidebar
  if (localStorage.getItem('sidebarCollapsed') === 'true') {
    sidebar.classList.add('collapsed');
    document.body.classList.add('sidebar-collapsed');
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
  
});</script>

</body>
</html>


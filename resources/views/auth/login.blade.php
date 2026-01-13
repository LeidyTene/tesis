<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Login - MAATE</title>

<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="login-container">

  <!-- IZQUIERDA -->
  <div class="login-left">
    <img src="{{ asset('img/TU_LOGO.png') }}" class="logo" alt="MAATE">

    <h2>Hola, bienvenido</h2>
    <p class="text-muted">Ingrese sus datos para iniciar sesión</p>

    @if ($errors->any())
      <div class="alert">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
      @csrf

      <label>Usuario</label>
      <input type="text" name="usuario" placeholder="Usuario" required>

      <label>Contraseña</label>
      <div class="password-group">
        <input type="password" id="password" name="password" placeholder="Contraseña" required>
        <i class="bi bi-eye" onclick="togglePassword()" id="eyeIcon"></i>
      </div>

      <button type="submit">Acceder</button>
    </form>

    <a href="#" class="forgot">¿Olvidó su contraseña?</a>
  </div>

  <!-- DERECHA -->
  <div class="login-right">
     <img src="{{ asset('img/logo3.png') }}" srcset="{{ asset('img/logo3.png') }} 1x, {{ asset('img/logo3.png') }} 2x" class="big-logo" alt="MAATE">
    <h1>MAATE</h1>
    <p>Ministerio de Ambiente, Agua y Transición Ecológica</p>
  </div>

<script>
function togglePassword() {
  const input = document.getElementById("password");
  const icon = document.getElementById("eyeIcon");

  if (input.type === "password") {
    input.type = "text";
    icon.classList.replace("bi-eye", "bi-eye-slash");
  } else {
    input.type = "password";
    icon.classList.replace("bi-eye-slash", "bi-eye");
  }
}
</script>

</body>
</html>

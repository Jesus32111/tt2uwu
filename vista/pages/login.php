<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CliniVet - Acceso Administrador</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #2c7a7b;
      --primary-dark: #234e52;
    }

    body {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
      overflow: hidden;
    }

    .card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
      padding: 40px;
      width: 100%;
      max-width: 400px;
      animation: fadeInUp 0.8s ease forwards;
      position: relative;
      z-index: 1;
    }

    .card h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
      color: var(--primary-dark);
    }

    .card p {
      text-align: center;
      margin-bottom: 30px;
      color: #555;
      font-size: 0.95rem;
    }

    .form-control {
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      box-shadow: 0 0 10px rgba(44, 122, 123, 0.4);
      border-color: var(--primary-color);
    }

    .btn-custom {
      background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
      border: none;
      color: white;
      font-weight: 500;
      border-radius: 12px;
      transition: transform 0.2s ease, box-shadow 0.3s ease;
      width: 100%;
    }

    .btn-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(35, 78, 82, 0.4);
    }
    
    .toggle-link {
        color: var(--primary-color);
        cursor: pointer;
        text-decoration: none;
    }
    
    .toggle-link:hover {
        text-decoration: underline;
    }

    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(50px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Burbujas decorativas animadas */
    .bubble {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      animation: float 6s ease-in-out infinite;
      z-index: 0;
    }

    .bubble:nth-child(1) {
      width: 120px;
      height: 120px;
      top: -50px;
      left: -50px;
      animation-delay: 0s;
    }

    .bubble:nth-child(2) {
      width: 80px;
      height: 80px;
      bottom: -40px;
      right: -40px;
      animation-delay: 2s;
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-20px);
      }
    }
    #register-card {
        display: none;
    }
  </style>
</head>

<body>
  <div class="bubble"></div>
  <div class="bubble"></div>
  
  <div id="login-card" class="card position-relative">
    <h2>Acceso Administrador</h2>
    <p>Ingrese sus credenciales para acceder al panel de administración.</p>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form method="POST" action="../../controlador/login_controlador.php">
      <div class="mb-3">
        <label for="email" class="form-label">Usuario o correo</label>
        <input type="email" class="form-control" id="email" name="correo" required placeholder="admin@clinivet.pe">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="password" name="contrasena" required placeholder="••••••••">
      </div>

      <button type="submit" class="btn btn-custom">Ingresar</button>
    </form>
    <p class="mt-3 text-center">¿No tienes una cuenta? <a href="#" id="show-register" class="toggle-link">Regístrate</a></p>
  </div>
  
  <div id="register-card" class="card position-relative">
    <h2>Registro de Administrador</h2>
    <p>Crea una nueva cuenta de administrador.</p>

    <form method="POST" action="../../controlador/register_controlador.php">
      <div class="mb-3">
        <label for="register-nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="register-nombre" name="nombre" required placeholder="Nombre completo">
      </div>
      <div class="mb-3">
        <label for="register-email" class="form-label">Correo electrónico</label>
        <input type="email" class="form-control" id="register-email" name="correo" required placeholder="correo@ejemplo.com">
      </div>

      <div class="mb-3">
        <label for="register-password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="register-password" name="contrasena" required placeholder="••••••••">
      </div>

      <button type="submit" class="btn btn-custom">Registrar</button>
    </form>
    <p class="mt-3 text-center">¿Ya tienes una cuenta? <a href="#" id="show-login" class="toggle-link">Inicia sesión</a></p>
  </div>

  <script>
    const loginCard = document.getElementById('login-card');
    const registerCard = document.getElementById('register-card');
    const showRegister = document.getElementById('show-register');
    const showLogin = document.getElementById('show-login');

    showRegister.addEventListener('click', (e) => {
        e.preventDefault();
        loginCard.style.display = 'none';
        registerCard.style.display = 'block';
    });

    showLogin.addEventListener('click', (e) => {
        e.preventDefault();
        registerCard.style.display = 'none';
        loginCard.style.display = 'block';
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

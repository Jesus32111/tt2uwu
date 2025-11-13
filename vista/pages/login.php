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

    .login-card {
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

    .login-card h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
      color: var(--primary-dark);
    }

    .login-card p {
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

    .btn-login {
      background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
      border: none;
      color: white;
      font-weight: 500;
      border-radius: 12px;
      transition: transform 0.2s ease, box-shadow 0.3s ease;
      width: 100%;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(35, 78, 82, 0.4);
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
  </style>
</head>

<body>
  <div class="login-card position-relative">
    <div class="bubble"></div>
    <div class="bubble"></div>

    <h2>Acceso Administrador</h2>
    <p>Ingrese sus credenciales para acceder al panel de administración.</p>

    <form method="POST" action="../../controlador/login_controlador.php">
      <div class="mb-3">
        <label for="email" class="form-label">Usuario o correo</label>
        <input type="email" class="form-control" id="email" name="email" required placeholder="admin@clinivet.pe">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
      </div>

      <button type="submit" class="btn btn-login">Ingresar</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

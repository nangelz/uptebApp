<?php
// Página principal de inicio de sesión y registro.
// Carga el encabezado común y muestra los formularios para entrar o crear un nuevo usuario.
require_once __DIR__ . '/header.php';
?>
</head>
<body>
    <div class="container">
      <div class="forms-container">
        <div class="signin-signup">
          <form action="controller/verify.php" method="POST" class="sign-in-form">
            <img src="<?= BASE_URL ?>/assets/img/upteb.svg" alt="upteb.svg" width="100" height="100">
            <h2 class="title">Iniciar sesion</h2>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" name="username" placeholder="Nombre de Usuario" required />
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" placeholder="Contraseña" required />
            </div>
            <input type="submit" value="Iniciar sesion" class="btn solid" />
            <a class="social-text">¿Olvido su contraseña?</a>
          </form>
          <form action="controller/register_user.php" method="POST" class="sign-up-form">
            <img src="<?= BASE_URL ?>/assets/img/upteb.svg" alt="upteb.svg" width="100" height="100">
            <h2 class="title">Registrar</h2>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" placeholder="Nombres" name="name" required />
            </div>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" placeholder="Apellidos" name="lastname" required />
            </div>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" placeholder="Nombre de Usuario" name="username" required />
            </div>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input type="email" placeholder="Email" name="email" required />
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" placeholder="Contraseña" name="password" required />
            </div>
            <input type="submit" class="btn" value="Registrar" />
          </form>
        </div>
      </div>

      <div class="panels-container">
        <div class="panel left-panel">
          <div class="content">
            <h3>¿Eres nuevo?</h3>
            <p>¡Bienvenido!, dejame guiarte en tus primeros pasos... Presiona el boton de abajo si deseas registrarte.</p>
            <button class="btn transparent" id="sign-up-btn">Registro</button>
          </div>
          <img src="<?= BASE_URL ?>/assets/img/log.svg" class="image" alt="" />
        </div>
        <div class="panel right-panel">
          <div class="content">
            <h3>¿Deseas iniciar sesion?</h3>
            <p>Si ya tienes una cuenta no necesitas registrarte, así que presiona el boton de abajo para que puedas iniciar tu sesion.</p>
            <button class="btn transparent" id="sign-in-btn">Iniciar Sesion</button>
          </div>
          <img src="<?= BASE_URL ?>/assets/img/register.svg" class="image" alt="" />
        </div>
      </div>
    </div>
    <script src="<?= BASE_URL ?>/assets/js/change.js"></script>
<?php require_once __DIR__ . '/footer.php'; ?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link rel="stylesheet" href="/proyecto/public/assets/styles.css">
  <link rel="stylesheet" href="/proyecto/public/assets/admin.css    ">
</head>
<body class="login">
  <form method="post" class="login-card">
    <h2>Iniciar sesión</h2>
    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <label>Usuario
      <input name="usuario" required>
    </label>
    <label>Contraseña
      <input type="password" name="contrasena" required>
    </label>
    <div class="buttons">
      <button type="submit">Entrar</button>
      <button type="button" class="cancel" onclick="window.location.href='/proyecto/public/index.php'">Cancelar</button>
    </div>
  </form>
</body>

</html>

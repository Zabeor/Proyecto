<?php $u = Auth::user(); ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel Admin</title>
  <link rel="stylesheet" href="/proyecto/public/assets/admin.css">
</head>
<body>
<header class="topbar">
  <h1>Panel administrativo</h1>
  <nav>
    <a href="index.php?c=dashboard&a=index">Inicio</a>
    <a href="index.php?c=articles&a=index">Artículos</a>
    <a href="index.php?c=gallery&a=index">Galería</a>
    <?php if ($u && $u['rol']==='ADMIN'): ?>
      <a href="index.php?c=users&a=index">Usuarios</a>
    <?php endif; ?>
    <span>Sesión: <?= htmlspecialchars($u['nombre']) ?> (<?= $u['rol'] ?>)</span>
    <a href="index.php?c=auth&a=logout">Salir</a>
  </nav>
</header>
<main class="content">
  <?php if (isset($__view)) include $__view; ?>
</main>
</body>
<script>
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('header nav ul');

  toggle.addEventListener('click', () => {
    nav.classList.toggle('show');
  });
</script>

</html>

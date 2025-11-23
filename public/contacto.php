<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Contacto</title>
  <link rel="stylesheet" href="/proyecto/public/assets/styles.css">
    <link rel="stylesheet" href="/proyecto/public/assets/admin.css">
</head>
<body>
<header>
  <h1>Contacto</h1>
  <nav>
    <a href="/proyecto/public/index.php">Inicio</a>
    <a href="/proyecto/public/galeria.php">Galería</a>
    <a href="/proyecto/public/contacto.php">Contacto</a>
  </nav>
</header>
<main>
  <p>Este es un sitio temático desarrollado para la universidad.</p>
  <p>Para consultas, escribe a: contacto@universidad.edu</p>
</main>
<footer><small>&copy; <?= date('Y') ?> Universidad</small></footer>
</body>
<script>
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('header nav ul');

  toggle.addEventListener('click', () => {
    nav.classList.toggle('show');
  });
</script>

</html>

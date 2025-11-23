<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../admin/models/Article.php';
$slug = $_GET['slug'] ?? '';
$articulo = $slug ? Article::findBySlug($slug) : null;
if (!$articulo) { http_response_code(404); exit('Artículo no encontrado'); }
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($articulo['titulo']) ?></title>
  <link rel="stylesheet" href="/proyecto/public/assets/styles.css">
  <link rel="stylesheet" href="/proyecto/public/assets/admin.css">
</head>
<body>
<header>
  <h1><?= htmlspecialchars($articulo['titulo']) ?></h1>
  <nav>
    <a href="/proyecto/public/index.php">Inicio</a>
    <a href="/proyecto/public/galeria.php">Galería</a>
    <a href="/proyecto/public/contacto.php">Contacto</a>
  </nav>
</header>
<main>
  <?php if ($articulo['imagen']): ?>
    <img src="/proyecto/<?= htmlspecialchars($articulo['imagen']) ?>" alt="<?= htmlspecialchars($articulo['titulo']) ?>" style="max-width:600px">
  <?php endif; ?>
  <div><?= nl2br(htmlspecialchars($articulo['contenido'])) ?></div>
  <footer>creado el: <?= htmlspecialchars(date('d/m/Y H:i', strtotime($articulo['fecha_publicacion']))) ?></footer>
  <footer>actualizado el: <?= htmlspecialchars(date('d/m/Y H:i', strtotime($articulo['actualizado_en']))) ?></footer>
</main>
<footer><a href="/proyecto/public/index.php">Volver</a></footer>
</body>
<script>
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('header nav ul');

  toggle.addEventListener('click', () => {
    nav.classList.toggle('show');
  });
</script>

</html>

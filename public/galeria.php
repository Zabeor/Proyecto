<?php
require_once __DIR__ . '/../core/Database.php';
$pdo = Database::getConnection();
$items = $pdo->query("SELECT titulo, url_imagen, descripcion, fecha_subida FROM galeria ORDER BY fecha_subida DESC")->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Galería</title>
  <link rel="stylesheet" href="/proyecto/public/assets/styles.css">
  <link rel="stylesheet" href="/proyecto/public/assets/admin.css">
</head>
<body>
<header>
  <h1>Galería</h1>
  <nav>
    <a href="/proyecto/public/index.php">Inicio</a>
    <a href="/proyecto/public/galeria.php">Galería</a>
    <a href="/proyecto/public/contacto.php">Contacto</a>
  </nav>
</header>
<main>
  <div class="grid-gallery">
    <?php foreach ($items as $g): ?>
      <figure>
        <img src="/proyecto/<?= htmlspecialchars($g['url_imagen']) ?>" alt="<?= htmlspecialchars($g['titulo']) ?>">
        <figcaption><strong><?= htmlspecialchars($g['titulo']) ?></strong><br><?= htmlspecialchars($g['descripcion']) ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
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

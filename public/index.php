<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../admin/models/Article.php';
$articulos = Article::published(8);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Universidad — Sitio temático</title>
  <link rel="stylesheet" href="/proyecto/public/assets/styles.css">
</head>
<body>
  <header>
  <h1>Universidad — Sitio temático</h1>
  <button class="menu-toggle" aria-label="Abrir menú">☰</button>
  <nav>
    <ul>
      <li><a href="/proyecto/public/index.php">Inicio</a></li>
      <li><a href="/proyecto/public/galeria.php">Galería</a></li>
      <li><a href="/proyecto/public/contacto.php">Contacto</a></li>
      <li><a href="/proyecto/admin/index.php?c=auth&a=login">🔐 Iniciar sesión</a></li>
    </ul>
  </nav>
</header>
  <main>
    <section>
      <h2>Últimos artículos</h2>
      <div class="stats">
        <?php foreach ($articulos as $a): ?>
          <div class="stat">
            <?php if ($a['imagen']): ?>
              <img src="/proyecto/<?= htmlspecialchars($a['imagen']) ?>" alt="<?= htmlspecialchars($a['titulo']) ?>" style="width:100%; border-radius:6px; margin-bottom:10px;">
            <?php endif; ?>
            <strong><?= htmlspecialchars($a['titulo']) ?></strong>
            <p><?= nl2br(htmlspecialchars(substr($a['contenido'], 0, 160))) ?>...</p>
            <a href="/proyecto/public/articulo.php?slug=<?= urlencode($a['slug']) ?>">Leer más</a>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer>
    <small>&copy; <?= date('Y') ?> Universidad — Proyecto MVC</small>
  </footer>
</body>
<script>
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('header nav ul');

  toggle.addEventListener('click', () => {
    nav.classList.toggle('show');
  });
</script>

</html>

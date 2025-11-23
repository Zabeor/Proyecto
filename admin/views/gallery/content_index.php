<section>
  <h2>Galería</h2>
  <a class="btn" href="index.php?c=gallery&a=create">Nuevo ítem</a>
  <table>
    <thead><tr><th>Título</th><th>Imagen</th><th>Autor</th><th>Fecha</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($items as $g): ?>
      <tr>
        <td><?= htmlspecialchars($g['titulo']) ?></td>
        <td><?php if ($g['url_imagen']): ?><img src="/proyecto/<?= htmlspecialchars($g['url_imagen']) ?>" style="max-width:100px"><?php endif; ?></td>
        <td><?= htmlspecialchars($g['autor'] ?? '') ?></td>
        <td><?= $g['fecha_subida'] ?></td>
        <td>
          <a href="index.php?c=gallery&a=edit&id=<?= $g['id'] ?>">Editar</a>
          <?php if (Auth::authorize(['ADMIN'])): ?>
            <a href="index.php?c=gallery&a=delete&id=<?= $g['id'] ?>" onclick="return confirm('¿Eliminar?');">Eliminar</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

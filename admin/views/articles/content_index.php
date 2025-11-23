<section>
  <h2>Artículos</h2>
  <a class="btn" href="index.php?c=articles&a=create">Nuevo artículo</a>
  <table>
    <thead><tr><th>Título</th><th>Estado</th><th>Autor</th><th>Fecha</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($articles as $a): ?>
      <tr>
        <td><?= htmlspecialchars($a['titulo']) ?></td>
        <td><?= $a['estado'] ?></td>
        <td><?= htmlspecialchars($a['autor']) ?></td>
        <td><?= $a['fecha_publicacion'] ?></td>
        <td>
          <a href="index.php?c=articles&a=edit&id=<?= $a['id'] ?>">Editar</a>
          <?php if (Auth::authorize(['ADMIN'])): ?>
            <a href="index.php?c=articles&a=delete&id=<?= $a['id'] ?>" onclick="return confirm('¿Eliminar?');">Eliminar</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

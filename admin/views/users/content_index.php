<section>
  <h2>Usuarios</h2>
  <a class="btn" href="index.php?c=users&a=create">Nuevo usuario</a>
  <table>
    <thead><tr><th>Nombre</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($users as $us): ?>
      <tr>
        <td><?= htmlspecialchars($us['nombre']) ?></td>
        <td><?= htmlspecialchars($us['usuario']) ?></td>
        <td><?= htmlspecialchars($us['correo']) ?></td>
        <td><?= $us['rol'] ?></td>
        <td><?= $us['estado'] ?></td>
        <td>
          <a href="index.php?c=users&a=edit&id=<?= $us['id'] ?>">Editar</a>
          <a href="index.php?c=users&a=delete&id=<?= $us['id'] ?>" onclick="return confirm('¿Eliminar?');">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

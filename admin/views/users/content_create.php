<section>
  <h2>Nuevo usuario</h2>
  <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <label>Nombre <input name="nombre" required></label>
    <label>Usuario <input name="usuario" required></label>
    <label>Correo <input type="email" name="correo"></label>
    <label>Contraseña <input type="password" name="contrasena" required></label>
    <label>Rol
      <select name="rol">
        <option value="EDITOR">EDITOR</option>
        <option value="ADMIN">ADMIN</option>
      </select>
    </label>
    <label>Estado
      <select name="estado">
        <option value="ACTIVO">ACTIVO</option>
        <option value="INACTIVO">INACTIVO</option>
      </select>
    </label>
    <button type="submit">Guardar</button>
    <button type="button" class="cancel" onclick="window.location.href='index.php?c=users&a=index'">Cancelar</button>
  </form>
</section>

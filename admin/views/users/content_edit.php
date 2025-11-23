<section>
  <h2>Editar usuario</h2>
  <form method="post">
    <label>Nombre <input name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" required></label>
    <label>Usuario <input name="usuario" value="<?= htmlspecialchars($user['usuario']) ?>" required></label>
    <label>Correo <input type="email" name="correo" value="<?= htmlspecialchars($user['correo']) ?>"></label>
    <label>Contraseña (dejar vacío para no cambiar) <input type="password" name="contrasena"></label>
    <label>Rol
      <select name="rol">
        <option value="EDITOR" <?= $user['rol']==='EDITOR'?'selected':'' ?>>EDITOR</option>
        <option value="ADMIN" <?= $user['rol']==='ADMIN'?'selected':'' ?>>ADMIN</option>
      </select>
    </label>
    <label>Estado
      <select name="estado">
        <option value="ACTIVO" <?= $user['estado']==='ACTIVO'?'selected':'' ?>>ACTIVO</option>
        <option value="INACTIVO" <?= $user['estado']==='INACTIVO'?'selected':'' ?>>INACTIVO</option>
      </select>
    </label>
    <button type="submit">Actualizar</button>
    <button type="button" class="cancel" onclick="window.location.href='index.php?c=users&a=index'">Cancelar</button>
  </form>
</section>

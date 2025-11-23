<section>
  <h2>Nuevo artículo</h2>
  <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Título <input name="titulo" required></label>
    <label>Contenido <textarea name="contenido" rows="6" required></textarea></label>
    <label>Imagen <input type="file" name="imagen" accept="image/*"></label>
    <label>Fecha publicación <input type="datetime-local" name="fecha_publicacion"></label>
    <label>Estado
      <select name="estado">
        <option value="BORRADOR">BORRADOR</option>
        <option value="PUBLICADO">PUBLICADO</option>
      </select>
    </label>
    <button type="submit">Guardar</button>
    <button type="button" class="cancel" onclick="window.location.href='index.php?c=articles&a=index'">Cancelar</button>
  </form>
</section>

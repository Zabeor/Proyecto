<section>
  <h2>Nuevo elemento de galería</h2>
  <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Título <input name="titulo" required></label>
    <label>Descripción <textarea name="descripcion" rows="3"></textarea></label>
    <label>Imagen <input type="file" name="url_imagen" accept="image/*" required></label>
    <button type="submit">Guardar</button>
  </form>
</section>

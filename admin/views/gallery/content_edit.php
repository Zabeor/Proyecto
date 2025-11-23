<section>
  <h2>Editar elemento</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Título <input name="titulo" value="<?= htmlspecialchars($item['titulo']) ?>" required></label>
    <label>Descripción <textarea name="descripcion" rows="3"><?= htmlspecialchars($item['descripcion']) ?></textarea></label>
    <?php if ($item['url_imagen']): ?>
      <img src="/proyecto/<?= htmlspecialchars($item['url_imagen']) ?>" style="max-width:200px">
    <?php endif; ?>
    <label>Imagen (opcional) <input type="file" name="url_imagen" accept="image/*"></label>
    <button type="submit">Actualizar</button>
  </form>
</section>

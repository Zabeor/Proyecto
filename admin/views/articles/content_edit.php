<section>
  <h2>Editar artículo</h2>
  <form method="post" enctype="multipart/form-data">
    <label>Título <input name="titulo" value="<?= htmlspecialchars($article['titulo']) ?>" required></label>
    <label>Contenido <textarea name="contenido" rows="6" required><?= htmlspecialchars($article['contenido']) ?></textarea></label>
    <?php if ($article['imagen']): ?>
      <img src="/proyecto/<?= htmlspecialchars($article['imagen']) ?>" alt="" style="max-width:200px">
    <?php endif; ?>
    <label>Imagen (opcional) <input type="file" name="imagen" accept="image/*"></label>
    <label>Fecha publicación <input type="datetime-local" name="fecha_publicacion" value="<?= $article['fecha_publicacion'] ? date('Y-m-d\TH:i', strtotime($article['fecha_publicacion'])):'' ?>"></label>
    <label>Estado
      <select name="estado">
        <option value="BORRADOR" <?= $article['estado']==='BORRADOR'?'selected':'' ?>>BORRADOR</option>
        <option value="PUBLICADO" <?= $article['estado']==='PUBLICADO'?'selected':'' ?>>PUBLICADO</option>
      </select>
    </label>
    <button type="submit">Actualizar</button>
    <button type="button" class="cancel" onclick="window.location.href='index.php?c=articles&a=index'">Cancelar</button>
  </form>
</section>

<?php
require_once __DIR__ . '/../models/Article.php';

class ArticleController {
  private function requireRole(array $roles) {
    if (!Auth::check() || !Auth::authorize($roles)) { http_response_code(403); exit('No autorizado'); }
  }
  private static function slugify($text) {
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $text));
    return trim($text, '-');
  }
  private static function upload($field, $subdir = 'articles') {
    if (!empty($_FILES[$field]['name'])) {
      $allowed = ['jpg','jpeg','png','webp'];
      $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
      if (!in_array($ext, $allowed)) return null;
      $dir = __DIR__ . "/../../uploads/$subdir";
      if (!is_dir($dir)) mkdir($dir, 0775, true);
      $name = uniqid('img_') . '.' . $ext;
      $target = $dir . '/' . $name;
      if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
        return "uploads/$subdir/" . $name;
      }
    }
    return null;
  }

  public function index() {
    $this->requireRole(['ADMIN','EDITOR']);
    $articles = Article::all();
    include __DIR__ . '/../views/articles/index.php';
  }

  public function create() {
    $this->requireRole(['ADMIN','EDITOR']);
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $titulo = trim($_POST['titulo']);
      $contenido = trim($_POST['contenido']);
      $estado = $_POST['estado'] ?? 'BORRADOR';
      $fecha = $_POST['fecha_publicacion'] ?: null;
      if (!$titulo || !$contenido) { $error = 'Título y contenido son obligatorios.'; }
      else {
        $data = [
          'titulo'=>$titulo,
          'slug'=>self::slugify($titulo),
          'contenido'=>$contenido,
          'imagen'=>self::upload('imagen', 'articles'),
          'fecha_publicacion'=>$fecha,
          'estado'=>$estado,
          'autor_id'=>Auth::user()['id']
        ];
        Article::create($data);
        header('Location: index.php?c=articles&a=index'); exit;
      }
    }
    include __DIR__ . '/../views/articles/create.php';
  }

  public function edit() {
    $this->requireRole(['ADMIN','EDITOR']);
    $id = (int)($_GET['id'] ?? 0);
    $article = Article::find($id) ?? exit('No encontrado');
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $titulo = trim($_POST['titulo']);
      $contenido = trim($_POST['contenido']);
      $estado = $_POST['estado'] ?? 'BORRADOR';
      $fecha = $_POST['fecha_publicacion'] ?: null;
      $imagen = $article['imagen'];
      $newImg = self::upload('imagen', 'articles');
      if ($newImg) $imagen = $newImg;
      $data = [
        'titulo'=>$titulo,
        'slug'=>self::slugify($titulo),
        'contenido'=>$contenido,
        'imagen'=>$imagen,
        'fecha_publicacion'=>$fecha,
        'estado'=>$estado
      ];
      Article::update($id, $data);
      header('Location: index.php?c=articles&a=index'); exit;
    }
    include __DIR__ . '/../views/articles/edit.php';
  }

  public function delete() {
    $this->requireRole(['ADMIN']); // solo admin elimina
    $id = (int)($_GET['id'] ?? 0);
    Article::delete($id);
    header('Location: index.php?c=articles&a=index');
  }
}

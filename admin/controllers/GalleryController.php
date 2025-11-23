<?php
require_once __DIR__ . '/../models/Gallery.php';

class GalleryController {
  private function requireRole(array $roles) {
    if (!Auth::check() || !Auth::authorize($roles)) { http_response_code(403); exit('No autorizado'); }
  }
  private static function upload($field, $subdir = 'gallery') {
    if (!empty($_FILES[$field]['name'])) {
      $allowed = ['jpg','jpeg','png','webp'];
      $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
      if (!in_array($ext, $allowed)) return null;
      $dir = __DIR__ . "/../../uploads/$subdir";
      if (!is_dir($dir)) mkdir($dir, 0775, true);
      $name = uniqid('gal_') . '.' . $ext;
      $target = $dir . '/' . $name;
      if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
        return "uploads/$subdir/" . $name;
      }
    }
    return null;
  }

  public function index() {
    $this->requireRole(['ADMIN','EDITOR']);
    $items = Gallery::all();
    include __DIR__ . '/../views/gallery/index.php';
  }

  public function create() {
    $this->requireRole(['ADMIN','EDITOR']);
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $titulo = trim($_POST['titulo']);
      $descripcion = trim($_POST['descripcion']);
      $img = self::upload('url_imagen', 'gallery');
      if (!$titulo || !$img) { $error = 'Título e imagen son obligatorios.'; }
      else {
        $data = ['titulo'=>$titulo, 'url_imagen'=>$img, 'descripcion'=>$descripcion, 'autor_id'=>Auth::user()['id']];
        Gallery::create($data);
        header('Location: index.php?c=gallery&a=index'); exit;
      }
    }
    include __DIR__ . '/../views/gallery/create.php';
  }

  public function edit() {
    $this->requireRole(['ADMIN','EDITOR']);
    $id = (int)($_GET['id'] ?? 0);
    $item = Gallery::find($id) ?? exit('No encontrado');
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $titulo = trim($_POST['titulo']);
      $descripcion = trim($_POST['descripcion']);
      $img = $item['url_imagen'];
      $newImg = self::upload('url_imagen', 'gallery');
      if ($newImg) $img = $newImg;
      Gallery::update($id, ['titulo'=>$titulo, 'url_imagen'=>$img, 'descripcion'=>$descripcion]);
      header('Location: index.php?c=gallery&a=index'); exit;
    }
    include __DIR__ . '/../views/gallery/edit.php';
  }

  public function delete() {
    $this->requireRole(['ADMIN']); // solo admin elimina
    $id = (int)($_GET['id'] ?? 0);
    Gallery::delete($id);
    header('Location: index.php?c=gallery&a=index');
  }
}

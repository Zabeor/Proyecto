<?php
require_once __DIR__ . '/../models/Article.php';
require_once __DIR__ . '/../models/Gallery.php';
require_once __DIR__ . '/../models/User.php';

class DashboardController {
  public function index() {
    if (!Auth::check()) { header('Location: index.php?c=auth&a=login'); exit; }
    $stats = [
      'articulos' => count(Article::all()),
      'galeria' => count(Gallery::all()),
      'usuarios' => count(User::all()),
    ];
    include __DIR__ . '/../views/dashboard/index.php';
  }
}

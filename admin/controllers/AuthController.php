<?php
class AuthController {
  public function login() {
    if (Auth::check()) { header('Location: index.php?c=dashboard&a=index'); exit; }
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $u = trim($_POST['usuario'] ?? '');
      $p = $_POST['contrasena'] ?? '';
      if (Auth::login($u, $p)) { header('Location: index.php?c=dashboard&a=index'); exit; }
      $error = 'Credenciales inválidas';
    }
    include __DIR__ . '/../views/auth/login.php';
  }
  public function logout() { Auth::logout(); header('Location: index.php?c=auth&a=login'); }
}

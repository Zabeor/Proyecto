<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
  private function requireAdmin() {
    if (!Auth::check() || !Auth::authorize(['ADMIN'])) { http_response_code(403); exit('No autorizado'); }
  }

  public function index() {
    $this->requireAdmin();
    $users = User::all();
    include __DIR__ . '/../views/users/index.php';
  }

  public function create() {
    $this->requireAdmin();
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $nombre = trim($_POST['nombre']);
      $usuario = trim($_POST['usuario']);
      $correo = trim($_POST['correo']);
      $rol = $_POST['rol'] ?? 'EDITOR';
      $estado = $_POST['estado'] ?? 'ACTIVO';
      $pass = $_POST['contrasena'] ?? '';
      if (!$nombre || !$usuario || !$pass) { $error = 'Nombre, usuario y contraseña son obligatorios.'; }
      else {
        $data = [
          'nombre'=>$nombre,
          'usuario'=>$usuario,
          'correo'=>$correo,
          'contrasena'=>password_hash($pass, PASSWORD_DEFAULT),
          'rol'=>$rol,
          'estado'=>$estado
        ];
        User::create($data);
        header('Location: index.php?c=users&a=index'); exit;
      }
    }
    include __DIR__ . '/../views/users/create.php';
  }

  public function edit() {
    $this->requireAdmin();
    $id = (int)($_GET['id'] ?? 0);
    $user = User::find($id) ?? exit('No encontrado');
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $nombre = trim($_POST['nombre']);
      $usuario = trim($_POST['usuario']);
      $correo = trim($_POST['correo']);
      $rol = $_POST['rol'] ?? 'EDITOR';
      $estado = $_POST['estado'] ?? 'ACTIVO';
      $pass = $_POST['contrasena'] ?? '';
      $data = [
        'nombre'=>$nombre, 'usuario'=>$usuario, 'correo'=>$correo,
        'rol'=>$rol, 'estado'=>$estado, 'contrasena'=>$pass ? password_hash($pass, PASSWORD_DEFAULT) : null
      ];
      User::update($id, $data);
      header('Location: index.php?c=users&a=index'); exit;
    }
    include __DIR__ . '/../views/users/edit.php';
  }

  public function delete() {
    $this->requireAdmin();
    $id = (int)($_GET['id'] ?? 0);
    if ($id === Auth::user()['id']) { exit('No puedes eliminar tu propio usuario'); }
    User::delete($id);
    header('Location: index.php?c=users&a=index');
  }
}

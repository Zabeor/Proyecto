<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Session.php';

class Auth {
  public static function login(string $usuario, string $contrasena): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :u AND estado='ACTIVO'");
    $stmt->execute(['u' => $usuario]);
    $user = $stmt->fetch();
    if ($user && password_verify($contrasena, $user['contrasena'])) {
      Session::set('user', ['id' => $user['id'], 'nombre' => $user['nombre'], 'rol' => $user['rol']]);
      return true;
    }
    return false;
  }
  public static function check(): bool { return !!Session::get('user'); }
  public static function user() { return Session::get('user'); }
  public static function logout() { Session::destroy(); }
  public static function authorize(array $roles): bool {
    $u = self::user();
    return $u && in_array($u['rol'], $roles, true);
  }
}

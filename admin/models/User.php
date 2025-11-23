<?php
require_once __DIR__ . '/../../core/Database.php';

class User {
  public static function all(): array {
    $pdo = Database::getConnection();
    return $pdo->query("SELECT id, nombre, usuario, correo, rol, estado, creado_en FROM usuarios ORDER BY creado_en DESC")->fetchAll();
  }
  public static function find(int $id): ?array {
    $pdo = Database::getConnection();
    $s = $pdo->prepare("SELECT * FROM usuarios WHERE id=:id");
    $s->execute(['id'=>$id]);
    return $s->fetch() ?: null;
  }
  public static function create(array $data): int {
    $pdo = Database::getConnection();
    $sql = "INSERT INTO usuarios (nombre, usuario, correo, contrasena, rol, estado) 
            VALUES (:nombre, :usuario, :correo, :contrasena, :rol, :estado)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    return (int)$pdo->lastInsertId();
  }
  public static function update(int $id, array $data): bool {
    $pdo = Database::getConnection();

    $fields = [
        'nombre' => $data['nombre'],
        'usuario' => $data['usuario'],
        'correo' => $data['correo'],
        'rol' => $data['rol'],
        'estado' => $data['estado'],
        'id' => $id
    ];

    $sql = "UPDATE usuarios SET nombre=:nombre, usuario=:usuario, correo=:correo, rol=:rol, estado=:estado";

    if (!empty($data['contrasena'])) {
        $sql .= ", contrasena=:contrasena";
        $fields['contrasena'] = $data['contrasena'];
    }

    $sql .= " WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($fields);
}

  public static function delete(int $id): bool {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id=:id");
    return $stmt->execute(['id'=>$id]);
  }
}

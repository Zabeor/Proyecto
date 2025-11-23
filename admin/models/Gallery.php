<?php
require_once __DIR__ . '/../../core/Database.php';

class Gallery {
  public static function all(): array {
    $pdo = Database::getConnection();
    return $pdo->query("SELECT g.*, u.nombre AS autor FROM galeria g LEFT JOIN usuarios u ON g.autor_id=u.id ORDER BY g.fecha_subida DESC")->fetchAll();
  }
  public static function find(int $id): ?array {
    $pdo = Database::getConnection();
    $s = $pdo->prepare("SELECT * FROM galeria WHERE id=:id");
    $s->execute(['id'=>$id]);
    return $s->fetch() ?: null;
  }
  public static function create(array $data): int {
    $pdo = Database::getConnection();
    $sql = "INSERT INTO galeria (titulo, url_imagen, descripcion, autor_id) 
            VALUES (:titulo, :url_imagen, :descripcion, :autor_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    return (int)$pdo->lastInsertId();
  }
  public static function update(int $id, array $data): bool {
    $pdo = Database::getConnection();
    $sql = "UPDATE galeria SET titulo=:titulo, url_imagen=:url_imagen, descripcion=:descripcion WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $data['id'] = $id;
    return $stmt->execute($data);
  }
  public static function delete(int $id): bool {
    $pdo = Database::getConnection();
    $s = $pdo->prepare("DELETE FROM galeria WHERE id=:id");
    return $s->execute(['id'=>$id]);
  }
}

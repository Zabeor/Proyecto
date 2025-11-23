<?php
require_once __DIR__ . '/../../core/Database.php';

class Article {
  public static function all(): array {
    $pdo = Database::getConnection();
    return $pdo->query("SELECT a.*, u.nombre AS autor FROM articulos a JOIN usuarios u ON a.autor_id=u.id ORDER BY a.creado_en DESC")->fetchAll();
  }
  public static function published(int $limit = 10): array {
    $pdo = Database::getConnection();
    $s = $pdo->prepare("SELECT id, titulo, slug, contenido, imagen, fecha_publicacion 
                        FROM articulos WHERE estado='PUBLICADO' 
                        ORDER BY fecha_publicacion DESC LIMIT :lim");
    $s->bindValue(':lim', $limit, PDO::PARAM_INT);
    $s->execute();
    return $s->fetchAll();
  }
  public static function find(int $id): ?array {
    $pdo = Database::getConnection();
    $s = $pdo->prepare("SELECT * FROM articulos WHERE id=:id");
    $s->execute(['id'=>$id]);
    return $s->fetch() ?: null;
  }
  public static function findBySlug(string $slug): ?array {
    $pdo = Database::getConnection();
    $s = $pdo->prepare("SELECT * FROM articulos WHERE slug=:slug AND estado='PUBLICADO'");
    $s->execute(['slug'=>$slug]);
    return $s->fetch() ?: null;
  }
  public static function create(array $data): int {
    $pdo = Database::getConnection();
    $sql = "INSERT INTO articulos (titulo, slug, contenido, imagen, fecha_publicacion, estado, autor_id) 
            VALUES (:titulo, :slug, :contenido, :imagen, :fecha_publicacion, :estado, :autor_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    return (int)$pdo->lastInsertId();
  }
  public static function update(int $id, array $data): bool {
    $pdo = Database::getConnection();
    $sql = "UPDATE articulos SET titulo=:titulo, slug=:slug, contenido=:contenido, imagen=:imagen, 
            fecha_publicacion=:fecha_publicacion, estado=:estado WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $data['id'] = $id;
    return $stmt->execute($data);
  }
  public static function delete(int $id): bool {
    $pdo = Database::getConnection();
    $s = $pdo->prepare("DELETE FROM articulos WHERE id=:id");
    return $s->execute(['id'=>$id]);
  }
}

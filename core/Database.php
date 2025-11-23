<?php
class Database {
  private static $pdo;
  public static function getConnection() {
    if (!self::$pdo) {
      $c = include __DIR__ . '/config.php';
      $dsn = "mysql:host={$c['db']['host']};dbname={$c['db']['name']};charset={$c['db']['charset']}";
      self::$pdo = new PDO($dsn, $c['db']['user'], $c['db']['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
      ]);
    }
    return self::$pdo;
  }
}

<?php
class Session {
  public static function start() {
    $cfg = include __DIR__ . '/config.php';
    session_name($cfg['app']['session_name']);
    if (session_status() === PHP_SESSION_NONE) session_start();
  }
  public static function get($key) { return $_SESSION[$key] ?? null; }
  public static function set($key, $val) { $_SESSION[$key] = $val; }
  public static function destroy() { session_destroy(); }
}

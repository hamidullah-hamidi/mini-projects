<?php 
 if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
define('ROLES', [
  "admin" => ["dashboard.php",],
  "editor" => ["dashboard.php"],
]);
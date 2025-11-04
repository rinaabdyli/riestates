<?php
require 'includes/config.php';
require 'includes/auth.php';
if (!isAdmin()) { header('Location: /login.php'); exit; }
$id = isset($_GET['id'])?intval($_GET['id']):0;
if ($id) {
  $stmt = $pdo->prepare('UPDATE properties SET approved=1 WHERE id=:id'); $stmt->execute([':id'=>$id]);
}
header('Location: /dashboard.php'); exit;

<?php
require 'includes/config.php';
require 'includes/auth.php';
if (!isAdmin()) { header('Location: /login.php'); exit; }
$id = isset($_GET['id'])?intval($_GET['id']):0;
$stmt = $pdo->prepare('SELECT image FROM properties WHERE id=:id'); $stmt->execute([':id'=>$id]); $p = $stmt->fetch(PDO::FETCH_ASSOC);
if ($p) {
  if (!empty($p['image']) && file_exists(__DIR__.'/'.$p['image'])) unlink(__DIR__.'/'.$p['image']);
  $pdo->prepare('DELETE FROM properties WHERE id=:id')->execute([':id'=>$id]);
}
header('Location: /dashboard.php'); exit;

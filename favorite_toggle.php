<?php
require 'includes/config.php';
require 'includes/auth.php';
header('Content-Type: application/json');
if (empty($_SESSION['user'])) {
  echo json_encode(['error'=>'Duhet të jeni i kyçur.']); exit;
}
$uid = $_SESSION['user']['id'];
$pid = isset($_POST['property_id'])?intval($_POST['property_id']):0;
if (!$pid) { echo json_encode(['error'=>'ID pronës e gabuar.']); exit; }
$stmt = $pdo->prepare('SELECT id FROM favorites WHERE user_id=:u AND property_id=:p');
$stmt->execute([':u'=>$uid,':p'=>$pid]);
$f = $stmt->fetch();
if ($f) {
  $pdo->prepare('DELETE FROM favorites WHERE id=:id')->execute([':id'=>$f['id']]);
  echo json_encode(['status'=>'ok','action'=>'removed']);
} else {
  $pdo->prepare('INSERT INTO favorites (user_id,property_id) VALUES (:u,:p)')->execute([':u'=>$uid,':p'=>$pid]);
  echo json_encode(['status'=>'ok','action'=>'added']);
}

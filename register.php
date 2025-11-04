<?php
require 'includes/config.php';
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $email = trim($_POST['email'] ?? '');
  if ($username==='' || $password==='') {
    $errors[] = 'Plotësoni përdoruesin dhe fjalëkalimin.';
  } else {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u LIMIT 1'); $stmt->execute([':u'=>$username]);
    if ($stmt->fetch()) { $errors[] = 'Përdoruesi ekziston.'; }
    else {
      $stmt = $pdo->prepare('INSERT INTO users (username,password,email) VALUES (:u,:p,:e)');
      $stmt->execute([':u'=>$username,':p'=>$password,':e'=>$email]);
      header('Location: /login.php'); exit;
    }
  }
}
require 'includes/header.php';
?>
<div class="form-card">
  <h2>Regjistrohu</h2>
  <?php foreach($errors as $e): ?><div style="color:#b91c1c;margin-bottom:8px"><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
  <form method="POST">
    <label>Përdoruesi</label><input type="text" name="username" required>
    <label>Email (opsional)</label><input type="text" name="email">
    <label>Fjalëkalimi</label><input type="password" name="password" required>
    <div style="margin-top:10px"><button class="btn" type="submit">Regjistrohu</button></div>
  </form>
</div>
<?php require 'includes/footer.php'; ?>

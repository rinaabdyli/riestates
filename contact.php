<?php
require 'includes/config.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $message = trim($_POST['message'] ?? '');
  if ($name && $email && $message) {
    $pdo->prepare('INSERT INTO contact_messages (name,email,message) VALUES (:n,:e,:m)')->execute([':n'=>$name,':e'=>$email,':m'=>$message]);
    $sent = true;
  }
}
require 'includes/header.php';
?>
<div class="form-card">
  <h2>Kontakt</h2>
  <?php if($sent) echo '<div style="color:green">Mesazhi u dërgua. Faleminderit!</div>'; ?>
  <form method="POST">
    <label>Emri</label><input type="text" name="name" required>
    <label>Email</label><input type="text" name="email" required>
    <label>Mesazhi</label><textarea name="message" rows="4" required></textarea>
    <div style="margin-top:10px"><button class="btn gold" type="submit">Dërgo</button></div>
  </form>
</div>
<?php require 'includes/footer.php'; ?>

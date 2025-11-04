<?php
require 'includes/config.php';
require 'includes/auth.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $errors[] = 'Plotësoni të dy fushat.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $stmt->execute([':u'=>$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && $password === $user['password']) { // plaintext for school project
            $_SESSION['user'] = ['id'=>$user['id'],'username'=>$user['username'],'role'=>$user['role']];
            header('Location: /'); exit;
        } else {
            $errors[] = 'Kredencialet nuk jane te sakta.';
        }
    }
}
require 'includes/header.php';
?>
<div class="form-card">
  <h2>Hyr</h2>
  <?php foreach($errors as $e): ?><div style="color:#b91c1c;margin-bottom:8px"><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
  <form method="POST">
    <label>Përdoruesi</label><input type="text" name="username" required>
    <label>Fjalëkalimi</label><input type="password" name="password" required>
    <div style="margin-top:10px"><button class="btn" type="submit">Hyr</button></div>
  </form>
  <p style="margin-top:8px">Nuk keni llogari? <a href="register.php">Regjistrohu</a></p>
</div>
<?php require 'includes/footer.php'; ?>

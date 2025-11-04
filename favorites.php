<?php
require 'includes/config.php';
require 'includes/auth.php';
if (empty($_SESSION['user'])) { header('Location: /login.php'); exit; }
require 'includes/header.php';
$stmt = $pdo->prepare('SELECT p.* FROM properties p JOIN favorites f ON f.property_id=p.id WHERE f.user_id=:u AND p.approved=1 ORDER BY f.created_at DESC');
$stmt->execute([':u'=>$_SESSION['user']['id']]);
$props = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="form-card">
  <h2>Pronat e mia të preferuara</h2>
  <?php if(!$props) echo '<p>Nuk keni prona të preferuara.</p>'; ?>
  <div class="properties-grid">
    <?php foreach($props as $p): ?>
      <article class="card">
        <a href="property.php?id=<?php echo $p['id']; ?>"><img src="<?php echo htmlspecialchars($p['image'] ? '/'.ltrim($p['image'],'/') : '/img/sample-placeholder.jpg'); ?>" alt=""></a>
        <div class="card-body">
          <h3><?php echo htmlspecialchars($p['title']); ?></h3>
          <div class="meta"><?php echo htmlspecialchars($p['city']); ?></div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
<?php require 'includes/footer.php'; ?>

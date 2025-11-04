<?php
require 'includes/config.php';
require 'includes/auth.php';
require 'includes/header.php';

// search & filters
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$type = isset($_GET['type']) ? trim($_GET['type']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$params = [];
$sql = "SELECT * FROM properties WHERE approved=1";
if ($q !== '') {
  $sql .= " AND (title LIKE :q OR city LIKE :q)";
  $params[':q'] = "%$q%";
}
if ($type !== '') {
  $sql .= " AND type = :type";
  $params[':type'] = $type;
}
if ($category !== '') {
  $sql .= " AND category = :category";
  $params[':category'] = $category;
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="hero">
  <div>
    <h1>RieEstates — Gjej pronën si ëndërr</h1>
    <p class="meta">Shfleto prona për qira dhe shitje.</p>
    <div class="search-bar">
      <form method="GET" action="index.php" style="display:flex;gap:8px;width:100%">
        <input type="text" name="q" placeholder="Kërko (qytet, titull...)" value="<?php echo htmlspecialchars($q); ?>">
        <select name="type">
          <option value="">Të gjitha</option>
          <option value="Qira" <?php if($type=='Qira') echo 'selected'; ?>>Qira</option>
          <option value="Shitje" <?php if($type=='Shitje') echo 'selected'; ?>>Shitje</option>
        </select>
        <select name="category">
          <option value="">Të gjitha kategoritë</option>
          <option <?php if($category=='Banese') echo 'selected'; ?>>Banese</option>
          <option <?php if($category=='Shtepi') echo 'selected'; ?>>Shtepi</option>
          <option <?php if($category=='Toke') echo 'selected'; ?>>Toke</option>
        </select>
        <button class="btn" type="submit">Kërko</button>
      </form>
    </div>
  </div>
  <div style="min-width:140px;">
    <img src="/img/logo.png" alt="logo" style="max-width:140px">
  </div>
</section>

<div class="properties-grid">
  <?php foreach($properties as $p): ?>
    <article class="card">
      <a href="property.php?id=<?php echo $p['id']; ?>"><img src="<?php echo htmlspecialchars($p['image'] ? '/'.ltrim($p['image'],'/') : '/img/sample-placeholder.jpg'); ?>" alt=""></a>
      <div class="card-body">
        <h3><?php echo htmlspecialchars($p['title']); ?></h3>
        <div class="meta"><?php echo htmlspecialchars($p['city']); ?> • <?php echo intval($p['beds']); ?> dhoma • <?php echo intval($p['size']); ?> m²</div>
        <div class="price"><?php echo ($p['type']=='Qira') ? htmlspecialchars($p['price']).' €/muaj' : htmlspecialchars($p['price']).' €'; ?></div>
        <div style="margin-top:10px">
          <a class="btn" href="property.php?id=<?php echo $p['id']; ?>">Shiko më shumë</a>
          <?php if(!empty($_SESSION['user'])): ?>
            <button class="favorite-toggle favorite" data-id="<?php echo $p['id']; ?>"><?php
              $u = $_SESSION['user']['id'];
              $stmtf = $pdo->prepare('SELECT id FROM favorites WHERE user_id=:u AND property_id=:p');
              $stmtf->execute([':u'=>$u,':p'=>$p['id']]);
              echo $stmtf->fetch() ? 'Heq nga të preferuarat' : 'Shto te të preferuarat';
            ?></button>
          <?php endif; ?>
        </div>
      </div>
    </article>
  <?php endforeach; ?>

  <?php if(count($properties)===0): ?>
    <div class="form-card">Nuk u gjet asnjë pronë.</div>
  <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>

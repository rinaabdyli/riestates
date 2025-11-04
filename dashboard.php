<?php
require 'includes/config.php';
require 'includes/auth.php';
if (!isAdmin()) { header('Location: /login.php'); exit; }
require 'includes/header.php';

$pending = $pdo->query('SELECT * FROM properties WHERE approved=0 ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
$all = $pdo->query('SELECT * FROM properties ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="form-card">
  <h2>Paneli i Adminit</h2>
  <p>Pronat në pritje për aprovim:</p>
  <?php if(!$pending) echo '<p>Nuk ka prona në pritje.</p>'; else { ?>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr><th>ID</th><th>Titulli</th><th>Përdoruesi</th><th>Veprime</th></tr></thead>
      <tbody>
        <?php foreach($pending as $p): ?>
          <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo htmlspecialchars($p['title']); ?></td>
            <td><?php echo htmlspecialchars($p['user_id']); ?></td>
            <td>
              <a href="approve.php?id=<?php echo $p['id']; ?>">Aprovo</a> |
              <a href="delete_property.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Fshi?')">Fshi</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php } ?>

  <h3 style="margin-top:18px">Të gjitha pronat</h3>
  <table style="width:100%;border-collapse:collapse">
    <thead><tr><th>ID</th><th>Titulli</th><th>Qyteti</th><th>Çmimi</th><th>Veprime</th></tr></thead>
    <tbody>
      <?php foreach($all as $p): ?>
      <tr>
        <td><?php echo $p['id']; ?></td>
        <td><?php echo htmlspecialchars($p['title']); ?></td>
        <td><?php echo htmlspecialchars($p['city']); ?></td>
        <td><?php echo htmlspecialchars($p['price']); ?></td>
        <td><a href="edit_property.php?id=<?php echo $p['id']; ?>">Edit</a> | <a href="delete_property.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Fshi?')">Fshi</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require 'includes/footer.php'; ?>

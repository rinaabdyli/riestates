<?php
require 'includes/config.php';
require 'includes/auth.php';
require 'includes/header.php';
$id = isset($_GET['id'])?intval($_GET['id']):0;
$stmt = $pdo->prepare('SELECT * FROM properties WHERE id = :id AND approved=1');
$stmt->execute([':id'=>$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) {
  echo '<div class="form-card">Pronë nuk u gjet ose nuk është pranuar nga admini ende.</div>';
  require 'includes/footer.php';
  exit;
}
?>
<div class="form-card">
  <h2><?php echo htmlspecialchars($p['title']); ?></h2>
  <p class="meta"><?php echo htmlspecialchars($p['city']); ?> • <?php echo intval($p['beds']); ?> dhoma • <?php echo intval($p['baths']); ?> banjo • <?php echo intval($p['size']); ?> m²</p>
  <img src="<?php echo htmlspecialchars($p['image'] ? '/'.ltrim($p['image'],'/') : '/img/sample-placeholder.jpg'); ?>" alt="" style="width:100%;max-height:420px;object-fit:cover;border-radius:8px;margin-top:12px">
  <div style="margin-top:12px"><strong>Çmimi:</strong> <?php echo ($p['type']=='Qira') ? $p['price'].' €/muaj' : $p['price'].' €'; ?></div>
  <div style="margin-top:12px"><p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p></div>

  <div id="map" class="map"></div>

  <script>
    // Initialize map after Google Maps script is loaded
    function gmInit(){ initMap(<?php echo json_encode($p['lat']); ?>, <?php echo json_encode($p['lng']); ?>, 'map'); }
  </script>
  <?php if(defined('GOOGLE_MAPS_API_KEY') && GOOGLE_MAPS_API_KEY && GOOGLE_MAPS_API_KEY !== 'YOUR_GOOGLE_MAPS_API_KEY_HERE'): ?>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>&callback=gmInit"></script>
  <?php else: ?>
    <div style="margin-top:10px;color:#666">(Përdor embed Google Maps nëse nuk ke API key)</div>
  <?php endif; ?>

  <div style="margin-top:12px"><a class="btn gold" href="mailto:rina@example.com?subject=Interes per pronen <?php echo urlencode($p['title']); ?>">Kontakto Agjentin</a></div>
</div>
<?php require 'includes/footer.php'; ?>

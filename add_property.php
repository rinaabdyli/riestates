<?php
require 'includes/config.php';
require 'includes/auth.php';
if (empty($_SESSION['user'])) { header('Location: /login.php'); exit; }
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $title = trim($_POST['title'] ?? '');
  if ($title==='') $errors[]='Titulli kërkohet.';
  $description = trim($_POST['description'] ?? '');
  $city = trim($_POST['city'] ?? '');
  $price = floatval($_POST['price'] ?? 0);
  $type = $_POST['type'] ?? 'Shitje';
  $category = $_POST['category'] ?? 'Banese';
  $beds = intval($_POST['beds'] ?? 0);
  $baths = intval($_POST['baths'] ?? 0);
  $size = intval($_POST['size'] ?? 0);
  $lat = floatval($_POST['lat'] ?? 0);
  $lng = floatval($_POST['lng'] ?? 0);

  $imagePath = '';
  if (!empty($_FILES['image']['name'])) {
    $uploadDir = __DIR__ . '/img/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (!in_array(strtolower($ext), $allowed)) $errors[]='Format i fotos jo i lejuar.';
    else {
      $new = time().'_'.bin2hex(random_bytes(6)).'.'.$ext;
      $dest = $uploadDir.$new;
      if (move_uploaded_file($_FILES['image']['tmp_name'],$dest)) $imagePath = 'img/uploads/'.$new;
      else $errors[]='Ngarkimi i fotos dështoi.';
    }
  }

  if (count($errors)===0) {
    $stmt = $pdo->prepare('INSERT INTO properties (user_id,title,description,city,price,type,category,beds,baths,size,lat,lng,image,approved) VALUES (:uid,:title,:desc,:city,:price,:type,:category,:beds,:baths,:size,:lat,:lng,:image,0)');
    $stmt->execute([':uid'=>$_SESSION['user']['id'],':title'=>$title,':desc'=>$description,':city'=>$city,':price'=>$price,':type'=>$type,':category'=>$category,':beds'=>$beds,':baths'=>$baths,':size'=>$size,':lat'=>$lat,':lng'=>$lng,':image'=>$imagePath]);
    echo '<div class="form-card">Prona u shtua dhe do të shfaqet pasi admini ta aprovojë.</div>';
  }
}
require 'includes/header.php';
?>
<div class="form-card">
  <h2>Shto pronë</h2>
  <?php foreach($errors as $e): ?><div style="color:#b91c1c;margin-bottom:8px"><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
  <form method="POST" enctype="multipart/form-data">
    <label>Titulli</label><input type="text" name="title" required>
    <label>Përshkrimi</label><textarea name="description" rows="4"></textarea>
    <label>Qyteti</label><input type="text" name="city">
    <label>Çmimi</label><input type="number" step="0.01" name="price">
    <label>Lloji</label><select name="type"><option>Shitje</option><option>Qira</option></select>
    <label>Kategoria</label><select name="category"><option>Banese</option><option>Shtepi</option><option>Toke</option></select>
    <label>Dhoma</label><input type="number" name="beds">
    <label>Banjo</label><input type="number" name="baths">
    <label>Madhesia (m²)</label><input type="number" name="size">
    <label>Latitude</label><input type="text" name="lat" placeholder="42.66">
    <label>Longitude</label><input type="text" name="lng" placeholder="21.16">
    <label>Foto</label><input type="file" name="image" accept="image/*">
    <div style="margin-top:10px"><button class="btn" type="submit">Shto pronën (dërgo për aprovim)</button></div>
  </form>
</div>
<?php require 'includes/footer.php'; ?>

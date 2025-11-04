<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="sq">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>RieEstates - Patundshmëri</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <div class="logo">
        <a href="/"><img src="/img/logo.png" alt="RieEstates" height="48"></a>
      </div>
      <nav class="main-nav">
        <a href="/">Kryefaqja</a>
        <a href="/rrethnesh.php">Rreth Nesh</a>
        <a href="/kontakt.php">Kontakt</a>
        <?php if(!empty($_SESSION['user'])): ?>
          <a href="/dashboard.php">Paneli</a>
          <a href="/favorites.php">Të preferuarat</a>
          <a href="/logout.php">Dil (<?php echo htmlspecialchars($_SESSION['user']['username']); ?>)</a>
        <?php else: ?>
          <a href="/login.php">Hyr / Regjistrohu</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">

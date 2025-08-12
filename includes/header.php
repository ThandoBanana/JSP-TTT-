<?php
if (!isset($pageTitle)) { $pageTitle = 'SonicCrate'; }
require_once __DIR__ . '/../data.php';
$activePage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle); ?> | SonicCrate</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/public/css/styles.css" />
</head>
<body>
  <header class="site-header">
    <nav class="navbar">
      <div class="nav-left">
        <a href="/browse.php" class="cart-link" aria-label="Cart">
          <span class="cart-icon">🛒</span>
          <span class="cart-count" id="cartCount">0</span>
        </a>
        <ul class="nav-links">
          <li><a class="<?php echo $activePage==='index.php'?'active':''; ?>" href="/index.php">Home</a></li>
          <li><a class="<?php echo $activePage==='browse.php'?'active':''; ?>" href="/browse.php">Browse</a></li>
          <li><a class="<?php echo $activePage==='free.php'?'active':''; ?>" href="/free.php">Free Sounds</a></li>
          <li><a class="<?php echo $activePage==='pricing.php'?'active':''; ?>" href="/pricing.php">Pricing</a></li>
          <li><a class="<?php echo $activePage==='auth.php'?'active':''; ?>" href="/auth.php">Sign In</a></li>
        </ul>
      </div>
      <div class="nav-right">
        <a href="/index.php" class="logo" aria-label="SonicCrate">
          <?php echo file_get_contents(__DIR__ . '/../public/images/logo.svg'); ?>
        </a>
      </div>
    </nav>
  </header>
  <main class="page-content">
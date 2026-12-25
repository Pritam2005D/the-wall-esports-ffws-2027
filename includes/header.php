<?php
$page = $page ?? '';
$base = $base ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#05070B">
  <title>The Wall Esports — FFWS INDIA 2027</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
</head>
<body>
  <div class="scanline"></div>
  <header class="hud-header">
    <nav class="hud-nav" aria-label="Primary navigation">
      <a class="brand" href="<?= $base ?>index.php" aria-label="The Wall Esports home">
        <span class="brand-mark">TW</span>
        <span><strong>THE WALL</strong><small>ESPORTS // FFWS INDIA 2027</small></span>
      </a>
      <button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <div class="nav-links">
        <a class="<?= $page === 'home' ? 'active' : '' ?>" href="<?= $base ?>index.php">COMMAND</a>
        <a class="<?= $page === 'register' ? 'active' : '' ?>" href="<?= $base ?>register.php">REGISTER</a>
        <a class="<?= $page === 'leaderboard' ? 'active' : '' ?>" href="<?= $base ?>leaderboard.php">STANDINGS</a>
        <a class="<?= $page === 'calculator' ? 'active' : '' ?>" href="<?= $base ?>calculator.php">CALCULATOR</a>
        <a class="nav-admin" href="<?= $base ?>admin/login.php">CONTROL</a>
      </div>
    </nav>
  </header>
  <main>

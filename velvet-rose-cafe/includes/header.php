<?php
// Each page sets $page (e.g. 'menu') and $pageTitle before including this file
function navClass($name, $page) { return $name === $page ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | Velvet Rose Café</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Gloock&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/<?= $page ?>.css">
</head>
<body id="top">
<header class="navbar">
  <div class="container nav-inner">
    <a href="index.php" class="logo">Velvet Rose <span>café</span></a>
    <button class="nav-toggle" aria-label="Open menu" aria-expanded="false">☰</button>
    <nav aria-label="Main">
      <ul class="nav-menu">
        <li><a href="index.php" class="<?= navClass('index', $page) ?>">Home</a></li>
        <li class="dropdown">
          <a href="menu.php" class="<?= navClass('menu', $page) ?>">Menu ▾</a>
          <ul class="dropdown-menu">
            <li><a href="menu.php#coffee">Hot coffee</a></li>
            <li><a href="menu.php#cold">Cold drinks</a></li>
            <li><a href="menu.php#desserts">Desserts</a></li>
            <li><a href="menu.php#breakfast">Breakfast</a></li>
          </ul>
        </li>
        <li><a href="about.php" class="<?= navClass('about', $page) ?>">About</a></li>
        <li><a href="gallery.php" class="<?= navClass('gallery', $page) ?>">Gallery</a></li>
        <li><a href="contact.php" class="<?= navClass('contact', $page) ?>">Book a table</a></li>
      </ul>
    </nav>
  </div>
</header>
<div class="awning" aria-hidden="true"></div>
<main>

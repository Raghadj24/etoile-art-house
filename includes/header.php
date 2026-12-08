<?php require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Étoile — Art for the soul';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Discover expressive paintings and timeless art at Étoile Art Gallery.">
<title><?= e($pageTitle) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="announcement">ART THAT MAKES A SPACE FEEL LIKE YOURS <span>✦</span> WORLDWIDE ART, PERSONAL STORIES</div>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">✳</span><span>ÉTOILE<small>THE ART HOUSE</small></span></a>
<button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
<nav class="main-nav"><a href="index.php">Home</a><a href="gallery.php">The gallery</a><a href="index.php#story">Our story</a><a href="index.php#contact">Contact</a></nav>
<a class="cart-link" href="cart.php">Bag <span><?= cart_count() ?></span></a></header>
<?php if ($flash = get_flash()): ?><div class="flash"><?= e($flash) ?></div><?php endif; ?>
<main>

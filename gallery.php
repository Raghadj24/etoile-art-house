<?php
require_once 'includes/db.php'; require_once 'includes/functions.php';
$pageTitle = 'The Gallery — Étoile';
$q = trim($_GET['q'] ?? ''); $category = trim($_GET['category'] ?? '');
$sql = "SELECT * FROM paintings WHERE active=1"; $params=[];
if ($q !== '') { $sql .= " AND (title LIKE ? OR description LIKE ? OR artist LIKE ?)"; $params = array_merge($params,["%$q%","%$q%","%$q%"]); }
if ($category !== '') { $sql .= " AND category=?"; $params[]=$category; }
$sql .= " ORDER BY featured DESC, created_at DESC";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $paintings=$stmt->fetchAll();
$categories=$pdo->query("SELECT DISTINCT category FROM paintings WHERE active=1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
require 'includes/header.php';
?>
<section class="page-hero"><p class="eyebrow">THE COLLECTION</p><h1>Find your <em>feeling.</em></h1><p>Artworks for curious eyes and thoughtful spaces.</p></section>
<section class="gallery-section section-wrap"><form class="filters" method="get"><label class="search-box"><span>⌕</span><input type="search" name="q" value="<?= e($q) ?>" placeholder="Search artworks..."></label><select name="category" aria-label="Filter by category"><option value="">All categories</option><?php foreach($categories as $cat): ?><option value="<?= e($cat) ?>" <?= $category===$cat?'selected':'' ?>><?= e($cat) ?></option><?php endforeach; ?></select><button class="button button-dark" type="submit">Filter</button><?php if($q || $category): ?><a class="clear-link" href="gallery.php">Clear</a><?php endif; ?></form>
<p class="result-count"><?= count($paintings) ?> artwork<?= count($paintings)===1?'':'s' ?> to discover</p><div class="art-grid gallery-grid">
<?php foreach($paintings as $art): ?><article class="art-card"><a class="art-image" href="artwork.php?id=<?= (int)$art['id'] ?>"><img loading="lazy" src="<?= e(image_url($art['image'])) ?>" alt="<?= e($art['title']) ?>"><span class="image-arrow">↗</span></a><div class="art-meta"><div><p class="art-category"><?= e($art['category']) ?></p><h3><a href="artwork.php?id=<?= (int)$art['id'] ?>"><?= e($art['title']) ?></a></h3></div><strong><?= money($art['price']) ?></strong></div></article><?php endforeach; ?>
<?php if(!$paintings): ?><p class="empty-state">No artworks found. Try another search or category.</p><?php endif; ?></div></section>
<?php require 'includes/footer.php'; ?>

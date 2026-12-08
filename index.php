<?php
require_once 'includes/db.php'; require_once 'includes/functions.php';
$pageTitle = 'Étoile — Art for the soul';
$stmt = $pdo->query("SELECT * FROM paintings WHERE featured = 1 AND active = 1 ORDER BY created_at DESC LIMIT 3");
$featured = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="hero"><div class="hero-image" role="img" aria-label="Expressive impressionist landscape painting"></div><div class="hero-shade"></div><div class="hero-content"><p class="eyebrow">A LITTLE WONDER FOR YOUR WALLS</p><h1>Let your walls<br>tell a <em>story.</em></h1><p class="hero-copy">Expressive art, thoughtful details, and pieces that make you feel something.</p><a class="button button-gold" href="gallery.php">Explore the collection <span>↗</span></a><div class="hero-note">CURATED WITH FEELING · COLLECTED WITH LOVE</div></div><div class="hero-side-note">ART IS A WAY OF FEELING</div></section>
<section class="intro section-wrap"><p class="eyebrow">THE ÉTOILE POINT OF VIEW</p><h2>Not just something<br>to <em>look at.</em></h2><p>Art can change the feeling of a room. Find the piece that feels like it has been waiting for you.</p></section>
<section class="featured section-wrap"><div class="section-heading"><div><p class="eyebrow">A FEW CURRENT FAVOURITES</p><h2>Collected <em>moments</em></h2></div><a class="text-link" href="gallery.php">View all artworks ↗</a></div><div class="art-grid">
<?php if ($featured): foreach ($featured as $art): ?>
<article class="art-card"><a class="art-image" href="artwork.php?id=<?= (int)$art['id'] ?>"><img src="<?= e(image_url($art['image'])) ?>" alt="<?= e($art['title']) ?>"><span class="image-arrow">↗</span></a><div class="art-meta"><div><p class="art-category"><?= e($art['category']) ?></p><h3><a href="artwork.php?id=<?= (int)$art['id'] ?>"><?= e($art['title']) ?></a></h3></div><strong><?= money($art['price']) ?></strong></div></article>
<?php endforeach; else: ?><p class="empty-state">Your featured collection is waiting to be curated. Add artworks from the studio dashboard.</p><?php endif; ?>
</div></section>
<section class="manifesto" id="story"><div class="manifesto-image"></div><div class="manifesto-copy"><p class="eyebrow">A NOTE FROM THE ART HOUSE</p><h2>Made to be felt.<br><em>Chosen by you.</em></h2><p>We believe the best art does more than fill an empty wall. It brings back a memory, starts a conversation, or makes an ordinary Tuesday feel a little more magical.</p><a class="text-link" href="gallery.php">Find your piece ↗</a></div></section>
<section class="quote-band"><span>✳</span><p>“I dream my painting and I paint my dream.”</p><small>— VINCENT VAN GOGH</small></section>
<section class="newsletter section-wrap"><p class="eyebrow">A LITTLE ART IN YOUR INBOX</p><h2>Stay close to <em>beautiful things.</em></h2><p>New collections and studio notes, occasionally. No noise.</p><a class="button button-dark" href="mailto:hello@etoile.example">Say hello ↗</a></section>
<?php require 'includes/footer.php'; ?>

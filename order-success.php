<?php require_once 'includes/functions.php';$id=(int)($_GET['id']??0);$pageTitle='Thank you — Étoile';require 'includes/header.php'; ?>
<section class="success-page"><span>✳</span><p class="eyebrow">A NEW STORY BEGINS</p><h1>Thank you for<br><em>choosing art.</em></h1><p>Your order request <strong>#<?= $id ?></strong> has been received. The gallery will contact you to confirm the details.</p><a class="button button-dark" href="gallery.php">Back to the gallery</a></section>
<?php require 'includes/footer.php'; ?>

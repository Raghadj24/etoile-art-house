<?php
require_once 'includes/db.php'; require_once 'includes/functions.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $action=$_POST['action']??''; $id=(int)($_POST['painting_id']??0);
 if($action==='add' && $id>0){$s=$pdo->prepare("SELECT id,stock FROM paintings WHERE id=? AND active=1");$s->execute([$id]);$p=$s->fetch();if($p){$qty=max(1,(int)($_POST['quantity']??1));$_SESSION['cart'][$id]=min((int)$p['stock'],($_SESSION['cart'][$id]??0)+$qty);setting_flash('Added to your bag.');}else{setting_flash('That artwork is unavailable.');}}
 if($action==='update'){foreach(($_POST['quantities']??[]) as $pid=>$qty){$pid=(int)$pid;$qty=(int)$qty;if($qty<1){unset($_SESSION['cart'][$pid]);}else{$_SESSION['cart'][$pid]=min(99,$qty);}}setting_flash('Your bag has been updated.');}
 if($action==='remove'){unset($_SESSION['cart'][$id]);setting_flash('Artwork removed from your bag.');}
 header('Location: cart.php');exit;
}
$cart=$_SESSION['cart']??[];$items=[];$total=0;
if($cart){$ids=array_map('intval',array_keys($cart));$marks=implode(',',array_fill(0,count($ids),'?'));$s=$pdo->prepare("SELECT * FROM paintings WHERE id IN ($marks) AND active=1");$s->execute($ids);$items=$s->fetchAll();foreach($items as $item){$total+=(float)$item['price']*(int)$cart[$item['id']];}}
$pageTitle='Your Bag — Étoile';require 'includes/header.php';
?>
<section class="page-hero compact"><p class="eyebrow">YOUR LITTLE COLLECTION</p><h1>Your <em>bag.</em></h1></section><section class="cart-section section-wrap">
<?php if(!$items): ?><div class="empty-cart"><span>✳</span><h2>Your bag is waiting for art.</h2><p>Find a piece that makes you feel something.</p><a class="button button-dark" href="gallery.php">Explore the gallery</a></div><?php else: ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update"><div class="cart-layout"><div class="cart-items"><?php foreach($items as $item): ?><article class="cart-item"><img src="<?= e(image_url($item['image'])) ?>" alt="<?= e($item['title']) ?>"><div class="cart-item-info"><p class="art-category"><?= e($item['category']) ?></p><h3><?= e($item['title']) ?></h3><strong><?= money($item['price']) ?></strong><label>Qty <input type="number" name="quantities[<?= (int)$item['id'] ?>]" min="0" max="<?= max(1,(int)$item['stock']) ?>" value="<?= (int)$cart[$item['id']] ?>"></label></div><button class="remove-button" type="submit" form="remove-<?= (int)$item['id'] ?>">Remove</button></article><?php endforeach; ?></div><aside class="order-summary"><p class="eyebrow">A LITTLE SUMMARY</p><h2>Your order</h2><div class="summary-row"><span>Subtotal</span><strong><?= money($total) ?></strong></div><div class="summary-row"><span>Shipping</span><span>Confirmed after order</span></div><div class="summary-total"><span>Total</span><strong><?= money($total) ?></strong></div><button class="button button-outline" type="submit">Update bag</button><a class="button button-dark full-button" href="checkout.php">Continue to checkout ↗</a><small>Shipping costs will be confirmed with you before fulfilment.</small></aside></div></form>
<?php foreach($items as $item): ?><form id="remove-<?= (int)$item['id'] ?>" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="painting_id" value="<?= (int)$item['id'] ?>"></form><?php endforeach; ?>
<?php endif; ?></section>
<?php require 'includes/footer.php'; ?>

<?php
require_once __DIR__.'/config/database.php';require_once __DIR__.'/includes/auth.php';require_login();
$pageTitle='Stock movements';$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$pid=(int)($_POST['product_id']??0);$type=$_POST['movement_type']??'';$qty=filter_var($_POST['quantity']??null,FILTER_VALIDATE_INT);$note=trim($_POST['note']??'');
 if(!$pid||!in_array($type,['purchase','sale','adjustment'],true)||$qty===false||$qty<1)$errors[]='Choose a product, movement type and a quantity greater than zero.';
 if(!$errors){
  try{$pdo->beginTransaction();$s=$pdo->prepare('SELECT quantity FROM products WHERE id=? FOR UPDATE');$s->execute([$pid]);$p=$s->fetch();if(!$p)throw new RuntimeException('Product not found.');
   $newQty=$type==='purchase'?(int)$p['quantity']+$qty:($type==='sale'?(int)$p['quantity']-$qty:$qty);
   if($newQty<0)throw new RuntimeException('This sale exceeds the available stock.');
   $u=$pdo->prepare('UPDATE products SET quantity=? WHERE id=?');$u->execute([$newQty,$pid]);
   $m=$pdo->prepare('INSERT INTO stock_movements(product_id,movement_type,quantity,note) VALUES(?,?,?,?)');$m->execute([$pid,$type,$qty,$note?:null]);$pdo->commit();$_SESSION['flash']='Stock movement recorded successfully.';header('Location: movements.php');exit;
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$errors[]=$e instanceof RuntimeException?$e->getMessage():'Could not record movement. Please try again.';}
 }
}
$products=$pdo->query('SELECT id,name,sku,quantity FROM products ORDER BY name')->fetchAll();
$rows=$pdo->query('SELECT m.*,p.name AS product_name,p.sku FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.created_at DESC,m.id DESC LIMIT 50')->fetchAll();
require __DIR__.'/includes/header.php';
?>
<div class="movement-layout"><article class="panel"><div class="panel-heading"><div><h3>Record a movement</h3><p>Update stock when goods are received, sold or adjusted.</p></div></div>
<?php if($errors): ?><div class="error"><?php foreach($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="movement-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label>Product</label><select name="product_id" required><option value="">Select a product</option><?php foreach($products as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?> (<?= e($p['sku']) ?> · <?= (int)$p['quantity'] ?> in stock)</option><?php endforeach; ?></select></div><div class="field"><label>Movement type</label><select name="movement_type" required><option value="purchase">Purchase / Stock in</option><option value="sale">Sale / Stock out</option><option value="adjustment">Set stock quantity</option></select></div><div class="field"><label>Quantity</label><input type="number" name="quantity" min="1" step="1" required placeholder="Enter quantity"></div><div class="field"><label>Note (optional)</label><input name="note" maxlength="255" placeholder="e.g. Supplier delivery or customer sale"></div><button class="btn primary" type="submit">Record movement</button></form></article><aside class="tip-card"><span class="tip-icon">↕</span><h3>Stock movement rules</h3><p><strong>Purchase:</strong> adds units to stock.</p><p><strong>Sale:</strong> removes units and prevents negative stock.</p><p><strong>Adjustment:</strong> sets the exact stock quantity entered.</p></aside></div>
<article class="panel history-panel"><div class="panel-heading"><div><h3>Movement history</h3><p>Latest 50 recorded stock changes</p></div></div><div class="table-wrap"><table><thead><tr><th>Product</th><th>Type</th><th>Quantity</th><th>Note</th><th>Date</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><strong><?= e($r['product_name']) ?></strong><small class="subtext"><?= e($r['sku']) ?></small></td><td><span class="badge <?= e($r['movement_type']) ?>"><?= ucfirst(e($r['movement_type'])) ?></span></td><td><?= (int)$r['quantity'] ?></td><td><?= e($r['note']??'—') ?></td><td><?= date('d M Y, H:i',strtotime($r['created_at'])) ?></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="5" class="empty-cell">No movements recorded yet.</td></tr><?php endif; ?></tbody></table></div></article>
<?php require __DIR__.'/includes/footer.php'; ?>
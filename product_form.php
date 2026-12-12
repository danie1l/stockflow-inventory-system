<?php
require_once __DIR__ . '/config/database.php'; require_once __DIR__ . '/includes/auth.php'; require_login();
$id=(int)($_GET['id']??0); $editing=$id>0; $errors=[];
$product=['sku'=>'','name'=>'','category'=>'','cost_price'=>'','selling_price'=>'','quantity'=>0,'reorder_level'=>5];
if($editing){$s=$pdo->prepare('SELECT * FROM products WHERE id=?');$s->execute([$id]);$found=$s->fetch();if(!$found){http_response_code(404);exit('Product not found.');}$product=$found;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 foreach(['sku','name','category'] as $field)$product[$field]=trim($_POST[$field]??'');
 foreach(['cost_price','selling_price','quantity','reorder_level'] as $field)$product[$field]=trim($_POST[$field]??'0');
 if($product['sku']==='')$errors[]='SKU is required.';
 if($product['name']==='')$errors[]='Product name is required.';
 if($product['category']==='')$errors[]='Category is required.';
 if(!is_numeric($product['cost_price'])||$product['cost_price']<0)$errors[]='Enter a valid cost price.';
 if(!is_numeric($product['selling_price'])||$product['selling_price']<0)$errors[]='Enter a valid selling price.';
 if(filter_var($product['quantity'],FILTER_VALIDATE_INT)===false||$product['quantity']<0)$errors[]='Quantity must be a whole number of zero or more.';
 if(filter_var($product['reorder_level'],FILTER_VALIDATE_INT)===false||$product['reorder_level']<0)$errors[]='Reorder level must be a whole number of zero or more.';
 if(!$errors){
  try{
   if($editing){$stmt=$pdo->prepare('UPDATE products SET sku=?,name=?,category=?,cost_price=?,selling_price=?,quantity=?,reorder_level=? WHERE id=?');$stmt->execute([$product['sku'],$product['name'],$product['category'],$product['cost_price'],$product['selling_price'],$product['quantity'],$product['reorder_level'],$id]);}
   else{$stmt=$pdo->prepare('INSERT INTO products(sku,name,category,cost_price,selling_price,quantity,reorder_level) VALUES(?,?,?,?,?,?,?)');$stmt->execute([$product['sku'],$product['name'],$product['category'],$product['cost_price'],$product['selling_price'],$product['quantity'],$product['reorder_level']]);$newId=(int)$pdo->lastInsertId();if((int)$product['quantity']>0){$m=$pdo->prepare("INSERT INTO stock_movements(product_id,movement_type,quantity,note) VALUES(?,'adjustment',?,'Opening stock')");$m->execute([$newId,$product['quantity']]);}}
   $_SESSION['flash']=$editing?'Product updated successfully.':'Product added successfully.';header('Location: products.php');exit;
  }catch(PDOException $e){$errors[]='That SKU is already in use. Choose a unique SKU.';}
 }
}
$pageTitle=$editing?'Edit product':'Add product';require __DIR__.'/includes/header.php';
?>
<div class="form-layout"><article class="panel form-panel"><div class="panel-heading"><div><h3>Product information</h3><p>Enter the product details below.</p></div></div>
<?php if($errors): ?><div class="error"><?php foreach($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-grid">
<div class="field"><label>Product name *</label><input name="name" value="<?= e((string)$product['name']) ?>" required placeholder="e.g. Wireless Mouse"></div>
<div class="field"><label>SKU / Product code *</label><input name="sku" value="<?= e((string)$product['sku']) ?>" required placeholder="e.g. SKU-1006"></div>
<div class="field"><label>Category *</label><input name="category" value="<?= e((string)$product['category']) ?>" required placeholder="e.g. Accessories"></div>
<div class="field"><label>Cost price (₦)</label><input type="number" min="0" step="0.01" name="cost_price" value="<?= e((string)$product['cost_price']) ?>" required></div>
<div class="field"><label>Selling price (₦)</label><input type="number" min="0" step="0.01" name="selling_price" value="<?= e((string)$product['selling_price']) ?>" required></div>
<div class="field"><label>Current quantity</label><input type="number" min="0" step="1" name="quantity" value="<?= e((string)$product['quantity']) ?>" required></div>
<div class="field"><label>Low-stock alert at</label><input type="number" min="0" step="1" name="reorder_level" value="<?= e((string)$product['reorder_level']) ?>" required></div>
</div><div class="form-actions"><a class="btn secondary" href="products.php">Cancel</a><button class="btn primary" type="submit"><?= $editing?'Save changes':'Add product' ?></button></div></form></article><aside class="tip-card"><span class="tip-icon">✦</span><h3>Keep your catalogue organised</h3><p>Use a unique SKU for every product. Set a reorder level so StockFlow can flag items before they run out.</p></aside></div>
<?php require __DIR__.'/includes/footer.php'; ?>
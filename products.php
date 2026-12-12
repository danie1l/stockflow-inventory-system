<?php
require_once __DIR__ . '/config/database.php'; require_once __DIR__ . '/includes/auth.php'; require_login();
$pageTitle='Products';
$q=trim($_GET['q']??''); $filter=$_GET['stock']??'';
$sql='SELECT * FROM products WHERE (name LIKE ? OR sku LIKE ? OR category LIKE ?)';
$params=["%$q%","%$q%","%$q%"];
if ($filter==='low') $sql.=' AND quantity <= reorder_level';
if ($filter==='healthy') $sql.=' AND quantity > reorder_level';
$sql.=' ORDER BY name ASC'; $stmt=$pdo->prepare($sql); $stmt->execute($params); $products=$stmt->fetchAll();
require __DIR__.'/includes/header.php';
?>
<div class="toolbar"><form class="search-form" method="get"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Search product, SKU or category..."><select name="stock"><option value="">All stock levels</option><option value="low" <?= $filter==='low'?'selected':'' ?>>Low stock</option><option value="healthy" <?= $filter==='healthy'?'selected':'' ?>>Healthy stock</option></select><button class="btn secondary">Filter</button></form><a class="btn primary" href="product_form.php">＋ Add product</a></div>
<article class="panel"><div class="panel-heading"><div><h3>Product catalogue</h3><p><?= count($products) ?> product(s) found</p></div></div><div class="table-wrap"><table><thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>Cost price</th><th>Selling price</th><th>In stock</th><th>Action</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr><td><strong><?= e($p['name']) ?></strong></td><td><?= e($p['sku']) ?></td><td><?= e($p['category']) ?></td><td><?= money($p['cost_price']) ?></td><td><?= money($p['selling_price']) ?></td><td><span class="stock-pill <?= $p['quantity'] <= $p['reorder_level']?'low':'' ?>"><?= (int)$p['quantity'] ?> units</span></td><td><a class="table-action" href="product_form.php?id=<?= (int)$p['id'] ?>">Edit</a></td></tr><?php endforeach; ?>
<?php if(!$products): ?><tr><td colspan="7" class="empty-cell">No products found. Add your first product.</td></tr><?php endif; ?>
</tbody></table></div></article>
<?php require __DIR__.'/includes/footer.php'; ?>
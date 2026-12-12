<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_login();
$pageTitle = 'Dashboard';

$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalUnits = (int)$pdo->query('SELECT COALESCE(SUM(quantity),0) FROM products')->fetchColumn();
$inventoryValue = (float)$pdo->query('SELECT COALESCE(SUM(quantity * cost_price),0) FROM products')->fetchColumn();
$lowStock = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE quantity <= reorder_level')->fetchColumn();
$recent = $pdo->query('SELECT m.*,p.name AS product_name,p.sku FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.created_at DESC,m.id DESC LIMIT 6')->fetchAll();
$lowItems = $pdo->query('SELECT * FROM products WHERE quantity <= reorder_level ORDER BY quantity ASC LIMIT 5')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="welcome-row"><div><h2>Good day, <?= e($_SESSION['name']) ?> 👋</h2><p>Here’s what’s happening with your inventory today.</p></div><a class="btn primary" href="product_form.php">＋ Add product</a></section>
<section class="stats-grid">
  <article class="stat-card"><div class="stat-top"><span>Total products</span><span class="stat-icon blue">▤</span></div><strong><?= number_format($totalProducts) ?></strong><small>Different items in catalogue</small></article>
  <article class="stat-card"><div class="stat-top"><span>Units in stock</span><span class="stat-icon violet">▦</span></div><strong><?= number_format($totalUnits) ?></strong><small>Across all products</small></article>
  <article class="stat-card"><div class="stat-top"><span>Inventory cost value</span><span class="stat-icon green">₦</span></div><strong><?= money($inventoryValue) ?></strong><small>Based on purchase cost</small></article>
  <article class="stat-card"><div class="stat-top"><span>Low stock items</span><span class="stat-icon orange">!</span></div><strong><?= number_format($lowStock) ?></strong><small>At or below reorder level</small></article>
</section>
<section class="content-grid">
  <article class="panel"><div class="panel-heading"><div><h3>Recent stock activity</h3><p>Latest inventory movements</p></div><a href="movements.php">View all →</a></div>
  <?php if (!$recent): ?><div class="empty-state">No stock activity recorded yet.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Product</th><th>Type</th><th>Quantity</th><th>Date</th></tr></thead><tbody>
  <?php foreach ($recent as $row): ?><tr><td><strong><?= e($row['product_name']) ?></strong><small class="subtext"><?= e($row['sku']) ?></small></td><td><span class="badge <?= e($row['movement_type']) ?>"><?= ucfirst(e($row['movement_type'])) ?></span></td><td><?= $row['movement_type']==='sale' ? '−' : '+' ?><?= (int)$row['quantity'] ?></td><td><?= date('d M, Y',strtotime($row['created_at'])) ?></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?></article>
  <article class="panel"><div class="panel-heading"><div><h3>Low stock alerts</h3><p>Items that need attention</p></div><span class="alert-count"><?= $lowStock ?></span></div>
  <?php if (!$lowItems): ?><div class="empty-state">All products are above their reorder levels.</div><?php else: ?><div class="low-list"><?php foreach ($lowItems as $item): ?><div class="low-item"><div class="product-avatar"><?= strtoupper(substr($item['name'],0,1)) ?></div><div class="low-info"><strong><?= e($item['name']) ?></strong><small><?= e($item['sku']) ?> · Reorder at <?= (int)$item['reorder_level'] ?></small></div><span class="stock-number"><?= (int)$item['quantity'] ?> left</span></div><?php endforeach; ?></div><?php endif; ?>
  <a class="text-link" href="products.php">Manage products →</a></article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
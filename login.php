<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT id,name,email,password FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        header('Location: index.php'); exit;
    }
    $error = 'Incorrect email or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in | StockFlow</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><div class="login-card"><a class="brand login-brand" href="#"><span class="brand-mark">S</span><span>StockFlow<small>INVENTORY CONTROL</small></span></a><div class="login-heading"><span class="eyebrow">WELCOME BACK</span><h1>Sign in to your workspace</h1><p>Manage your products, stock and business activity.</p></div>
<?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address</label><input type="email" name="email" placeholder="admin@stockflow.local" required><label>Password</label><input type="password" name="password" placeholder="Enter password" required><button class="btn primary full" type="submit">Sign in <span>→</span></button></form>
<div class="demo-note"><strong>Demo access</strong><br>Email: admin@stockflow.local<br>Password: password</div></div></body></html>
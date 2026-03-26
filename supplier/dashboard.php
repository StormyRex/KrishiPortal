<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('supplier', '../');
$uid = $_SESSION['user_id'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM products WHERE supplier_id = $uid"))['t'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM orders o INNER JOIN products p ON o.product_id=p.id WHERE p.supplier_id=$uid"))['t'];
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM products WHERE supplier_id = $uid AND stock <= 10"))['t'];
?>
<!DOCTYPE html><html lang="en"><head><title>Supplier Dashboard</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Supplier Panel</h2>
        <?php if($low_stock > 0): ?><div class="d-flex align-items-center gap-3 p-4 rounded-4 border border-warning bg-warning bg-opacity-10 mb-4"><i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i><div><h6 class="fw-black mb-0">Inventory Alert</h6><span class="small fw-medium"><?php echo $low_stock; ?> items are running low. <a href="manage_products.php" class="text-dark fw-bold">Update now.</a></span></div></div><?php endif; ?>
        <div class="row g-4 mb-5">
            <div class="col-md-6"><div class="card-modern glass-panel p-5 marketplace-card" onclick="window.location.href='manage_products.php'"><span class="fw-bold small text-uppercase tracking-wider mb-2 text-primary">Active Listings</span><h1 class="display-3 fw-black mb-4 text-slate-900 counter" data-target="<?php echo $total_products; ?>">0</h1><span class="fw-bold text-primary">Manage Catalog &rarr;</span></div></div>
            <div class="col-md-6"><div class="card-modern glass-panel p-5 marketplace-card bg-emerald-soft" onclick="window.location.href='view_orders.php'"><span class="fw-bold small text-uppercase tracking-wider mb-2 text-emerald">Total Sales Orders</span><h1 class="display-3 fw-black mb-4 text-emerald-700 counter" data-target="<?php echo $total_orders; ?>">0</h1><span class="fw-bold text-emerald-700">Process Orders &rarr;</span></div></div>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
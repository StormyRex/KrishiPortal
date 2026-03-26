<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('admin', '../');
$t_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM users WHERE role!='admin'"))['t'];
$t_prods = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM products"))['t'];
?>
<!DOCTYPE html><html lang="en"><head><title>Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">System Administration</h2>
        <div class="row g-4 mb-5">
            <div class="col-md-6"><div class="card-modern p-5 border-top border-4 border-danger"><span class="fw-bold text-uppercase small mb-2 text-slate-600">Total Users</span><h2 class="display-4 fw-black counter" data-target="<?php echo $t_users; ?>">0</h2></div></div>
            <div class="col-md-6"><div class="card-modern p-5 border-top border-4 border-primary"><span class="fw-bold text-uppercase small mb-2 text-slate-600">Active Products</span><h2 class="display-4 fw-black counter" data-target="<?php echo $t_prods; ?>">0</h2></div></div>
        </div>
        <div class="d-flex gap-3">
            <a href="manage_users.php" class="btn-solid-dark py-3 px-5">Manage Users</a>
            <a href="manage_products.php" class="btn-solid-emerald py-3 px-5">Manage Global Catalog</a>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
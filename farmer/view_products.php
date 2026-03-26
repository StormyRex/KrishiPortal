<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('farmer', '../');
$cat = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$sql = "SELECT p.*, u.name as supplier FROM products p INNER JOIN users u ON p.supplier_id = u.id WHERE p.stock > 0";
if($cat) $sql .= " AND p.category = '$cat'";
if($search) $sql .= " AND p.name LIKE '%$search%'";
$sql .= " ORDER BY p.id DESC";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html><html lang="en"><head><title>Marketplace</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <div class="mb-5 pb-4 border-bottom border-slate-300">
            <h2 class="display-6 fw-black tracking-tight mb-4 text-slate-900">Agri Marketplace</h2>
            <form method="GET" class="d-flex flex-wrap gap-3 mt-2 align-items-center">
                <div class="flex-grow-1"><input type="text" name="search" class="form-control-modern" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>"></div>
                <div style="width: 250px;"><select name="category" class="form-control-modern cursor-pointer"><option value="">All Categories</option><option value="Seeds" <?php if($cat=='Seeds') echo 'selected';?>>Seeds</option><option value="Fertilizers" <?php if($cat=='Fertilizers') echo 'selected';?>>Fertilizers</option><option value="Tools" <?php if($cat=='Tools') echo 'selected';?>>Tools & Machinery</option></select></div>
                <div><button type="submit" class="btn-solid-dark py-3 px-5 m-0 h-100">Filter</button></div>
            </form>
        </div>
        <div class="row g-4">
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card-modern h-100 marketplace-card glass-panel" onclick="window.location.href='place_order.php?id=<?php echo $row['id']; ?>'">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge-category"><?php echo htmlspecialchars($row['category']); ?></span>
                            <span class="modern-badge bg-emerald-soft text-emerald border border-emerald border-opacity-25">Stock: <?php echo $row['stock']; ?></span>
                        </div>
                        <h4 class="fw-bold mb-2 text-slate-900 text-truncate"><?php echo htmlspecialchars($row['name']); ?></h4>
                        <p class="small text-slate-700 mb-4 flex-grow-1" style="height:40px; overflow:hidden;"><?php echo htmlspecialchars($row['description']); ?></p>
                        <div class="mt-auto pt-4 d-flex justify-content-between align-items-center border-top border-slate-200">
                            <div><span class="d-block small fw-bold text-uppercase mb-1 text-slate-600">Price</span><h3 class="fw-black mb-0 rupee text-slate-900"><?php echo number_format($row['price'],0); ?></h3></div>
                            <span class="btn-solid-dark px-4 py-2">Buy</span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($res) == 0): ?>
            <div class="col-12"><div class="card-modern glass-panel p-5 text-center bg-white"><div class="animate-float mb-3 text-slate-300"><i class="bi bi-cart-x" style="font-size: 4rem;"></i></div><h4 class="fw-bold text-slate-800">No products found</h4><a href="view_products.php" class="btn-outline-slate mt-2 fw-bold text-decoration-none">Clear Filters</a></div></div>
            <?php endif; ?>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
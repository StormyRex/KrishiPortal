<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('delivery', '../');
$uid = $_SESSION['user_id']; $msg = '';

if(isset($_POST['accept_id'])) {
    $oid = intval($_POST['accept_id']);
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status='Out for Delivery', delivery_boy_id=? WHERE id=? AND status='Packed'");
    mysqli_stmt_bind_param($stmt, "ii", $uid, $oid);
    if(mysqli_stmt_execute($stmt)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Accepted', 'Added to your active deliveries.', 'success'));</script>";
}

if(isset($_POST['complete_id'])) {
    $oid = intval($_POST['complete_id']);
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status='Delivered' WHERE id=? AND delivery_boy_id=? AND status='Out for Delivery'");
    mysqli_stmt_bind_param($stmt, "ii", $oid, $uid);
    if(mysqli_stmt_execute($stmt)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Completed', 'Delivery marked as successful.', 'success'));</script>";
}

$pool = mysqli_query($conn, "SELECT o.*, p.name as pname, u.name as fname, u.phone_number as fphone FROM orders o INNER JOIN products p ON o.product_id=p.id INNER JOIN users u ON o.farmer_id=u.id WHERE o.status='Packed' ORDER BY o.id ASC");
$active = mysqli_query($conn, "SELECT o.*, p.name as pname, u.name as fname, u.phone_number as fphone FROM orders o INNER JOIN products p ON o.product_id=p.id INNER JOIN users u ON o.farmer_id=u.id WHERE o.status='Out for Delivery' AND o.delivery_boy_id=$uid ORDER BY o.id ASC");
?>
<!DOCTYPE html><html lang="en"><head><title>Delivery Hub</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; echo $msg; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Delivery Hub</h2>
        
        <div class="row g-5">
            <div class="col-lg-6">
                <h4 class="fw-bold mb-4 text-emerald"><i class="bi bi-bicycle me-2"></i> My Active Deliveries</h4>
                <div class="d-flex flex-column gap-4">
                    <?php while($row = mysqli_fetch_assoc($active)): ?>
                    <div class="card-modern p-4 border-emerald bg-emerald-soft">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div><strong class="d-block text-slate-900 fs-5"><?php echo htmlspecialchars($row['fname']); ?></strong><span class="small fw-bold text-slate-700"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($row['fphone']); ?></span></div>
                            <span class="modern-badge bg-danger text-white border-danger shadow-sm px-3 py-2 fs-6"><i class="bi bi-cash"></i> Collect ₹<?php echo number_format($row['total_price'],0); ?></span>
                        </div>
                        <p class="text-slate-800 fw-medium bg-white p-3 rounded-4 border border-slate-200"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo htmlspecialchars($row['delivery_address']); ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-slate-600"><i class="bi bi-box-seam me-1"></i> <?php echo htmlspecialchars($row['pname']); ?> (x<?php echo $row['quantity']; ?>)</span>
                            <form method="POST"><input type="hidden" name="complete_id" value="<?php echo $row['id']; ?>"><button class="btn-solid-emerald px-4 py-2">Mark Delivered</button></form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($active)==0): ?><div class="card-modern p-4 text-center text-slate-500"><i class="bi bi-check-circle fs-1 mb-2"></i><h5 class="fw-bold">No active deliveries.</h5></div><?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <h4 class="fw-bold mb-4 text-slate-900"><i class="bi bi-inbox me-2"></i> Available For Pickup</h4>
                <div class="d-flex flex-column gap-3">
                    <?php while($row = mysqli_fetch_assoc($pool)): ?>
                    <div class="card-modern p-4 glass-panel border-start border-4 border-primary">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong class="text-slate-900">#ORD-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></strong>
                            <span class="rupee fw-black text-emerald fs-5"><?php echo number_format($row['total_price'],0); ?></span>
                        </div>
                        <p class="mb-3 small text-slate-600"><i class="bi bi-geo-alt"></i> To: <?php echo htmlspecialchars($row['delivery_address']); ?></p>
                        <form method="POST" class="text-end"><input type="hidden" name="accept_id" value="<?php echo $row['id']; ?>"><button class="btn-solid-dark px-4 py-2 text-sm">Accept Pickup</button></form>
                    </div>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($pool)==0): ?><div class="card-modern p-4 text-center text-slate-400"><h6 class="fw-bold">Pool is empty.</h6></div><?php endif; ?>
                </div>
            </div>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
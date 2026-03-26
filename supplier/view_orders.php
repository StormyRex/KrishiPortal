<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('supplier', '../');
$uid = $_SESSION['user_id']; $msg = '';

if(isset($_POST['order_id']) && isset($_POST['status'])) {
    $oid = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    if(in_array($new_status, ['Pending', 'Packed'])) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=? AND product_id IN (SELECT id FROM products WHERE supplier_id=?)");
        mysqli_stmt_bind_param($stmt, "sii", $new_status, $oid, $uid);
        if(mysqli_stmt_execute($stmt)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Updated', 'Order marked as $new_status.', 'success'));</script>";
    }
}

$sql = "SELECT o.*, p.name as pname, fu.name as fname, du.name as dname 
        FROM orders o 
        INNER JOIN products p ON o.product_id=p.id 
        INNER JOIN users fu ON o.farmer_id=fu.id 
        LEFT JOIN users du ON o.delivery_boy_id=du.id 
        WHERE p.supplier_id=? ORDER BY o.id DESC";
$stmt = mysqli_prepare($conn, $sql); mysqli_stmt_bind_param($stmt, "i", $uid); mysqli_stmt_execute($stmt); $res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html><html lang="en"><head><title>Sales Orders</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; echo $msg; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <div class="mb-5 pb-4 border-bottom border-slate-300">
            <h2 class="display-6 fw-black mb-2 tracking-tight text-slate-900">Dispatch Orders</h2>
            <p class="text-slate-600">Mark orders as <strong>Packed</strong> when ready. The delivery team handles the rest.</p>
        </div>
        <div class="card-modern glass-panel p-0 overflow-hidden"><div class="table-responsive"><table class="table table-modern align-middle">
            <thead><tr><th>Order ID</th><th>Customer Detail</th><th>Revenue</th><th>Delivery Agent</th><th class="text-end">Dispatch Status</th></tr></thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td>
                    <strong class="d-block text-slate-900">#ORD-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></strong>
                    <span class="small fw-bold text-slate-600"><?php echo date('d M Y', strtotime($row['order_date'])); ?></span>
                </td>
                <td>
                    <strong class="d-block mb-1 text-slate-900"><?php echo htmlspecialchars($row['pname']); ?> <span class="modern-badge bg-slate-100 border">x<?php echo htmlspecialchars($row['quantity']); ?></span></strong>
                    <span class="small text-slate-700 d-block"><i class="bi bi-person"></i> <?php echo htmlspecialchars($row['fname']); ?></span>
                    <span class="small text-slate-500 d-block"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($row['delivery_address'] ?? 'N/A'); ?></span>
                </td>
                <td class="fw-black fs-5 rupee text-emerald"><?php echo number_format($row['total_price'], 0); ?></td>
                <td>
                    <?php if(!empty($row['dname'])): ?>
                        <span class="fw-bold" style="color:#8b5cf6;"><i class="bi bi-person-badge me-1"></i><?php echo htmlspecialchars($row['dname']); ?></span>
                    <?php else: ?>
                        <span class="small text-slate-400 fw-bold">Awaiting pickup</span>
                    <?php endif; ?>
                </td>
                <td class="text-end">
                    <?php if($row['status'] == 'Pending'): ?>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="status" value="Packed">
                            <button type="submit" class="btn-solid-emerald px-4 py-2 text-sm">Mark as Packed</button>
                        </form>
                    <?php elseif($row['status'] == 'Cancelled'): ?>
                        <span class="modern-badge bg-danger bg-opacity-10 text-danger border border-danger shadow-sm">Cancelled</span>
                    <?php elseif($row['status'] == 'Packed'): ?>
                        <span class="modern-badge bg-primary bg-opacity-10 text-primary border border-primary shadow-sm">Waiting for Pickup</span>
                    <?php else: ?>
                        <span class="modern-badge bg-emerald-soft text-emerald border border-emerald"><?php echo $row['status']; ?></span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($res) == 0): ?>
            <tr><td colspan="5" class="p-5 text-center text-slate-600"><div class="animate-float mb-3"><i class="bi bi-inbox text-slate-300" style="font-size:3rem;"></i></div><h5 class="fw-bold text-slate-800">No orders yet</h5></td></tr>
            <?php endif; ?>
            
            </tbody>
        </table></div></div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
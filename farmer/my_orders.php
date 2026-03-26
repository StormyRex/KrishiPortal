<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('farmer', '../');
$uid = $_SESSION['user_id']; $msg = '';

if(isset($_POST['cancel_order_id'])) {
    $cancel_id = intval($_POST['cancel_order_id']);
    $chk = mysqli_query($conn, "SELECT product_id, quantity, status FROM orders WHERE id=$cancel_id AND farmer_id=$uid");
    if($row = mysqli_fetch_assoc($chk)) {
        if($row['status'] == 'Pending') {
            mysqli_query($conn, "UPDATE orders SET status='Cancelled' WHERE id=$cancel_id");
            mysqli_query($conn, "UPDATE products SET stock = stock + {$row['quantity']} WHERE id={$row['product_id']}");
            $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Cancelled', 'Order cancelled successfully.', 'success'));</script>";
        }
    }
}

$res = mysqli_query($conn, "SELECT o.*, p.name as pname, d.name as dname, d.phone_number as dphone FROM orders o INNER JOIN products p ON o.product_id = p.id LEFT JOIN users d ON o.delivery_boy_id = d.id WHERE o.farmer_id = $uid ORDER BY o.order_date DESC");
?>
<!DOCTYPE html><html lang="en"><head><title>Orders</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; echo $msg; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Order History</h2>
        <div class="card-modern glass-panel p-0 overflow-hidden"><div class="table-responsive"><table class="table table-modern align-middle">
            <thead><tr><th>Order ID</th><th>Product</th><th>Amount</th><th>Status & Delivery Info</th><th class="text-end">Action</th></tr></thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><strong class="d-block text-slate-900">#ORD-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></strong><span class="small text-slate-600"><?php echo date('d M Y', strtotime($row['order_date'])); ?></span></td>
                <td><strong class="d-block text-slate-900"><?php echo htmlspecialchars($row['pname']); ?></strong><span class="modern-badge mt-1 bg-slate-100 border">Qty: <?php echo $row['quantity']; ?></span></td>
                <td class="fw-black fs-5 rupee text-emerald"><?php echo number_format($row['total_price'],0); ?></td>
                <td>
                    <?php 
                        $bg = 'bg-warning text-dark';
                        if($row['status'] == 'Packed') $bg = 'bg-primary text-white';
                        if($row['status'] == 'Out for Delivery') $bg = 'bg-info text-dark';
                        if($row['status'] == 'Delivered') $bg = 'bg-emerald text-white';
                        if($row['status'] == 'Cancelled') $bg = 'bg-danger text-white';
                    ?>
                    <span class="badge rounded-pill px-3 py-2 <?php echo $bg; ?> mb-1"><?php echo $row['status']; ?></span>
                    <?php if($row['status'] == 'Out for Delivery' || $row['status'] == 'Delivered'): ?>
                        <br><span class="small text-slate-700 fw-bold"><i class="bi bi-bicycle"></i> <?php echo htmlspecialchars($row['dname']); ?> (<?php echo htmlspecialchars($row['dphone']); ?>)</span>
                    <?php endif; ?>
                </td>
                <td class="text-end">
                    <?php if($row['status'] == 'Pending'): ?>
                    <form method="POST" onsubmit="return confirm('Cancel this order?');"><input type="hidden" name="cancel_order_id" value="<?php echo $row['id']; ?>"><button type="submit" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3 py-1">Cancel</button></form>
                    <?php else: ?>
                        <span class="small text-slate-400 fw-bold">Locked</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($res) == 0): ?><tr><td colSpan="5" class="p-5 text-center text-slate-600"><h5 class="fw-bold">No Orders Yet</h5></td></tr><?php endif; ?>
            </tbody>
        </table></div></div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
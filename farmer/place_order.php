<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('farmer', '../');
if(!isset($_GET['id'])) { header("Location: view_products.php"); exit(); }
$pid = intval($_GET['id']); $msg = '';
$stmt = mysqli_prepare($conn, "SELECT p.*, u.name as supplier FROM products p INNER JOIN users u ON p.supplier_id=u.id WHERE p.id=?");
mysqli_stmt_bind_param($stmt, "i", $pid); mysqli_stmt_execute($stmt); $prod = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$prod) die("<div class='p-5 text-center'><h2>Product not found.</h2></div>");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $qty = intval($_POST['qty']); $address = htmlspecialchars(trim($_POST['address'])); $payment = 'COD'; 
    if($qty <= 0 || $qty > $prod['stock']) {
        $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Error', 'Invalid quantity.', 'error'));</script>";
    } else {
        $total = $qty * $prod['price']; $uid = $_SESSION['user_id'];
        $ins = mysqli_prepare($conn, "INSERT INTO orders (farmer_id, product_id, quantity, total_price, status, delivery_address, payment_method) VALUES (?,?,?,?,'Pending',?,?)");
        mysqli_stmt_bind_param($ins, "iiidss", $uid, $pid, $qty, $total, $address, $payment);
        if(mysqli_stmt_execute($ins)) {
            $up = mysqli_prepare($conn, "UPDATE products SET stock = stock - ? WHERE id = ?");
            mysqli_stmt_bind_param($up, "ii", $qty, $pid); mysqli_stmt_execute($up);
            $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Order Placed', 'Total Cost: ₹".number_format($total,2)."', 'success'));</script>";
            $prod['stock'] -= $qty;
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><title>Checkout</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; echo $msg; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <a href="view_products.php" class="text-decoration-none mb-4 d-inline-block fw-bold text-slate-600">&larr; Back to Shop</a>
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Checkout</h2>
        <div class="row g-5 max-w-6xl">
            <div class="col-lg-7">
                <div class="card-modern glass-panel p-5 border-top border-5 border-emerald mb-4">
                    <span class="badge-category mb-4 d-inline-block"><?php echo htmlspecialchars($prod['category']); ?></span>
                    <h3 class="fw-black mb-3 text-slate-900"><?php echo htmlspecialchars($prod['name']); ?></h3>
                    <p class="text-slate-700 mb-4"><?php echo htmlspecialchars($prod['description']); ?></p>
                    <div class="row pt-4 mt-2 border-top border-slate-300">
                        <div class="col-6"><span class="d-block small fw-bold text-uppercase text-slate-600">Sold By</span><strong class="fs-5 text-slate-900"><?php echo htmlspecialchars($prod['supplier']); ?></strong></div>
                        <div class="col-6 text-end"><span class="d-block small fw-bold text-uppercase text-slate-600">Unit Price</span><strong class="fs-4 fw-black rupee text-emerald"><?php echo number_format($prod['price'], 0); ?></strong></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card-modern glass-panel p-5 bg-white">
                    <h4 class="fw-bold mb-4 text-slate-900">Delivery Details</h4>
                    <?php if($prod['stock'] > 0): ?>
                    <form method="POST">
                        <div class="mb-4"><label class="fw-bold text-slate-800 mb-2">Delivery Address</label><textarea name="address" class="form-control-modern w-100" rows="3" required></textarea></div>
                        <div class="mb-4"><label class="fw-bold text-slate-800 mb-2">Payment Method</label><select name="payment_method" class="form-control-modern w-100 cursor-pointer"><option value="COD">Cash on Delivery (COD)</option></select></div>
                        <div class="mb-4"><label class="fw-bold text-slate-800 mb-2">Quantity (Max: <?php echo $prod['stock']; ?>)</label><input type="number" name="qty" class="form-control-modern w-100" min="1" max="<?php echo $prod['stock']; ?>" value="1" required></div>
                        <button type="submit" class="btn-solid-emerald w-100 py-3 fs-5">Confirm Purchase</button>
                    </form>
                    <?php else: ?>
                    <div class="alert alert-danger fw-bold text-center">Out of Stock</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
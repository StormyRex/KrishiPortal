<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('supplier', '../');
$msg = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n = htmlspecialchars(trim($_POST['name'])); $c = $_POST['category']; $d = htmlspecialchars(trim($_POST['description']));
    $p = floatval($_POST['price']); $s = intval($_POST['stock']); $i = htmlspecialchars(trim($_POST['image_url'])); $uid = $_SESSION['user_id'];
    $ins = mysqli_prepare($conn, "INSERT INTO products (supplier_id, name, category, description, price, stock, image_url) VALUES (?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($ins, "isssdis", $uid, $n, $c, $d, $p, $s, $i);
    if(mysqli_stmt_execute($ins)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Success', 'Product published.', 'success'));</script>";
}
?>
<!DOCTYPE html><html lang="en"><head><title>Add Product</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; echo $msg; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Add New Item</h2>
        <div class="card-modern glass-panel p-5 max-w-4xl mx-auto">
            <form method="POST">
                <div class="mb-4"><label class="fw-bold small mb-2 text-uppercase tracking-wider text-slate-700">Product Title</label><input type="text" name="name" class="form-control-modern w-100" required></div>
                <div class="row g-4 mb-4">
                    <div class="col-md-4"><label class="fw-bold small mb-2 text-uppercase tracking-wider text-slate-700">Category</label><select name="category" class="form-control-modern w-100" required><option value="Seeds">Seeds</option><option value="Fertilizers">Fertilizers</option><option value="Tools">Tools</option></select></div>
                    <div class="col-md-4"><label class="fw-bold small mb-2 text-uppercase tracking-wider text-slate-700">Price (₹)</label><input type="number" step="0.01" name="price" class="form-control-modern w-100" min="0" required></div>
                    <div class="col-md-4"><label class="fw-bold small mb-2 text-uppercase tracking-wider text-slate-700">Stock Units</label><input type="number" name="stock" class="form-control-modern w-100" min="0" required></div>
                </div>
                <div class="mb-4"><label class="fw-bold small mb-2 text-uppercase tracking-wider text-slate-700">Image URL (Optional)</label><input type="url" name="image_url" class="form-control-modern w-100" placeholder="https://upload.wikimedia.org/... (Wikimedia direct links recommended)"></div>
                <div class="mb-5"><label class="fw-bold small mb-2 text-uppercase tracking-wider text-slate-700">Description</label><textarea name="description" class="form-control-modern w-100" rows="4" required></textarea></div>
                <button type="submit" class="btn-solid-dark px-5 py-3 fs-5 w-100">Publish to Store</button>
            </form>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
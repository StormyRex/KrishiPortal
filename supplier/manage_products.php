<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('supplier', '../');
$uid = $_SESSION['user_id']; $msg = '';

if(isset($_POST['delete_id'])) {
    $del = intval($_POST['delete_id']); 
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id=? AND supplier_id=?"); 
    mysqli_stmt_bind_param($stmt, "ii", $del, $uid); 
    if(mysqli_stmt_execute($stmt)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Deleted', 'Product removed.', 'error'));</script>";
}
if(isset($_POST['update_id'])) {
    $up = intval($_POST['update_id']); $p = floatval($_POST['price']); $s = intval($_POST['stock']); $i = htmlspecialchars(trim($_POST['image_url']));
    $stmt = mysqli_prepare($conn, "UPDATE products SET price=?, stock=?, image_url=? WHERE id=? AND supplier_id=?"); 
    mysqli_stmt_bind_param($stmt, "disii", $p, $s, $i, $up, $uid); 
    if(mysqli_stmt_execute($stmt)) {
        $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Success', 'Inventory updated.', 'success'));</script>";
    }
}
$res = mysqli_query($conn, "SELECT * FROM products WHERE supplier_id=$uid ORDER BY id DESC");
?>
<!DOCTYPE html><html lang="en"><head><title>Inventory</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; echo $msg; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Manage Catalog</h2>
        
        <?php if(isset($_GET['edit'])): 
            $estmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id=? AND supplier_id=?"); mysqli_stmt_bind_param($estmt, "ii", $_GET['edit'], $uid); mysqli_stmt_execute($estmt); $prod = mysqli_fetch_assoc(mysqli_stmt_get_result($estmt));
            if($prod):
        ?>
        <div class="card-modern p-5 mb-5 border-primary border-2 bg-white">
            <h5 class="fw-bold mb-4 text-slate-900">Editing: <?php echo htmlspecialchars($prod['name']); ?></h5>
            <form method="POST" class="row g-3 align-items-end">
                <input type="hidden" name="update_id" value="<?php echo $prod['id']; ?>">
                <div class="col-md-3"><label class="small fw-bold mb-1">Price (₹)</label><input type="number" step="0.01" name="price" class="form-control-modern" value="<?php echo $prod['price']; ?>" required></div>
                <div class="col-md-3"><label class="small fw-bold mb-1">Stock</label><input type="number" name="stock" class="form-control-modern" value="<?php echo $prod['stock']; ?>" required></div>
                <div class="col-md-4"><label class="small fw-bold mb-1">Image URL</label><input type="url" name="image_url" class="form-control-modern" value="<?php echo htmlspecialchars($prod['image_url']); ?>"></div>
                <div class="col-md-2"><button type="submit" class="btn-solid-emerald w-100 py-3">Save</button></div>
            </form>
        </div>
        <?php endif; endif; ?>

        <div class="card-modern glass-panel p-0 overflow-hidden"><div class="table-responsive"><table class="table table-modern align-middle">
            <thead><tr><th>Item Info</th><th>Price</th><th>Stock Status</th><th class="text-end">Action</th></tr></thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><strong class="d-block mb-1 text-slate-900"><?php echo htmlspecialchars($row['name']); ?></strong><span class="badge-category"><?php echo htmlspecialchars($row['category']); ?></span></td>
                <td class="fw-black fs-5 rupee text-emerald"><?php echo number_format($row['price'], 0); ?></td>
                <td class="fw-bold"><span class="badge-stock"><i class="bi bi-box-seam me-1"></i> <?php echo $row['stock'];?> Units</span></td>
                <td class="text-end d-flex justify-content-end gap-2">
                    <a href="manage_products.php?edit=<?php echo $row['id']; ?>" class="btn-solid-dark btn-sm rounded-pill px-4 py-2">Edit</a>
                    <form method="POST" onsubmit="return confirm('Delete permanently?');"><input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>"><button class="btn btn-sm btn-danger fw-bold rounded-pill px-3 py-2 border-0">Delete</button></form>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table></div></div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
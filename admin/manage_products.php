<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('admin', '../');
if(isset($_POST['del_id'])) { mysqli_query($conn, "DELETE FROM products WHERE id=".intval($_POST['del_id'])); }
$res = mysqli_query($conn, "SELECT p.*, u.name as supplier FROM products p INNER JOIN users u ON p.supplier_id = u.id ORDER BY p.id DESC");
?>
<!DOCTYPE html><html lang="en"><head><title>Products</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Global Catalog</h2>
        <div class="card-modern glass-panel p-0 overflow-hidden"><div class="table-responsive"><table class="table table-modern align-middle">
            <thead><tr><th>Product</th><th>Supplier Node</th><th>Price</th><th class="text-end">Action</th></tr></thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><strong class="d-block text-slate-900"><?php echo htmlspecialchars($row['name']); ?></strong><span class="badge-category mt-1"><?php echo htmlspecialchars($row['category']); ?></span></td>
                <td class="fw-bold text-slate-700"><?php echo htmlspecialchars($row['supplier']); ?></td>
                <td class="fw-black fs-5 rupee text-emerald"><?php echo number_format($row['price'],0); ?></td>
                <td class="text-end"><form method="POST" onsubmit="return confirm('Delete product?');"><input type="hidden" name="del_id" value="<?php echo $row['id']; ?>"><button class="btn btn-sm btn-danger fw-bold rounded-pill px-4 py-2 border-0">Force Delete</button></form></td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($res) == 0): ?>
            <tr><td colspan="4" class="p-5 text-center text-slate-600"><div class="animate-float mb-3"><i class="bi bi-box-seam text-slate-300" style="font-size:3rem;"></i></div><h5 class="fw-bold text-slate-800">Catalog is empty</h5></td></tr>
            <?php endif; ?>
            
            </tbody>
        </table></div></div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('admin', '../');
if(isset($_POST['del_id'])) { mysqli_query($conn, "DELETE FROM users WHERE id=".intval($_POST['del_id'])." AND role!='admin'"); }
$res = mysqli_query($conn, "SELECT * FROM users WHERE role!='admin' ORDER BY role, name");
?>
<!DOCTYPE html><html lang="en"><head><title>Users</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">User Directory</h2>
        <div class="card-modern glass-panel p-0 overflow-hidden"><div class="table-responsive"><table class="table table-modern align-middle">
            <thead><tr><th>Profile</th><th>Role Type</th><th>Phone</th><th>Registration</th><th class="text-end">Action</th></tr></thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><strong class="d-block text-slate-900"><?php echo htmlspecialchars($row['name']); ?></strong><span class="small text-slate-600"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($row['email']); ?></span></td>
                <td>
                    <?php
                        $role_styles = [
                            'farmer'   => 'bg-emerald-soft text-emerald',
                            'supplier' => 'bg-slate-100 text-slate-800',
                            'delivery' => 'background:#ede9fe;color:#5b21b6;',
                        ];
                        $style = isset($role_styles[$row['role']]) ? "class='badge-category {$role_styles[$row['role']]}'" : "class='badge-category'";
                        if($row['role'] === 'delivery') $style = "class='badge-category' style='background:#ede9fe;color:#5b21b6;border:1px solid #c4b5fd;'";
                    ?>
                    <span <?php echo $style; ?>><i class="bi <?php echo $row['role']=='farmer'?'bi-person-badge':($row['role']=='delivery'?'bi-truck':'bi-shop'); ?> me-1"></i><?php echo ucfirst($row['role']); ?></span>
                </td>
                <td class="fw-bold text-slate-700"><?php echo htmlspecialchars($row['phone_number'] ?? '—'); ?></td>
                <td class="fw-bold text-slate-700"><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                <td class="text-end"><form method="POST" onsubmit="return confirm('Revoke access?');"><input type="hidden" name="del_id" value="<?php echo $row['id']; ?>"><button class="btn btn-sm btn-danger fw-bold rounded-pill px-4 py-2 border-0">Revoke</button></form></td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($res) == 0): ?>
            <tr><td colspan="5" class="p-5 text-center text-slate-600"><div class="animate-float mb-3"><i class="bi bi-people text-slate-300" style="font-size:3rem;"></i></div><h5 class="fw-bold text-slate-800">No users found</h5></td></tr>
            <?php endif; ?>
            
            </tbody>
        </table></div></div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
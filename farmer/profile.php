<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('farmer', '../');
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?"); mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']); mysqli_stmt_execute($stmt); $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html><html lang="en"><head><title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body>
    <?php include '../navbar.php'; ?>
    <main class="dashboard-container">
        <div class="dashboard-sidebar d-none d-md-block"><a href="dashboard.php" class="dash-link"><i class="bi bi-grid-1x2-fill"></i> Overview</a><a href="profile.php" class="dash-link active"><i class="bi bi-person-gear"></i> Settings</a></div>
        <div class="dashboard-content">
            <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Account Settings</h2>
            <div class="card-modern p-0 max-w-2xl overflow-hidden animate-fade-in border-0 shadow-sm">
                <div class="bg-emerald p-5 text-center"></div>
                <div class="px-5 pb-5 position-relative">
                    <div class="rounded-circle d-flex justify-content-center align-items-center bg-white shadow-sm border border-slate-200" style="width:100px;height:100px;font-size:40px; color:#cbd5e1; margin-top:-50px; margin-bottom: 20px;"><i class="bi bi-person-fill"></i></div>
                    <h3 class="fw-black mb-1 text-slate-900"><?php echo htmlspecialchars($u['name']); ?></h3>
                    <span class="modern-badge bg-emerald-soft text-emerald mb-4 border border-emerald border-opacity-25"><i class="bi bi-patch-check-fill me-1"></i> Verified Farmer</span>
                    
                    <div class="mb-4 pt-4 border-top border-slate-200 mt-4"><label class="small fw-bold text-uppercase mb-2 text-slate-500"><i class="bi bi-envelope-fill me-1"></i> Email Address</label><div class="p-3 rounded-4 fw-bold border fs-5 bg-slate-50 text-slate-800 border-slate-200"><?php echo htmlspecialchars($u['email']); ?></div></div>
                    <div><label class="small fw-bold text-uppercase mb-2 text-slate-500"><i class="bi bi-calendar-event-fill me-1"></i> Member Since</label><div class="p-3 rounded-4 fw-bold border fs-5 bg-slate-50 text-slate-800 border-slate-200"><?php echo date('d M Y', strtotime($u['created_at'])); ?></div></div>
                </div>
            </div>
        </div>
    </main>
<?php include '../footer.php'; ?></body></html>
<?php 
$path_prefix = ''; require_once 'config/db.php'; require_once 'config/auth.php'; restrict_logged_in();
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']); $password = $_POST['password'];
    $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email); mysqli_stmt_execute($stmt); $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id']; $_SESSION['name'] = $row['name']; $_SESSION['role'] = $row['role'];
            header("Location: " . $row['role'] . "/dashboard.php"); exit();
        } else $error = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Error', 'Incorrect password provided.', 'error'));</script>";
    } else $error = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Error', 'No account found with that email.', 'error'));</script>";
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include 'navbar.php'; echo $error; ?>
    <main class="auth-wrapper animate-fade-in"><div class="auth-card p-0">
        <div class="auth-left text-center">
            <i class="bi bi-tree-fill display-1 mb-4 position-relative z-1" style="color: rgba(255,255,255,0.9);"></i>
            <h2 class="fw-black mb-3 position-relative z-1 text-white">Welcome Back</h2>
            <p class="fs-5 position-relative z-1" style="color: rgba(255,255,255,0.8);">Sign in to manage your farm or inventory.</p>
        </div>
        <div class="auth-right">
            <h3 class="fw-black mb-4 text-slate-900">Sign In</h3>
            
            <div class="p-4 rounded-4 mb-4 border border-slate-300" style="background-color: rgba(255,255,255,0.5);">
                <h6 class="fw-bold text-slate-900 mb-3"><i class="bi bi-info-circle text-emerald me-1"></i> Demo Accounts (Pass: <code>password</code>)</h6>
                <div class="small d-flex flex-column gap-2 text-slate-700">
                    <div class="d-flex justify-content-between"><span>Farmer:</span> <span class="fw-bold bg-slate-100 border px-2 py-1 rounded shadow-sm">farmer@farm.in</span></div>
                    <div class="d-flex justify-content-between"><span>Supplier:</span> <span class="fw-bold bg-slate-100 border px-2 py-1 rounded shadow-sm">supplier@farm.in</span></div>
                    <div class="d-flex justify-content-between"><span>Delivery:</span> <span class="fw-bold bg-slate-100 border px-2 py-1 rounded shadow-sm">delivery@farm.in</span></div>
                    <div class="d-flex justify-content-between"><span>Admin:</span> <span class="fw-bold bg-slate-100 border px-2 py-1 rounded shadow-sm">admin@farm.in</span></div>
                </div>
            </div>

            <form action="login.php" method="POST">
                <div class="mb-4">
                    <label class="fw-bold small text-slate-700 text-uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" name="email" class="form-control-modern" placeholder="user@farm.in" required>
                </div>
                <div class="mb-4">
                    <label class="fw-bold small text-slate-700 text-uppercase tracking-wider mb-2">Password</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="loginPwd" class="form-control-modern pe-5" placeholder="••••••••" required>
                        <button type="button" class="eye-btn" onclick="togglePwd('loginPwd', this)"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn-solid-dark w-100 py-3 fs-5 mt-2 shadow-lg"><i class="bi bi-shield-lock-fill me-2"></i> Secure Login</button>
            </form>
        </div>
    </div></main>
    <?php include 'footer.php'; ?>
</div></body></html>
<?php 
$path_prefix = ''; require_once 'config/db.php'; require_once 'config/auth.php'; restrict_logged_in();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars(trim($_POST['name'])); 
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $password = $_POST['password']; 
    $role = $_POST['role'];
    
    $allowed_roles = ['farmer', 'supplier', 'delivery'];
    if (!in_array($role, $allowed_roles)) {
        $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Error', 'Invalid role selected.', 'error'));</script>";
    } else {
        $chk = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($chk, "s", $email); mysqli_stmt_execute($chk); mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) > 0) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Error', 'Email is already registered.', 'error'));</script>";
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = mysqli_prepare($conn, "INSERT INTO users (name, email, phone_number, password, role) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, "sssss", $name, $email, $phone, $hash, $role);
            if (mysqli_stmt_execute($ins)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Success', 'Account created! Please login.', 'success'));</script>";
            else $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Error', 'Database error occurred.', 'error'));</script>";
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Register</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include 'navbar.php'; echo $msg; ?>
    <main class="auth-wrapper animate-fade-in"><div class="auth-card p-0">
        <div class="auth-left text-center">
            <i class="bi bi-people-fill display-1 mb-4 position-relative z-1" style="color: rgba(255,255,255,0.9);"></i>
            <h2 class="fw-black mb-3 position-relative z-1 text-white">Join the Ecosystem</h2>
            <p class="fs-5 position-relative z-1" style="color: rgba(255,255,255,0.8);">Connect with farmers, suppliers, and delivery logistics.</p>
        </div>
        <div class="auth-right">
            <h3 class="fw-black mb-5 text-slate-900">Create Account</h3>
            <form action="register.php" method="POST">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="fw-bold small text-slate-700 text-uppercase tracking-wider mb-2">Full Name</label>
                        <input type="text" name="name" class="form-control-modern" required>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold small text-slate-700 text-uppercase tracking-wider mb-2">Phone Number</label>
                        <input type="tel" name="phone" class="form-control-modern" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="fw-bold small text-slate-700 text-uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" name="email" class="form-control-modern" required>
                </div>
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <label class="fw-bold small text-slate-700 text-uppercase tracking-wider mb-2">Password</label>
                        <div class="position-relative">
                            <input type="password" name="password" id="regPwd" class="form-control-modern pe-5" required>
                            <button type="button" class="eye-btn" onclick="togglePwd('regPwd', this)"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold small text-slate-700 text-uppercase tracking-wider mb-2">Role</label>
                        <select name="role" class="form-control-modern" required>
                            <option value="farmer">Farmer</option>
                            <option value="supplier">Supplier</option>
                            <option value="delivery">Delivery Personnel</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn-solid-emerald w-100 fs-5 mt-2 shadow-lg"><i class="bi bi-person-plus-fill me-2"></i> Register Now</button>
            </form>
            <div class="text-center mt-4 pt-4 border-top border-slate-300">
                <p class="small text-slate-700 mb-0">Already have an account? <a href="login.php" class="text-slate-900 fw-bold text-decoration-none">Sign In</a></p>
            </div>
        </div>
    </div></main>
    <?php include 'footer.php'; ?>
</div></body></html>
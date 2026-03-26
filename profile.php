<?php
$path_prefix = ''; require_once 'config/db.php'; require_once 'config/auth.php'; require_logged_in();
$msg = ''; $uid = $_SESSION['user_id'];

if (isset($_POST['update_profile'])) {
    $new_name  = htmlspecialchars(trim($_POST['name']));
    $new_phone = htmlspecialchars(trim($_POST['phone_number']));
    $stmt = mysqli_prepare($conn, "UPDATE users SET name=?, phone_number=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssi", $new_name, $new_phone, $uid);
    if(mysqli_stmt_execute($stmt)) {
        $_SESSION['name'] = $new_name;
        $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Success', 'Profile updated successfully.', 'success'));</script>";
    }
}
if (isset($_POST['delete_account'])) {
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id=?"); mysqli_stmt_bind_param($stmt, "i", $uid); mysqli_stmt_execute($stmt);
    session_destroy(); header("Location: index.php"); exit();
}
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?"); mysqli_stmt_bind_param($stmt, "i", $uid); mysqli_stmt_execute($stmt); $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html><html lang="en"><head><title>Settings</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body>
    <div class="main-wrapper">
        <?php include 'navbar.php'; echo $msg; ?>
        <main class="container py-5 flex-grow-1 animate-fade-in">
            <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900 text-center">Account Settings</h2>
            <div class="row g-4 max-w-5xl mx-auto justify-content-center">
                <div class="col-lg-4">
                    <div class="card-modern glass-panel text-center p-5 border-top border-5 border-emerald h-100">
                        <div class="rounded-circle d-flex justify-content-center align-items-center bg-white shadow-sm border border-slate-200 mx-auto mb-4" style="width:120px;height:120px;font-size:50px; color:#cbd5e1;"><i class="bi bi-person-fill"></i></div>
                        <h3 class="fw-black mb-2 text-slate-900"><?php echo htmlspecialchars($u['name']); ?></h3>
                        <span class="badge-category bg-emerald-soft text-emerald mb-4 border border-emerald border-opacity-25"><i class="bi bi-patch-check-fill me-1"></i> Verified <?php echo ucfirst($u['role']); ?></span>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card-modern glass-panel p-5 h-100">
                        
                        <form method="POST" class="mb-5 pb-5 border-bottom border-slate-200">
                            <h4 class="fw-bold mb-4 text-slate-900"><i class="bi bi-person-lines-fill me-2 text-emerald"></i> Update Profile</h4>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="fw-bold small text-slate-600 text-uppercase tracking-wider mb-2">Full Name</label>
                                    <input type="text" name="name" class="form-control-modern" value="<?php echo htmlspecialchars($u['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold small text-slate-600 text-uppercase tracking-wider mb-2">Phone Number</label>
                                    <input type="text" name="phone_number" class="form-control-modern" value="<?php echo htmlspecialchars($u['phone_number'] ?? ''); ?>" placeholder="e.g. 9876543210">
                                </div>
                            </div>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="fw-bold small text-slate-600 text-uppercase tracking-wider mb-2">Account Role</label>
                                    <input type="text" class="form-control-modern bg-slate-50 text-slate-500 text-uppercase" value="<?php echo htmlspecialchars($u['role']); ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold small text-slate-600 text-uppercase tracking-wider mb-2">Email Address</label>
                                    <input type="text" class="form-control-modern bg-slate-50 text-slate-500" value="<?php echo htmlspecialchars($u['email']); ?>" readonly>
                                </div>
                            </div>
                            <button type="submit" name="update_profile" class="btn-solid-emerald w-100 py-3 fs-5">Save Changes</button>
                        </form>
                        
                        <div class="mb-5 pb-5 border-bottom border-slate-200">
                            <h4 class="fw-bold mb-4 text-slate-900"><i class="bi bi-globe text-primary me-2"></i> Language Preferences</h4>
                            <p class="text-slate-600 mb-4">Select your preferred language. The system will seamlessly translate the portal interface.</p>
                            <div id="google_translate_element"></div>
                        </div>

                        <form method="POST" onsubmit="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.');">
                            <h4 class="fw-bold mb-3 text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Danger Zone</h4>
                            <button type="submit" name="delete_account" class="btn btn-sm btn-danger fw-bold rounded-pill px-4 py-2 border-0"><i class="bi bi-trash-fill me-2"></i> Delete Account Permanently</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        <?php include 'footer.php'; ?>
    </div>
    <script type="text/javascript">
        function googleTranslateElementInit() {
          new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'en,hi,gu', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body></html>
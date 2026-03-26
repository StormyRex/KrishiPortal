<?php
/**
 * INDIAN FARM INFORMATION & TOOLS ORDERING SYSTEM - V29 TABLE POLISH
 * Fixed Empty Table States | Restored Supplier Columns | UI Improvements
 */

$files = [];

// ==========================================
// 1. CONFIGURATION
// ==========================================
$files['config/db.php'] = <<<'PHP'
<?php
date_default_timezone_set('Asia/Kolkata'); 
$host = 'localhost'; $user = 'root'; $pass = ''; $dbname = 'indian_farm_portal';
$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) die("Database Connection Failed. Please import database.sql.");
mysqli_set_charset($conn, "utf8mb4");
?>
PHP;

$files['config/auth.php'] = <<<'PHP'
<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function check_role($required_role, $path_prefix = '../') {
    if (!isset($_SESSION['user_id'])) { header("Location: " . $path_prefix . "login.php"); exit(); }
    if ($_SESSION['role'] !== $required_role) { header("Location: " . $path_prefix . "unauthorized.php"); exit(); }
}
function restrict_logged_in($path_prefix = '') {
    if (isset($_SESSION['user_id'])) { header("Location: " . $path_prefix . $_SESSION['role'] . "/dashboard.php"); exit(); }
}
function require_logged_in($path_prefix = '') {
    if (!isset($_SESSION['user_id'])) { header("Location: " . $path_prefix . "login.php"); exit(); }
}
function allow_only_farmers_and_guests($path_prefix = '../') {
    if (isset($_SESSION['user_id']) && $_SESSION['role'] !== 'farmer') { header("Location: " . $path_prefix . "unauthorized.php"); exit(); }
}
?>
PHP;

// ==========================================
// 2. ULTIMATE HEAVY GLASSMORPHISM CSS
// ==========================================
$files['css/style.css'] = <<<'CSS'
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

:root {
    --emerald-50: #ecfdf5; --emerald-100: #d1fae5; --emerald-500: #10b981; --emerald-600: #059669; --emerald-700: #047857;
    --slate-50: #f8fafc; --slate-100: #f1f5f9; --slate-200: #e2e8f0; --slate-300: #cbd5e1; --slate-400: #94a3b8; 
    --slate-500: #64748b; --slate-600: #475569; --slate-700: #334155; --slate-800: #1e293b; --slate-900: #0f172a;
    --kharif-color: #eab308; --kharif-bg: #fef08a; --kharif-text: #854d0e;
    --rabi-color: #0ea5e9;   --rabi-bg: #e0f2fe;   --rabi-text: #075985;
    --zaid-color: #ef4444;   --zaid-bg: #fee2e2;   --zaid-text: #991b1b;
}

body {
    font-family: 'Inter', sans-serif; color: var(--slate-800);
    display: flex; flex-direction: column; min-height: 100vh; -webkit-font-smoothing: antialiased;
    background-color: var(--slate-50); position: relative; overflow-x: hidden;
    opacity: 0; transition: opacity 0.4s ease-in-out;
}
body.fade-in { opacity: 1; }

/* Google Translate Overrides for Native Look in Settings */
body { top: 0 !important; } /* Prevents jump */
.skiptranslate iframe { display: none !important; } /* Hides Google Top Bar */
.goog-te-gadget { color: transparent !important; font-size:0 !important; }
.goog-te-gadget .goog-te-combo { 
    margin: 0; padding: 1rem 1.5rem; border-radius: 1rem; 
    border: 2px solid #cbd5e1; background: #ffffff; 
    color: var(--slate-800); font-weight: 600; cursor: pointer; font-size: 1rem;
    width: 100%; display: block; font-family: inherit; transition: all 0.3s ease;
}
.goog-te-gadget .goog-te-combo:focus { border-color: var(--emerald-600); outline: none; box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.15); }

/* Deep Animated Orbs - Z-index fixed to -10 to prevent blocking clicks */
.bg-orb { position: fixed; border-radius: 50%; filter: blur(120px); z-index: -10; opacity: 0.45; animation: floatOrb 25s infinite ease-in-out alternate; pointer-events: none; }
.orb-1 { width: 50vw; height: 50vw; background: #10b981; top: -10vh; left: -10vw; }
.orb-2 { width: 45vw; height: 45vw; background: #3b82f6; bottom: -15vh; right: -5vw; animation-delay: -5s; opacity: 0.35; }
.orb-3 { width: 40vw; height: 40vw; background: #fcd34d; top: 30vh; left: 35vw; animation-delay: -10s; opacity: 0.30; }
@keyframes floatOrb { 0% { transform: translate(0, 0) scale(1); } 50% { transform: translate(5vw, 5vh) scale(1.1); } 100% { transform: translate(-3vw, 8vh) scale(0.95); } }

/* Floating Animation for Empty States */
@keyframes floatY { 0% { transform: translateY(0); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0); } }
.animate-float { animation: floatY 3s ease-in-out infinite; display: inline-block; }

/* Toast Notifications */
#toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; pointer-events: none; }
.toast-modern { min-width: 300px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 1rem; padding: 1.2rem 1.5rem; box-shadow: 0 15px 35px rgba(0,0,0,0.1); transform: translateX(120%); transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55); display: flex; align-items: center; gap: 15px; border-left: 6px solid; border-right: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
.toast-modern.show { transform: translateX(0); }
.toast-success { border-left-color: #10b981; }
.toast-error { border-left-color: #ef4444; }

/* Custom Scrollbar */
::-webkit-scrollbar { width: 8px; } ::-webkit-scrollbar-track { background: transparent; } ::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.5); border-radius: 10px; }

/* Layout Fix */
.main-wrapper { flex: 1 0 auto; display: flex; flex-direction: column; width: 100%; min-height: 100vh; }

/* Navbar (Sticky Scroll Transition) - Highly enhanced glassmorphism */
.glass-nav { background: rgba(255, 255, 255, 0.45) !important; backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px); border-bottom: 1px solid rgba(255, 255, 255, 0.6); padding: 1.2rem 0; box-shadow: 0 4px 30px rgba(31, 38, 135, 0.05); z-index: 1050; transition: all 0.3s ease; }
.glass-nav.scrolled { padding: 0.7rem 0; background: rgba(255, 255, 255, 0.90) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
.navbar-brand { font-weight: 800; font-size: 1.6rem; color: var(--slate-900) !important; letter-spacing: -0.5px; }
.nav-link { font-weight: 600; color: var(--slate-600) !important; transition: all 0.2s; padding: 0.5rem 1.2rem !important; position: relative; }
.nav-link:hover { color: var(--emerald-600) !important; transform: translateY(-1px); }
.nav-link.active-link { color: var(--emerald-600) !important; font-weight: 800; }

/* Dropdown Menu Glass */
.dropdown-menu { background: rgba(255, 255, 255, 0.9) !important; backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,1) !important; border-radius: 1.5rem !important; box-shadow: 0 10px 40px rgba(0,0,0,0.08) !important; padding: 0.5rem; animation: fadeInDown 0.2s ease-out forwards; }
.dropdown-item { border-radius: 1rem; font-weight: 600; padding: 0.6rem 1rem; transition: all 0.2s; color: var(--slate-800) !important; }
.dropdown-item:hover { background-color: rgba(241, 245, 249, 0.8); color: var(--emerald-600) !important; }

/* Core Glass Panels & Cards */
.glass-panel, .card-modern, .table-modern { background: rgba(255, 255, 255, 0.70) !important; backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.9) !important; box-shadow: 0 10px 40px rgba(31, 38, 135, 0.05); border-radius: 2rem !important; }
.card-modern { padding: 2.5rem; transition: all 0.3s ease; display: flex; flex-direction: column; position: relative; overflow: hidden; }
.card-modern:hover, .hover-lift:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(31, 38, 135, 0.1); border-color: rgba(16, 185, 129, 0.4) !important; z-index: 2; background: rgba(255, 255, 255, 0.85) !important; }
.marketplace-card { cursor: pointer; border: 2px solid transparent !important; padding: 0; }
.marketplace-card:hover { border-color: var(--emerald-600) !important; }

/* Product Images Fixes */
.product-img-top { width: 100%; height: 220px; object-fit: cover; border-radius: 2rem 2rem 0 0; border-bottom: 1px solid rgba(0,0,0,0.05); }

/* Season Cards */
.season-card { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(20px); padding: 2.5rem; border: 4px solid transparent !important; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 2rem; position: relative; overflow: hidden; transition: all 0.3s ease; height: 100%; display: flex; flex-direction: column;}
.season-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); background: #ffffff !important; }
.season-card.kharif { border-color: rgba(234, 179, 8, 0.6) !important; }
.season-card.kharif:hover { border-color: rgba(234, 179, 8, 1) !important; }
.season-card.rabi { border-color: rgba(14, 165, 233, 0.6) !important; }
.season-card.rabi:hover { border-color: rgba(14, 165, 233, 1) !important; }
.season-card.zaid { border-color: rgba(239, 68, 68, 0.6) !important; }
.season-card.zaid:hover { border-color: rgba(239, 68, 68, 1) !important; }
.season-icon-bg { position: absolute; top: -10px; right: -10px; font-size: 12rem; color: var(--slate-200); z-index: 0; transition: all 0.4s ease; opacity: 0.5; line-height: 1;}
.season-card:hover .season-icon-bg { transform: scale(1.1) rotate(-5deg); opacity: 0.8; color: var(--slate-300);}
.season-badge { display: inline-flex; align-items: center; padding: 0.6rem 1.2rem; border-radius: 50rem; font-weight: 800; font-size: 0.75rem; letter-spacing: 0.5px; margin-bottom: 1.5rem; position: relative; z-index: 1;}

/* Buttons */
.btn-solid-dark { background-color: #0f172a !important; color: #ffffff !important; border: none !important; border-radius: 50rem !important; padding: 0.9rem 2.5rem; font-weight: 700; transition: all 0.3s ease; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2); cursor: pointer; text-decoration: none;}
.btn-solid-dark:hover { background-color: #000000 !important; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(15, 23, 42, 0.35); color: white !important; }
.btn-solid-emerald { background-color: #059669 !important; color: #ffffff !important; border: none !important; border-radius: 50rem !important; padding: 0.9rem 2.5rem; font-weight: 700; transition: all 0.3s ease; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; box-shadow: 0 4px 15px rgba(5, 150, 105, 0.2); cursor: pointer; text-decoration: none;}
.btn-solid-emerald:hover { background-color: #047857 !important; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(5, 150, 105, 0.35); color: white !important;}

/* Form Controls */
.form-control-modern { background-color: #ffffff !important; border: 2px solid #cbd5e1 !important; border-radius: 1rem !important; padding: 1rem 1.5rem !important; font-weight: 600 !important; color: #0f172a !important; transition: all 0.3s ease !important; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02) !important; width: 100%; display: block; font-family: inherit; }
.form-control-modern:focus { border-color: var(--emerald-600) !important; box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.15) !important; outline: none !important; }
.eye-btn { position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: #64748b; font-size: 1.2rem; cursor: pointer; z-index: 10; padding:0; display:flex;}

/* High Contrast Badges */
.badge-stock { background-color: #1e293b !important; color: #ffffff !important; padding: 0.5rem 1.2rem; border-radius: 50rem; font-weight: 800; font-size: 0.85rem; border: 1px solid #0f172a; display: inline-flex; align-items: center; justify-content: center; }
.badge-category { background-color: #f1f5f9 !important; color: #334155 !important; padding: 0.5rem 1.2rem; border-radius: 50rem; font-weight: 800; font-size: 0.85rem; border: 1px solid #cbd5e1; display: inline-flex; align-items: center; justify-content: center; }
.modern-badge { display: inline-flex; align-items: center; padding: 0.4rem 1rem; border-radius: 50rem; font-weight: 700; font-size: 0.8rem; }

/* Tables QoE Fixes */
.table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 1.5rem; min-height: 300px; }
.table-modern { background: rgba(255, 255, 255, 0.70) !important; min-width: 800px; margin-bottom: 0;}
.table-modern th { background: rgba(248, 250, 252, 0.9) !important; color: var(--slate-700) !important; font-weight: 800; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; padding: 1.5rem; border-bottom: 2px solid rgba(0,0,0,0.1); }
.table-modern td { padding: 1.5rem; vertical-align: middle; border-bottom: 1px solid rgba(0,0,0,0.05); color: var(--slate-900) !important; font-weight: 600; background: transparent !important; }

/* Utilities */
.fw-black { font-weight: 900; letter-spacing: -1px; }
.text-emerald { color: #059669 !important; }
.bg-emerald-soft { background-color: #ecfdf5 !important; color: #047857 !important; }
.rupee::before { content: "₹"; margin-right: 2px; }
.mt-auto { margin-top: auto !important; } /* Flexbox magic for card buttons */

/* Auth Layout */
.auth-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 2rem; background: transparent; }
.auth-card { display: flex; background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(40px); border-radius: 2rem; overflow: hidden; box-shadow: 0 20px 60px rgba(31, 38, 135, 0.15); width: 100%; max-width: 1000px; border: 1px solid rgba(255,255,255,0.8); flex-direction: row;}
.auth-left { flex: 1; background: linear-gradient(135deg, rgba(5,150,105,0.8) 0%, rgba(4,120,87,0.9) 100%); color: white; padding: 4rem; display: flex; flex-direction: column; justify-content: center; position: relative; }
.auth-right { flex: 1; padding: 4rem; background: rgba(255,255,255,0.7); }
@media (max-width: 768px) { .auth-left { display: none; } .auth-right { padding: 2.5rem; } .auth-card { flex-direction: column; } }

/* Footer */
footer { background: #0f172a !important; padding: 3rem 0; margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1); z-index: 20; position: relative; width: 100%; color: white;}
footer h4 { color: #ffffff !important; }
footer p { color: #cbd5e1 !important; }

@keyframes fadeInDown { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
.animate-fade-in { animation: fadeInDown 0.5s cubic-bezier(0.165, 0.84, 0.44, 1) forwards; }
CSS;

// ==========================================
// 3. SHARED COMPONENTS
// ==========================================
$files['navbar.php'] = <<<'PHP'
<?php
$p = isset($path_prefix) ? $path_prefix : '';
$cp = basename($_SERVER['PHP_SELF']);
if(session_status() === PHP_SESSION_NONE) session_start();
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

$home_link = $p . 'index.php';
if ($role == 'farmer')   $home_link = $p . 'farmer/dashboard.php';
if ($role == 'supplier') $home_link = $p . 'supplier/dashboard.php';
if ($role == 'admin')    $home_link = $p . 'admin/dashboard.php';
if ($role == 'delivery') $home_link = $p . 'delivery/dashboard.php';
?>
<div class="bg-orb orb-1"></div><div class="bg-orb orb-2"></div><div class="bg-orb orb-3"></div>
<div id="toast-container"></div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<nav class="navbar navbar-expand-lg glass-nav sticky-top" id="mainNav">
  <div class="container-fluid px-lg-5">
    <a class="navbar-brand d-flex align-items-center" href="<?php echo $home_link; ?>">
        <div class="rounded-4 d-flex align-items-center justify-content-center me-2 shadow-sm text-white" style="width:40px; height:40px; background-color:#059669;">
            <i class="bi bi-tree-fill fs-5"></i>
        </div>
        Krishi<span style="color:#059669;">Portal</span>
    </a>
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <i class="bi bi-list fs-1" style="color:#0f172a;"></i>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-2">

        <?php if(!isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'index.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>index.php"><i class="bi bi-house me-1"></i> Home</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'crops.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>info/crops.php"><i class="bi bi-flower1 me-1"></i> Crop Data</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'schemes.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>info/schemes.php"><i class="bi bi-shield-check me-1"></i> Schemes</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'seasonal_advice.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>info/seasonal_advice.php"><i class="bi bi-cloud-sun me-1"></i> Guide</a></li>

        <?php elseif($role == 'farmer'): ?>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'dashboard.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>farmer/dashboard.php"><i class="bi bi-grid-1x2-fill me-1"></i> Overview</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'view_products.php' || $cp == 'place_order.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>farmer/view_products.php"><i class="bi bi-shop me-1"></i> Marketplace</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'my_orders.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>farmer/my_orders.php"><i class="bi bi-box-seam me-1"></i> My Orders</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'crops.php' || $cp == 'schemes.php' || $cp == 'seasonal_advice.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>info/crops.php"><i class="bi bi-journal-text me-1"></i> Info Portal</a></li>

        <?php elseif($role == 'supplier'): ?>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'dashboard.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>supplier/dashboard.php"><i class="bi bi-grid-1x2-fill me-1"></i> Overview</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'add_product.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>supplier/add_product.php"><i class="bi bi-plus-circle-fill me-1"></i> Add Inventory</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'manage_products.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>supplier/manage_products.php"><i class="bi bi-boxes me-1"></i> Manage Catalog</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'view_orders.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>supplier/view_orders.php"><i class="bi bi-receipt me-1"></i> Dispatch Orders</a></li>

        <?php elseif($role == 'admin'): ?>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'dashboard.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>admin/dashboard.php"><i class="bi bi-grid-1x2-fill me-1"></i> Overview</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'manage_users.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>admin/manage_users.php"><i class="bi bi-people-fill me-1"></i> Users</a></li>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'manage_products.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>admin/manage_products.php"><i class="bi bi-globe me-1"></i> Global Catalog</a></li>

        <?php elseif($role == 'delivery'): ?>
            <li class="nav-item"><a class="nav-link <?php echo ($cp == 'dashboard.php') ? 'active-link' : ''; ?>" href="<?php echo $p; ?>delivery/dashboard.php"><i class="bi bi-truck me-1"></i> Delivery Hub</a></li>

        <?php endif; ?>
      </ul>

      <div class="d-flex align-items-center gap-3">
        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="dropdown">
              <button class="btn btn-light rounded-pill fw-bold dropdown-toggle d-flex align-items-center border shadow-sm px-4 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="color:#0f172a;">
                <i class="bi bi-person-circle fs-5 me-2" style="color:#059669;"></i> <?php echo htmlspecialchars($_SESSION['name']); ?>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item fw-bold" href="<?php echo $p; ?>profile.php"><i class="bi bi-person-gear me-2"></i> Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item fw-bold text-danger" href="<?php echo $p; ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
              </ul>
            </div>
        <?php else: ?>
            <a class="text-decoration-none fw-bold px-3" style="color:#0f172a;" href="<?php echo $p; ?>login.php">Log In</a>
            <a class="btn-solid-emerald text-decoration-none" href="<?php echo $p; ?>register.php">Get Started</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<script>
    window.addEventListener('DOMContentLoaded', () => { document.body.classList.add('fade-in'); animateCounters(); });
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        if (window.scrollY > 20) nav.classList.add('scrolled');
        else nav.classList.remove('scrolled');
    });
    function togglePwd(id, btn) {
        var x = document.getElementById(id);
        if (x.type === "password") { x.type = "text"; btn.innerHTML = "<i class='bi bi-eye-slash'></i>"; }
        else { x.type = "password"; btn.innerHTML = "<i class='bi bi-eye'></i>"; }
    }
    function showToast(title, message, type='success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        const icon = type === 'success' ? '<i class="bi bi-check-circle-fill text-emerald fs-2"></i>' : '<i class="bi bi-exclamation-triangle-fill text-danger fs-2"></i>';
        toast.className = `toast-modern toast-${type}`;
        toast.innerHTML = `${icon} <div><h6 class="fw-black mb-0 text-slate-900">${title}</h6><span class="small fw-bold text-slate-600">${message}</span></div>`;
        container.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => { toast.classList.remove('show'); setTimeout(() => toast.remove(), 400); }, 4000);
    }
    function animateCounters() {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const duration = 1000; const increment = target / (duration / 16);
            let current = 0;
            const updateCounter = () => {
                current += increment;
                if (current < target) { counter.innerText = Math.ceil(current); requestAnimationFrame(updateCounter); }
                else { counter.innerText = target; }
            };
            updateCounter();
        });
    }
</script>
PHP;

$files['footer.php'] = <<<'PHP'
<footer>
    <div class="container text-center">
        <div class="d-flex justify-content-center align-items-center mb-4">
            <div class="rounded-3 d-flex align-items-center justify-content-center me-2 text-white" style="width:32px; height:32px; background-color:#059669;"><i class="bi bi-tree-fill"></i></div>
            <h4 class="fw-bold mb-0 tracking-tight">KrishiPortal</h4>
        </div>
        <p class="mb-2 text-sm text-slate-300">&copy; <?php echo date("Y"); ?> Indian Farm Information & Tools Ordering System.</p>
        <p class="small mb-0 opacity-50">Developed securely with Procedural PHP & MySQL (Semester 4 IT Diploma).</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
PHP;

// ==========================================
// 4. UTILITY PAGES
// ==========================================
$files['logout.php'] = <<<'PHP'
<?php
session_start();
session_destroy();
header("Location: index.php");
exit();
?>
PHP;

$files['unauthorized.php'] = <<<'PHP'
<?php $path_prefix = ''; session_start(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Unauthorized</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include 'navbar.php'; ?>
    <main class="flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="text-center p-5">
            <div class="animate-float mb-4 text-slate-300"><i class="bi bi-lock-fill" style="font-size:5rem; color:#ef4444;"></i></div>
            <h2 class="display-5 fw-black text-slate-900 mb-3">Access Denied</h2>
            <p class="fs-5 text-slate-600 mb-4">You don't have permission to view this page.</p>
            <a href="index.php" class="btn-solid-dark text-decoration-none py-3 px-5">Go Home</a>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</div></body></html>
PHP;

// ==========================================
// 5. PROFILE PAGE (Settings)
// ==========================================
$files['profile.php'] = <<<'PHP'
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
PHP;

// ==========================================
// 6. PUBLIC PAGES
// ==========================================
$files['index.php'] = <<<'PHP'
<?php $path_prefix = ''; require_once 'config/db.php'; require_once 'config/auth.php'; restrict_logged_in(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>KrishiPortal</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include 'navbar.php'; ?>
    <main class="flex-grow-1 d-flex flex-column justify-content-center">
        <div class="container text-center py-5 animate-fade-in">
            <div class="badge-category bg-white text-emerald border border-emerald mb-5 shadow-sm px-4 py-2 rounded-pill fw-bold" style="border-opacity: 0.3;"><i class="bi bi-stars me-1"></i> Empowering Indian Agriculture</div>
            <h1 class="display-2 fw-black mb-4 text-slate-900" style="letter-spacing: -2px;">Cultivate success with <br><span class="text-transparent bg-clip-text" style="background-image: linear-gradient(to right, #059669, #3b82f6); -webkit-background-clip: text; color: transparent;">modern farming.</span></h1>
            <p class="fs-5 text-slate-600 mx-auto mb-5" style="max-width: 700px;">Localized crop data, govt schemes, and a verified marketplace for tools and seeds.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="register.php" class="btn-solid-dark py-3 px-5 fs-5 text-decoration-none shadow-lg">Join Now</a>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</div></body></html>
PHP;

// ==========================================
// 7. AUTHENTICATION
// ==========================================
$files['login.php'] = <<<'PHP'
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
PHP;

$files['register.php'] = <<<'PHP'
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
PHP;

// ==========================================
// 8. INFO MODULE (RESTORED SEASONAL CARDS FULL TEXT)
// ==========================================
$files['info/crops.php'] = <<<'PHP'
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; allow_only_farmers_and_guests('../');
$res = mysqli_query($conn, "SELECT * FROM crops ORDER BY season, name");
?>
<!DOCTYPE html><html lang="en"><head><title>Crops</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 my-4 max-w-7xl animate-fade-in flex-grow-1">
        <div class="text-center mb-5 pb-3">
            <h2 class="display-5 fw-black tracking-tight mb-3 text-slate-900">Crop Knowledge Base</h2>
        </div>
        <div class="row g-4">
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <div class="col-lg-4 col-md-6 stagger-1">
                <div class="card-modern p-0 border-0 hover-lift glass-panel h-100 d-flex flex-column">
                    <div class="p-4 d-flex justify-content-between align-items-center bg-slate-50 border-bottom border-slate-200">
                        <h4 class="fw-black mb-0 text-slate-900"><i class="bi bi-tree me-2 text-emerald"></i> <?php echo htmlspecialchars($row['name']); ?></h4>
                        <span class="badge-category bg-white shadow-sm border border-slate-300"><?php echo htmlspecialchars($row['season']); ?></span>
                    </div>
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <div class="d-flex justify-content-between pb-3 mb-3 border-bottom border-slate-200" style="border-bottom-style: dashed !important;"><span class="small fw-bold text-uppercase text-slate-600">Soil</span><span class="fw-bold text-slate-900 text-end"><?php echo htmlspecialchars($row['soil_type']); ?></span></div>
                        <div class="d-flex justify-content-between pb-3 mb-3 border-bottom border-slate-200" style="border-bottom-style: dashed !important;"><span class="small fw-bold text-uppercase text-slate-600">Water</span><span class="fw-bold text-slate-900 text-end"><?php echo htmlspecialchars($row['water_requirement']); ?></span></div>
                        <div class="d-flex justify-content-between pb-3 mb-4"><span class="small fw-bold text-uppercase text-slate-600">Yield</span><span class="fw-black text-emerald text-end"><?php echo htmlspecialchars($row['average_yield']); ?></span></div>
                        <div class="pt-2 text-center mt-auto"><span class="d-block small fw-bold text-uppercase mb-2 text-slate-900">Fertilizer (NPK)</span><span class="px-3 py-2 rounded-4 d-block fw-black text-slate-900 bg-white border border-slate-300 shadow-sm"><?php echo htmlspecialchars($row['fertilizer_recommendation']); ?></span></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

$files['info/schemes.php'] = <<<'PHP'
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; allow_only_farmers_and_guests('../');
$res = mysqli_query($conn, "SELECT * FROM schemes");
?>
<!DOCTYPE html><html lang="en"><head><title>Schemes</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 my-4 animate-fade-in flex-grow-1" style="max-width: 800px;">
        <div class="text-center mb-5 pb-3">
            <h2 class="display-5 fw-black tracking-tight mb-3 text-slate-900">Welfare Schemes</h2>
        </div>
        <div class="row g-4">
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <div class="col-12 stagger-1">
                <div class="card-modern glass-panel p-4 p-md-5 hover-lift border-start border-5" style="border-left-color: #3b82f6 !important;">
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom border-slate-200">
                        <div class="bg-white text-primary p-3 rounded-4 me-4 fs-3 shadow-sm border border-slate-200"><i class="bi bi-shield-check"></i></div>
                        <h3 class="fw-black mb-0 text-slate-900"><?php echo htmlspecialchars($row['name']); ?></h3>
                    </div>
                    <div class="ms-md-2 ps-md-4">
                        <p class="mb-3 fs-6 text-slate-800" style="line-height: 1.7;"><strong class="d-block mb-1 text-slate-900">Objective:</strong> <?php echo htmlspecialchars($row['description']); ?></p>
                        <p class="mb-4 fs-6 text-slate-800" style="line-height: 1.7;"><strong class="d-block mb-1 text-slate-900">Eligibility:</strong> <?php echo htmlspecialchars($row['eligibility']); ?></p>
                        <div class="p-4 rounded-4 fw-bold border d-flex align-items-center shadow-sm text-emerald bg-emerald-soft border-emerald" style="border-opacity:0.25;">
                            <i class="bi bi-cash-coin fs-2 me-3"></i>
                            <div><span class="d-block small fw-black text-uppercase tracking-wider mb-1 text-emerald">Direct Benefits</span><span class="fs-5 text-emerald-700"><?php echo htmlspecialchars($row['benefits']); ?></span></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

$files['info/seasonal_advice.php'] = <<<'PHP'
<?php $path_prefix = '../'; require_once '../config/auth.php'; allow_only_farmers_and_guests('../'); ?>
<!DOCTYPE html><html lang="en"><head><title>Advice</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 my-4 max-w-7xl animate-fade-in flex-grow-1">
        <div class="text-center mb-5 pb-3">
            <h2 class="display-5 fw-black tracking-tight mb-3 text-slate-900">Seasonal Guidance</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="season-card kharif">
                    <i class="bi bi-cloud-rain-heavy season-icon-bg"></i>
                    <div class="position-relative z-1">
                        <h3 class="fw-black mb-3 text-slate-900">Kharif Season</h3>
                        <div class="season-badge kharif"><i class="bi bi-calendar-event me-2"></i> JUNE TO OCTOBER</div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Land Prep</h6>
                            <p class="small text-slate-700">Prepare land before first showers. Check drainage systems to prevent waterlogging.</p>
                        </div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Irrigation</h6>
                            <p class="small text-slate-700">Highly dependent on monsoon rains. Conserve rainwater where possible.</p>
                        </div>
                        <div>
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Fertilizer</h6>
                            <p class="small mb-0 text-slate-700">Use basal dose at sowing time. Top dressing required after 30 days.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="season-card rabi">
                    <i class="bi bi-snow season-icon-bg"></i>
                    <div class="position-relative z-1">
                        <h3 class="fw-black mb-3 text-slate-900">Rabi Season</h3>
                        <div class="season-badge rabi"><i class="bi bi-calendar-event me-2"></i> NOV TO APRIL</div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Land Prep</h6>
                            <p class="small text-slate-700">Plough the field well to retain sub-soil moisture. Ensure a fine seedbed.</p>
                        </div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Irrigation</h6>
                            <p class="small text-slate-700">Requires timely canal or tube-well irrigation at critical growth stages.</p>
                        </div>
                        <div>
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Fertilizer</h6>
                            <p class="small mb-0 text-slate-700">Apply full dose of Phosphorus and Potash before sowing.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="season-card zaid">
                    <i class="bi bi-brightness-high season-icon-bg"></i>
                    <div class="position-relative z-1">
                        <h3 class="fw-black mb-3 text-slate-900">Zaid Season</h3>
                        <div class="season-badge zaid"><i class="bi bi-calendar-event me-2"></i> MARCH TO JUNE</div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Land Prep</h6>
                            <p class="small text-slate-700">Deep ploughing recommended to expose soil to hot sun and kill hidden pests.</p>
                        </div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Irrigation</h6>
                            <p class="small text-slate-700">Intensive irrigation required due to heat. Drip irrigation is highly recommended.</p>
                        </div>
                        <div>
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Fertilizer</h6>
                            <p class="small mb-0 text-slate-700">Use liquid fertilizers through fertigation for rapid absorption.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

// ==========================================
// 8. FARMER MODULE (RESTORED DASHBOARD CARDS)
// ==========================================
$files['farmer/dashboard.php'] = <<<'PHP'
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('farmer', '../');
$uid = $_SESSION['user_id'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM orders WHERE farmer_id = $uid"))['t'];
?>
<!DOCTYPE html><html lang="en"><head><title>Dashboard</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h2>
        
        <div class="row g-4 mb-5">
            <div class="col-md-6 stagger-1">
                <div class="card-modern glass-panel h-100 hover-lift marketplace-card p-5" onclick="window.location.href='my_orders.php'">
                    <span class="fw-bold small text-uppercase tracking-wider text-slate-600 mb-2">Total Orders</span>
                    <h1 class="display-3 fw-black mb-4 text-slate-900 counter" data-target="<?php echo $total_orders; ?>">0</h1>
                    <span class="fw-bold mt-auto text-emerald">View order history &rarr;</span>
                </div>
            </div>
            <div class="col-md-6 stagger-2">
                <div class="card-modern glass-panel h-100 hover-lift border-emerald bg-emerald-soft marketplace-card p-5" onclick="window.location.href='view_products.php'">
                    <span class="fw-bold small text-uppercase tracking-wider text-emerald mb-2">Need Tools?</span>
                    <h3 class="display-5 fw-black mb-4 tracking-tight mt-2 text-emerald-700">Browse Shop</h3>
                    <span class="fw-bold mt-auto text-emerald-700">Buy seeds & fertilizers &rarr;</span>
                </div>
            </div>
        </div>

        <h4 class="fw-black text-slate-900 mb-4 tracking-tight mt-5"><i class="bi bi-cloud-sun text-emerald me-2"></i> Current Seasonal Guide</h4>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="season-card kharif h-100">
                    <i class="bi bi-cloud-rain-heavy season-icon-bg"></i>
                    <div class="position-relative z-1">
                        <h3 class="fw-black mb-3 text-slate-900">Kharif Season</h3>
                        <div class="season-badge kharif"><i class="bi bi-calendar-event me-2"></i> JUNE TO OCTOBER</div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Land Prep</h6>
                            <p class="small text-slate-700">Prepare land before first showers. Check drainage systems to prevent waterlogging.</p>
                        </div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Irrigation</h6>
                            <p class="small text-slate-700">Highly dependent on monsoon rains. Conserve rainwater where possible.</p>
                        </div>
                        <div>
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Fertilizer</h6>
                            <p class="small mb-0 text-slate-700">Use basal dose at sowing time. Top dressing required after 30 days.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="season-card rabi h-100">
                    <i class="bi bi-snow season-icon-bg"></i>
                    <div class="position-relative z-1">
                        <h3 class="fw-black mb-3 text-slate-900">Rabi Season</h3>
                        <div class="season-badge rabi"><i class="bi bi-calendar-event me-2"></i> NOV TO APRIL</div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Land Prep</h6>
                            <p class="small text-slate-700">Plough the field well to retain sub-soil moisture. Ensure a fine seedbed.</p>
                        </div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Irrigation</h6>
                            <p class="small text-slate-700">Requires timely canal or tube-well irrigation at critical growth stages.</p>
                        </div>
                        <div>
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Fertilizer</h6>
                            <p class="small mb-0 text-slate-700">Apply full dose of Phosphorus and Potash before sowing.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="season-card zaid h-100">
                    <i class="bi bi-brightness-high season-icon-bg"></i>
                    <div class="position-relative z-1">
                        <h3 class="fw-black mb-3 text-slate-900">Zaid Season</h3>
                        <div class="season-badge zaid"><i class="bi bi-calendar-event me-2"></i> MARCH TO JUNE</div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Land Prep</h6>
                            <p class="small text-slate-700">Deep ploughing recommended to expose soil to hot sun and kill hidden pests.</p>
                        </div>
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Irrigation</h6>
                            <p class="small text-slate-700">Intensive irrigation required due to heat. Drip irrigation is highly recommended.</p>
                        </div>
                        <div>
                            <h6 class="fw-bold small text-uppercase tracking-wider mb-2 text-slate-900">Fertilizer</h6>
                            <p class="small mb-0 text-slate-700">Use liquid fertilizers through fertigation for rapid absorption.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

$files['farmer/view_products.php'] = <<<'PHP'
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('farmer', '../');
$cat = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$sql = "SELECT p.*, u.name as supplier FROM products p INNER JOIN users u ON p.supplier_id = u.id WHERE p.stock > 0";
if($cat) $sql .= " AND p.category = '$cat'";
if($search) $sql .= " AND p.name LIKE '%$search%'";
$sql .= " ORDER BY p.id DESC";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html><html lang="en"><head><title>Marketplace</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <div class="mb-5 pb-4 border-bottom border-slate-300">
            <h2 class="display-6 fw-black tracking-tight mb-4 text-slate-900">Agri Marketplace</h2>
            <form method="GET" class="d-flex flex-wrap gap-3 mt-2 align-items-center">
                <div class="flex-grow-1"><input type="text" name="search" class="form-control-modern" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>"></div>
                <div style="width: 250px;"><select name="category" class="form-control-modern cursor-pointer"><option value="">All Categories</option><option value="Seeds" <?php if($cat=='Seeds') echo 'selected';?>>Seeds</option><option value="Fertilizers" <?php if($cat=='Fertilizers') echo 'selected';?>>Fertilizers</option><option value="Tools" <?php if($cat=='Tools') echo 'selected';?>>Tools & Machinery</option></select></div>
                <div><button type="submit" class="btn-solid-dark py-3 px-5 m-0 h-100">Filter</button></div>
            </form>
        </div>
        <div class="row g-4">
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card-modern h-100 marketplace-card glass-panel" onclick="window.location.href='place_order.php?id=<?php echo $row['id']; ?>'">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge-category"><?php echo htmlspecialchars($row['category']); ?></span>
                            <span class="modern-badge bg-emerald-soft text-emerald border border-emerald border-opacity-25">Stock: <?php echo $row['stock']; ?></span>
                        </div>
                        <h4 class="fw-bold mb-2 text-slate-900 text-truncate"><?php echo htmlspecialchars($row['name']); ?></h4>
                        <p class="small text-slate-700 mb-4 flex-grow-1" style="height:40px; overflow:hidden;"><?php echo htmlspecialchars($row['description']); ?></p>
                        <div class="mt-auto pt-4 d-flex justify-content-between align-items-center border-top border-slate-200">
                            <div><span class="d-block small fw-bold text-uppercase mb-1 text-slate-600">Price</span><h3 class="fw-black mb-0 rupee text-slate-900"><?php echo number_format($row['price'],0); ?></h3></div>
                            <span class="btn-solid-dark px-4 py-2">Buy</span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <?php if(mysqli_num_rows($res) == 0): ?>
            <div class="col-12"><div class="card-modern glass-panel p-5 text-center bg-white"><div class="animate-float mb-3 text-slate-300"><i class="bi bi-cart-x" style="font-size: 4rem;"></i></div><h4 class="fw-bold text-slate-800">No products found</h4><a href="view_products.php" class="btn-outline-slate mt-2 fw-bold text-decoration-none">Clear Filters</a></div></div>
            <?php endif; ?>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

$files['farmer/place_order.php'] = <<<'PHP'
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
PHP;

$files['farmer/my_orders.php'] = <<<'PHP'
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
PHP;

// ==========================================
// 9. SUPPLIER MODULE
// ==========================================
$files['supplier/dashboard.php'] = <<<'PHP'
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('supplier', '../');
$uid = $_SESSION['user_id'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM products WHERE supplier_id = $uid"))['t'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM orders o INNER JOIN products p ON o.product_id=p.id WHERE p.supplier_id=$uid"))['t'];
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM products WHERE supplier_id = $uid AND stock <= 10"))['t'];
?>
<!DOCTYPE html><html lang="en"><head><title>Supplier Dashboard</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Supplier Panel</h2>
        <?php if($low_stock > 0): ?><div class="d-flex align-items-center gap-3 p-4 rounded-4 border border-warning bg-warning bg-opacity-10 mb-4"><i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i><div><h6 class="fw-black mb-0">Inventory Alert</h6><span class="small fw-medium"><?php echo $low_stock; ?> items are running low. <a href="manage_products.php" class="text-dark fw-bold">Update now.</a></span></div></div><?php endif; ?>
        <div class="row g-4 mb-5">
            <div class="col-md-6"><div class="card-modern glass-panel p-5 marketplace-card" onclick="window.location.href='manage_products.php'"><span class="fw-bold small text-uppercase tracking-wider mb-2 text-primary">Active Listings</span><h1 class="display-3 fw-black mb-4 text-slate-900 counter" data-target="<?php echo $total_products; ?>">0</h1><span class="fw-bold text-primary">Manage Catalog &rarr;</span></div></div>
            <div class="col-md-6"><div class="card-modern glass-panel p-5 marketplace-card bg-emerald-soft" onclick="window.location.href='view_orders.php'"><span class="fw-bold small text-uppercase tracking-wider mb-2 text-emerald">Total Sales Orders</span><h1 class="display-3 fw-black mb-4 text-emerald-700 counter" data-target="<?php echo $total_orders; ?>">0</h1><span class="fw-bold text-emerald-700">Process Orders &rarr;</span></div></div>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

$files['supplier/add_product.php'] = <<<'PHP'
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
PHP;

$files['supplier/manage_products.php'] = <<<'PHP'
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
PHP;

$files['supplier/view_orders.php'] = <<<'PHP'
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('supplier', '../');
$uid = $_SESSION['user_id']; $msg = '';

if(isset($_POST['order_id']) && isset($_POST['status'])) {
    $oid = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    if(in_array($new_status, ['Pending', 'Packed'])) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=? AND product_id IN (SELECT id FROM products WHERE supplier_id=?)");
        mysqli_stmt_bind_param($stmt, "sii", $new_status, $oid, $uid);
        if(mysqli_stmt_execute($stmt)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Updated', 'Order marked as $new_status.', 'success'));</script>";
    }
}

$sql = "SELECT o.*, p.name as pname, fu.name as fname, du.name as dname 
        FROM orders o 
        INNER JOIN products p ON o.product_id=p.id 
        INNER JOIN users fu ON o.farmer_id=fu.id 
        LEFT JOIN users du ON o.delivery_boy_id=du.id 
        WHERE p.supplier_id=? ORDER BY o.id DESC";
$stmt = mysqli_prepare($conn, $sql); mysqli_stmt_bind_param($stmt, "i", $uid); mysqli_stmt_execute($stmt); $res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html><html lang="en"><head><title>Sales Orders</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; echo $msg; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <div class="mb-5 pb-4 border-bottom border-slate-300">
            <h2 class="display-6 fw-black mb-2 tracking-tight text-slate-900">Dispatch Orders</h2>
            <p class="text-slate-600">Mark orders as <strong>Packed</strong> when ready. The delivery team handles the rest.</p>
        </div>
        <div class="card-modern glass-panel p-0 overflow-hidden"><div class="table-responsive"><table class="table table-modern align-middle">
            <thead><tr><th>Order ID</th><th>Customer Detail</th><th>Revenue</th><th>Delivery Agent</th><th class="text-end">Dispatch Status</th></tr></thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td>
                    <strong class="d-block text-slate-900">#ORD-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></strong>
                    <span class="small fw-bold text-slate-600"><?php echo date('d M Y', strtotime($row['order_date'])); ?></span>
                </td>
                <td>
                    <strong class="d-block mb-1 text-slate-900"><?php echo htmlspecialchars($row['pname']); ?> <span class="modern-badge bg-slate-100 border">x<?php echo htmlspecialchars($row['quantity']); ?></span></strong>
                    <span class="small text-slate-700 d-block"><i class="bi bi-person"></i> <?php echo htmlspecialchars($row['fname']); ?></span>
                    <span class="small text-slate-500 d-block"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($row['delivery_address'] ?? 'N/A'); ?></span>
                </td>
                <td class="fw-black fs-5 rupee text-emerald"><?php echo number_format($row['total_price'], 0); ?></td>
                <td>
                    <?php if(!empty($row['dname'])): ?>
                        <span class="fw-bold" style="color:#8b5cf6;"><i class="bi bi-person-badge me-1"></i><?php echo htmlspecialchars($row['dname']); ?></span>
                    <?php else: ?>
                        <span class="small text-slate-400 fw-bold">Awaiting pickup</span>
                    <?php endif; ?>
                </td>
                <td class="text-end">
                    <?php if($row['status'] == 'Pending'): ?>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="status" value="Packed">
                            <button type="submit" class="btn-solid-emerald px-4 py-2 text-sm">Mark as Packed</button>
                        </form>
                    <?php elseif($row['status'] == 'Cancelled'): ?>
                        <span class="modern-badge bg-danger bg-opacity-10 text-danger border border-danger shadow-sm">Cancelled</span>
                    <?php elseif($row['status'] == 'Packed'): ?>
                        <span class="modern-badge bg-primary bg-opacity-10 text-primary border border-primary shadow-sm">Waiting for Pickup</span>
                    <?php else: ?>
                        <span class="modern-badge bg-emerald-soft text-emerald border border-emerald"><?php echo $row['status']; ?></span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($res) == 0): ?>
            <tr><td colspan="5" class="p-5 text-center text-slate-600"><div class="animate-float mb-3"><i class="bi bi-inbox text-slate-300" style="font-size:3rem;"></i></div><h5 class="fw-bold text-slate-800">No orders yet</h5></td></tr>
            <?php endif; ?>
            
            </tbody>
        </table></div></div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

// ==========================================
// 10. DELIVERY BOY MODULE
// ==========================================
$files['delivery/dashboard.php'] = <<<'PHP'
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('delivery', '../');
$uid = $_SESSION['user_id']; $msg = '';

if(isset($_POST['accept_id'])) {
    $oid = intval($_POST['accept_id']);
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status='Out for Delivery', delivery_boy_id=? WHERE id=? AND status='Packed'");
    mysqli_stmt_bind_param($stmt, "ii", $uid, $oid);
    if(mysqli_stmt_execute($stmt)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Accepted', 'Added to your active deliveries.', 'success'));</script>";
}

if(isset($_POST['complete_id'])) {
    $oid = intval($_POST['complete_id']);
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status='Delivered' WHERE id=? AND delivery_boy_id=? AND status='Out for Delivery'");
    mysqli_stmt_bind_param($stmt, "ii", $oid, $uid);
    if(mysqli_stmt_execute($stmt)) $msg = "<script>document.addEventListener('DOMContentLoaded', () => showToast('Completed', 'Delivery marked as successful.', 'success'));</script>";
}

$pool = mysqli_query($conn, "SELECT o.*, p.name as pname, u.name as fname, u.phone_number as fphone FROM orders o INNER JOIN products p ON o.product_id=p.id INNER JOIN users u ON o.farmer_id=u.id WHERE o.status='Packed' ORDER BY o.id ASC");
$active = mysqli_query($conn, "SELECT o.*, p.name as pname, u.name as fname, u.phone_number as fphone FROM orders o INNER JOIN products p ON o.product_id=p.id INNER JOIN users u ON o.farmer_id=u.id WHERE o.status='Out for Delivery' AND o.delivery_boy_id=$uid ORDER BY o.id ASC");
?>
<!DOCTYPE html><html lang="en"><head><title>Delivery Hub</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; echo $msg; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">Delivery Hub</h2>
        
        <div class="row g-5">
            <div class="col-lg-6">
                <h4 class="fw-bold mb-4 text-emerald"><i class="bi bi-bicycle me-2"></i> My Active Deliveries</h4>
                <div class="d-flex flex-column gap-4">
                    <?php while($row = mysqli_fetch_assoc($active)): ?>
                    <div class="card-modern p-4 border-emerald bg-emerald-soft">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div><strong class="d-block text-slate-900 fs-5"><?php echo htmlspecialchars($row['fname']); ?></strong><span class="small fw-bold text-slate-700"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($row['fphone']); ?></span></div>
                            <span class="modern-badge bg-danger text-white border-danger shadow-sm px-3 py-2 fs-6"><i class="bi bi-cash"></i> Collect ₹<?php echo number_format($row['total_price'],0); ?></span>
                        </div>
                        <p class="text-slate-800 fw-medium bg-white p-3 rounded-4 border border-slate-200"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo htmlspecialchars($row['delivery_address']); ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-slate-600"><i class="bi bi-box-seam me-1"></i> <?php echo htmlspecialchars($row['pname']); ?> (x<?php echo $row['quantity']; ?>)</span>
                            <form method="POST"><input type="hidden" name="complete_id" value="<?php echo $row['id']; ?>"><button class="btn-solid-emerald px-4 py-2">Mark Delivered</button></form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($active)==0): ?><div class="card-modern p-4 text-center text-slate-500"><i class="bi bi-check-circle fs-1 mb-2"></i><h5 class="fw-bold">No active deliveries.</h5></div><?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <h4 class="fw-bold mb-4 text-slate-900"><i class="bi bi-inbox me-2"></i> Available For Pickup</h4>
                <div class="d-flex flex-column gap-3">
                    <?php while($row = mysqli_fetch_assoc($pool)): ?>
                    <div class="card-modern p-4 glass-panel border-start border-4 border-primary">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong class="text-slate-900">#ORD-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></strong>
                            <span class="rupee fw-black text-emerald fs-5"><?php echo number_format($row['total_price'],0); ?></span>
                        </div>
                        <p class="mb-3 small text-slate-600"><i class="bi bi-geo-alt"></i> To: <?php echo htmlspecialchars($row['delivery_address']); ?></p>
                        <form method="POST" class="text-end"><input type="hidden" name="accept_id" value="<?php echo $row['id']; ?>"><button class="btn-solid-dark px-4 py-2 text-sm">Accept Pickup</button></form>
                    </div>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($pool)==0): ?><div class="card-modern p-4 text-center text-slate-400"><h6 class="fw-bold">Pool is empty.</h6></div><?php endif; ?>
                </div>
            </div>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

// ==========================================
// 11. ADMIN MODULE
// ==========================================
$files['admin/dashboard.php'] = <<<'PHP'
<?php
$path_prefix = '../'; require_once '../config/db.php'; require_once '../config/auth.php'; check_role('admin', '../');
$t_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM users WHERE role!='admin'"))['t'];
$t_prods = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM products"))['t'];
?>
<!DOCTYPE html><html lang="en"><head><title>Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"><link href="../css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include '../navbar.php'; ?>
    <main class="container py-5 flex-grow-1 animate-fade-in">
        <h2 class="display-6 fw-black mb-5 tracking-tight text-slate-900">System Administration</h2>
        <div class="row g-4 mb-5">
            <div class="col-md-6"><div class="card-modern p-5 border-top border-4 border-danger"><span class="fw-bold text-uppercase small mb-2 text-slate-600">Total Users</span><h2 class="display-4 fw-black counter" data-target="<?php echo $t_users; ?>">0</h2></div></div>
            <div class="col-md-6"><div class="card-modern p-5 border-top border-4 border-primary"><span class="fw-bold text-uppercase small mb-2 text-slate-600">Active Products</span><h2 class="display-4 fw-black counter" data-target="<?php echo $t_prods; ?>">0</h2></div></div>
        </div>
        <div class="d-flex gap-3">
            <a href="manage_users.php" class="btn-solid-dark py-3 px-5">Manage Users</a>
            <a href="manage_products.php" class="btn-solid-emerald py-3 px-5">Manage Global Catalog</a>
        </div>
    </main>
<?php include '../footer.php'; ?></div></body></html>
PHP;

$files['admin/manage_users.php'] = <<<'PHP'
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
PHP;

$files['admin/manage_products.php'] = <<<'PHP'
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
PHP;

// ==========================================
// 12. DATABASE SQL SEED - V29 (FIXED WIKIMEDIA IMAGES)
// ==========================================
$files['database.sql'] = <<<'SQL'
CREATE DATABASE IF NOT EXISTS indian_farm_portal;
USE indian_farm_portal;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS orders; DROP TABLE IF EXISTS products; DROP TABLE IF EXISTS crops; DROP TABLE IF EXISTS schemes; DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), email VARCHAR(100) UNIQUE, phone_number VARCHAR(20), password VARCHAR(255), role ENUM('farmer','supplier','admin','delivery'), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, supplier_id INT, name VARCHAR(100), category ENUM('Seeds','Fertilizers','Tools'), description TEXT, price DECIMAL(10,2), stock INT, image_url VARCHAR(255), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (supplier_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, farmer_id INT, product_id INT, delivery_boy_id INT NULL, quantity INT, total_price DECIMAL(10,2), status VARCHAR(50) DEFAULT 'Pending', delivery_address TEXT, payment_method VARCHAR(50) DEFAULT 'COD', order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (farmer_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE, FOREIGN KEY (delivery_boy_id) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE crops (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), season VARCHAR(50), suitable_states VARCHAR(255), water_requirement VARCHAR(100), fertilizer_recommendation TEXT, soil_type VARCHAR(100), average_yield VARCHAR(100), common_diseases TEXT);
CREATE TABLE schemes (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150), description TEXT, eligibility TEXT, benefits TEXT);

INSERT INTO users (name, email, phone_number, password, role) VALUES 
('Admin Secure', 'admin@farm.in', '9999999999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), 
('Agri Supplies Co.', 'supplier@farm.in', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'supplier'), 
('Ramesh Kisan', 'farmer@farm.in', '9123456780', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer'),
('Raju Logistics', 'delivery@farm.in', '9000000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'delivery');

INSERT INTO crops (name, season, suitable_states, water_requirement, fertilizer_recommendation, soil_type, average_yield, common_diseases) VALUES 
('Wheat', 'Rabi', 'Punjab, Haryana, UP, MP', '250-400 mm', 'NPK 120:60:40 kg/ha', 'Clay loam', '15 q/acre', 'Rust, Smut'), 
('Rice', 'Kharif', 'West Bengal, UP, Punjab', '900-2500 mm', 'NPK 100:50:50 kg/ha', 'Clayey', '20 q/acre', 'Blast'),
('Cotton', 'Kharif', 'Gujarat, Maharashtra', '500-700 mm', 'NPK 120:60:60 kg/ha', 'Black soil', '10 q/acre', 'Bollworm'),
('Sugarcane', 'Annual', 'UP, Maharashtra', '1500-2500 mm', 'NPK 250:100:100 kg/ha', 'Deep loamy', '35 tons/acre', 'Red Rot'),
('Groundnut', 'Kharif', 'Gujarat, Andhra Pradesh', '500-700 mm', 'NPK 20:40:40 kg/ha', 'Sandy loam', '8 q/acre', 'Tikka Disease'),
('Potato', 'Rabi', 'UP, West Bengal, Bihar', '500 mm', 'NPK 120:80:100 kg/ha', 'Sandy loam', '100 q/acre', 'Late Blight'),
('Tomato', 'Zaid', 'Andhra Pradesh, MP', '600-800 mm', 'NPK 100:50:50 kg/ha', 'Well drained loam', '120 q/acre', 'Leaf Curl'),
('Soybean', 'Kharif', 'MP, Maharashtra', '400-500 mm', 'NPK 20:60:40 kg/ha', 'Clay loam', '12 q/acre', 'Yellow Mosaic'),
('Mustard', 'Rabi', 'Rajasthan, UP, Haryana', '200-300 mm', 'NPK 60:40:40 kg/ha', 'Loamy soil', '8 q/acre', 'White Rust');

INSERT INTO schemes (name, description, eligibility, benefits) VALUES 
('PM-KISAN', 'Pradhan Mantri Kisan Samman Nidhi.', 'All landholding farmer families.', '₹6000 per year.'), 
('Fasal Bima Yojana', 'Crop insurance scheme.', 'Farmers growing notified crops.', 'Risk cover against weather hazards.');

INSERT INTO products (supplier_id, name, category, description, price, stock, image_url) VALUES 
(2, 'Premium Wheat Seeds', 'Seeds', 'High yielding rust-proof variety.', 1800.00, 500, 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/23/Wheat_grains.jpg/500px-Wheat_grains.jpg'), 
(2, 'IR64 Paddy Seeds', 'Seeds', 'Premium quality Kharif season seeds.', 2200.00, 300, 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Rice_grains_%28IRRI%29.jpg/500px-Rice_grains_%28IRRI%29.jpg'),
(2, 'Urea 46% N (Neem Coated)', 'Fertilizers', 'Slow-release Nitrogen fertilizer.', 266.00, 10, 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/Urea.jpg/500px-Urea.jpg'), 
(2, 'Knapsack Sprayer (16L)', 'Tools', '16 Liter manual agricultural sprayer.', 1500.00, 80, 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Knapsack_sprayer.jpg/500px-Knapsack_sprayer.jpg'),
(2, 'Neem Oil Organic Pesticide', 'Fertilizers', 'Cold-pressed organic neem oil extract.', 450.00, 150, 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/ca/Neem_oil.jpg/500px-Neem_oil.jpg'),
(2, 'Tractor Cultivator', 'Tools', 'Heavy duty 9-tine cultivator for land prep.', 25000.00, 5, 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4b/Tractor_with_cultivator.jpg/500px-Tractor_with_cultivator.jpg'),
(2, 'Drip Irrigation Starter Kit', 'Tools', 'Complete micro-irrigation set for 1 acre.', 8500.00, 20, 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Drip_irrigation_system.jpg/500px-Drip_irrigation_system.jpg'),
(2, 'Organic Compost (50kg)', 'Fertilizers', 'Enriched vermicompost for better soil health.', 350.00, 200, 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/48/Compost_Pile.jpg/500px-Compost_Pile.jpg');
SQL;

// FILE GENERATION EXECUTION
foreach ($files as $path => $content) {
    $dir = dirname($path);
    if ($dir != '.' && !is_dir($dir)) mkdir($dir, 0777, true);
    file_put_contents($path, trim($content));
}

echo "<div style='font-family: Arial; padding: 50px; text-align: center; background: #ecfdf5; border: 2px solid #10b981; border-radius: 20px; max-width: 600px; margin: 100px auto; box-shadow: 0 10px 30px rgba(0,0,0,0.1);'>";
echo "<h1 style='color: #047857; font-weight: 900;'>✨ Master V29 Generated!</h1>";
echo "<p style='color: #64748b; font-size: 18px;'>Added beautiful 'Empty States' to all tables and restored the Delivery Agent column formatting.</p>";
echo "<a href='index.php' style='display: inline-block; padding: 15px 35px; background: #0f172a; color: white; text-decoration: none; border-radius: 50px; font-weight: bold; font-size: 18px; margin-top: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);'>Go to Website 🚀</a>";
echo "</div>";
?>
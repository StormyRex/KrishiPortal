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
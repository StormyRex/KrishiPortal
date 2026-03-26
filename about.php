<?php $path_prefix = ''; require_once 'config/db.php'; session_start(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>About</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="css/style.css?v=<?php echo time(); ?>" rel="stylesheet"></head>
<body><div class="main-wrapper">
    <?php include 'navbar.php'; ?>
    <main class="container py-5 my-5 max-w-5xl animate-fade-in flex-grow-1 d-flex align-items-center">
        <div class="card-modern glass-panel p-md-5 text-center w-100">
            <h2 class="display-5 fw-black mb-4 tracking-tight text-slate-900">System Architecture</h2>
            <p class="fs-5 mx-auto text-slate-600" style="line-height: 1.8;">Academic simulation for IT Diploma students (Semester 4). Built with Procedural PHP & MySQL.</p>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</div></body></html>
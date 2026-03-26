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
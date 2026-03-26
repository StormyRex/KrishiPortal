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
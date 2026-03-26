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
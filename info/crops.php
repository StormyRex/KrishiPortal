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
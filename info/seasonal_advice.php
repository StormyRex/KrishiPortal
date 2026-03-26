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
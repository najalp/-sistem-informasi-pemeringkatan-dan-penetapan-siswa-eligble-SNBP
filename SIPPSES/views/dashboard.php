<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Sistem SNBP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{
            --primary:#2c3e50; --primary-dark:#1f2d3d; --accent:#6c5ce7;
            --success:#27ae60; --danger:#e74c3c; --warning:#f39c12; --info:#3498db;
            --bg:#f4f4f4; --surface:#fff; --muted:#7f8c8d; --border:#e1e5ea;
        }
        *{box-sizing:border-box}
        body{font-family:"Segoe UI",system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--primary);font-size:14px}
        .btn{height:38px;border-radius:6px;font-size:14px;font-weight:500}
        .btn-primary{--bs-btn-bg:var(--primary);--bs-btn-border-color:var(--primary);--bs-btn-hover-bg:var(--primary-dark);--bs-btn-hover-border-color:var(--primary-dark)}
        .btn-accent{background:var(--accent);border:1px solid var(--accent);color:#fff}
        .btn-accent:hover{background:#5b4bd6;border-color:#5b4bd6;color:#fff}
        .btn-danger{--bs-btn-bg:var(--danger);--bs-btn-border-color:var(--danger)}
        .card{border:1px solid var(--border);border-radius:8px;box-shadow:0 1px 3px rgba(44,62,80,.08)}
        .card-header{background:#fff;border-bottom:1px solid var(--border);font-weight:600;padding:14px 20px}
        .form-control,.form-select{height:38px;border-color:var(--border);border-radius:6px;font-size:14px}
        .form-control:focus,.form-select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(108,92,231,.18)}
        .form-label{font-size:13px;font-weight:600;margin-bottom:6px}
        .text-muted2{color:var(--muted)}
        h1.page-title{font-size:24px;font-weight:700;margin:0}
        .breadcrumb{font-size:13px;margin-bottom:12px}
        .breadcrumb a{color:var(--muted);text-decoration:none}
        .stat-card{padding:18px 20px;height:100%}
        .stat-card .stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px}
        .stat-card .stat-value{font-size:32px;font-weight:700;line-height:1.1;margin-top:10px}
        .stat-card .stat-label{font-size:12px;color:var(--muted)}
        .quick-link{display:flex;align-items:center;gap:10px;padding:14px 16px;border:1px solid var(--border);border-radius:8px;background:#fff;text-decoration:none;color:var(--primary);font-weight:600;transition:.15s}
        .quick-link:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(44,62,80,.10);color:var(--accent);border-color:#cfc7f5}
        .quick-link i{font-size:20px;color:var(--accent)}
        .badge-status{display:inline-flex;align-items:center;gap:4px;border-radius:999px;padding:5px 10px;font-size:12px;font-weight:600;white-space:nowrap}
        .badge-layak{background:#eafaf1;color:var(--success)}
        .badge-tidak{background:#fdedec;color:var(--danger)}
        .table>thead th{background:#f8f9fa;font-size:12px;text-transform:uppercase;letter-spacing:.03em;color:var(--muted);white-space:nowrap}
        .table>tbody td{vertical-align:middle}
        .table-hover>tbody tr:hover{background:#f6f8fa}
        .num{text-align:right;font-variant-numeric:tabular-nums}
        .preview-box{background:#f8f7ff;border:1px solid #e4dfff;border-radius:8px;padding:16px}
        .preview-score{font-size:28px;font-weight:700;color:var(--accent)}
        .total-indicator{font-weight:700}
        .total-indicator.valid{color:var(--success)}
        .total-indicator.invalid{color:var(--danger)}
        .empty-state{text-align:center;padding:48px 16px;color:var(--muted)}
        .empty-state i{font-size:40px;color:#cfd6dd}
        .toast-container{position:fixed;top:20px;right:20px;z-index:1090}
        @media (max-width:991.98px){
            .sidebar{display:none}
            .app-main{margin-left:0;padding:16px}
            .app-header{padding:0 14px}
        }
        @media (max-width:599.98px){
            .app-main{padding:14px}
            .stat-card .stat-value{font-size:26px}
            .btn{height:44px}
            .form-control,.form-select{height:44px}
        }
    </style>
</head>
<body>
    <!-- Skip Link -->
    <a href="#mainContent" class="skip-link">Lewati ke konten</a>

    <!-- App Shell -->
    <div class="d-none" id="appView">
        <header class="app-header">
            <button class="btn btn-link d-lg-none p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu"><i class="bi bi-list fs-4"></i></button>
            <a href="#" class="brand" id="brandHome"><i class="bi bi-mortarboard-fill"></i> Sistem SNBP</a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="user d-none d-sm-inline"><i class="bi bi-person-circle me-1"></i><span id="headerUser">Admin</span></span>
                <button class="btn btn-sm btn-outline-light" id="logoutBtn" style="height:32px"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button>
            </div>
        </header>

        <nav class="sidebar d-none d-lg-block" aria-label="Navigasi utama">
            <div id="desktopNav"></div>
        </nav>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width:260px">
            <div class="offcanvas-header" style="background:var(--primary);color:#fff">
                <h5 class="offcanvas-title" id="mobileSidebarLabel"><i class="bi bi-mortarboard-fill me-2"></i>Sistem SNBP</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-0" style="background:var(--primary)"><div id="mobileNav"></div></div>
        </div>

        <main class="app-main" id="mainContent">
            <div class="content-wrap">
                <!-- Content will be injected here -->
                <?php echo $content; ?>
            </div>
        </main>
    </div>

    <!-- Login View (shown when not authenticated) -->
    <div id="loginView" style="display: block;">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="card">
                        <div class="login-logo"><i class="bi bi-mortarboard-fill"></i></div>
                        <div class="text-center mb-4">
                            <h2 style="font-size:20px;font-weight:700;margin-bottom:4px">Sistem SNBP</h2>
                            <div class="text-muted2" style="font-size:13px">Peneringkatan & Penetapan Siswa Eligible</div>
                        </div>
                        <form id="loginForm" method="POST">
                            <div class="mb-3">
                                <label for="loginUsername" class="form-label">Username</label>
                                <input type="text" class="form-control" id="loginUsername" placeholder="Masukkan username" autocomplete="username" required>
                            </div>
                            <div class="mb-4">
                                <label for="loginPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="loginPassword" placeholder="Masukkan password" autocomplete="current-password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</button>
                        </form>
                        <div class="text-center text-muted2 mt-3" style="font-size:12px">Demo: gunakan username <b>admin</b> atau <b>guru</b>, password bebas.</div>
                        <div class="text-center text-muted2 mt-3" style="font-size:12px">© 2026 Sistem Informasi SNBP</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Check authentication status
        fetch('/api/auth/status')
            .then(response => response.json())
            .then(data => {
                if (data.authenticated) {
                    document.getElementById('appView').classList.remove('d-none');
                    document.getElementById('loginView').classList.add('d-none');
                    document.getElementById('headerUser').textContent = data.username + ' · ' + data.role;
                } else {
                    document.getElementById('appView').classList.add('d-none');
                    document.getElementById('loginView').classList.remove('d-none');
                }
            })
            .catch(err => {
                document.getElementById('appView').classList.add('d-none');
                document.getElementById('loginView').classList.remove('d-none');
            });

        // Initialize navigation
        document.querySelectorAll('[data-page]').forEach(el => {
            el.addEventListener('click', e => {
                e.preventDefault();
                const page = el.dataset.page;
                loadPage(page);
            });
        });

        function loadPage(page) {
            // Hide all views first
            document.querySelectorAll('.view-container').forEach(el => el.classList.add('d-none'));
            
            // Show the selected view
            const view = document.getElementById('view-' + page);
            if (view) {
                view.classList.remove('d-none');
            }
            
            // Update active navigation
            document.querySelectorAll('[data-page]').forEach(a => {
                a.classList.toggle('active', a.dataset.page === page);
            });
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="FitDaily — Sistem Jadwal Workout & Pola Hidup Sehat">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#0a0a1a">

    <title>FitDaily — <?= $this->renderSection('title') ?? 'Fitness Tracker' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">

    <script>
        (function() {
            var t = localStorage.getItem('fitdaily-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
</head>

<body class="d-flex flex-column min-vh-100">

<div class="bg-animated"></div>

<!-- NAVBAR -->
<nav class="navbar-fitdaily">
    <div class="container d-flex align-items-center justify-content-between">

        <a href="/dashboard" class="navbar-brand-fitdaily text-decoration-none">
            <i class="bi bi-lightning-charge-fill"></i> FitDaily
        </a>

        <!-- Mobile toggle -->
        <button class="d-md-none border-0 bg-transparent" style="color:var(--text-primary);font-size:1.3rem;" onclick="document.getElementById('navLinks').classList.toggle('show')">
            <i class="bi bi-list"></i>
        </button>

        <div class="d-none d-md-flex align-items-center gap-1" id="navLinksDesktop">
            <a href="/dashboard" class="nav-link-fitdaily text-decoration-none">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="/workout" class="nav-link-fitdaily text-decoration-none">
                <i class="bi bi-trophy-fill"></i> Workout
            </a>
            <a href="/paket" class="nav-link-fitdaily text-decoration-none">
                <i class="bi bi-box-seam-fill"></i> Paket
            </a>
            <a href="/progress" class="nav-link-fitdaily text-decoration-none">
                <i class="bi bi-graph-up-arrow"></i> Progress
            </a>
            <a href="/leaderboard" class="nav-link-fitdaily text-decoration-none">
                <i class="bi bi-star-fill"></i> Rank
            </a>
            <a href="/contact" class="nav-link-fitdaily text-decoration-none">
                <i class="bi bi-envelope-fill"></i> Contact
            </a>

            <div class="theme-toggle ms-2" id="themeToggle" title="Toggle Dark/Light Mode">
                <div class="toggle-thumb"><i class="bi bi-moon-fill"></i></div>
            </div>

            <a href="/logout" class="btn-danger-glass ms-2 text-decoration-none" style="font-size:0.85rem;">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Mobile Nav -->
    <div class="mobile-nav d-md-none" id="navLinks">
        <div class="container py-2 d-flex flex-wrap gap-2">
            <a href="/dashboard" class="nav-link-fitdaily text-decoration-none"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="/workout" class="nav-link-fitdaily text-decoration-none"><i class="bi bi-trophy-fill"></i> Workout</a>
            <a href="/paket" class="nav-link-fitdaily text-decoration-none"><i class="bi bi-box-seam-fill"></i> Paket</a>
            <a href="/progress" class="nav-link-fitdaily text-decoration-none"><i class="bi bi-graph-up-arrow"></i> Progress</a>
            <a href="/leaderboard" class="nav-link-fitdaily text-decoration-none"><i class="bi bi-star-fill"></i> Rank</a>
            <a href="/contact" class="nav-link-fitdaily text-decoration-none"><i class="bi bi-envelope-fill"></i> Contact</a>
            <div class="theme-toggle" id="themeToggleMobile"><div class="toggle-thumb"><i class="bi bi-moon-fill"></i></div></div>
            <a href="/logout" class="btn-danger-glass text-decoration-none" style="font-size:0.8rem;"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="container py-4 flex-grow-1">
    <?= $this->renderSection('content') ?>
</main>

<!-- FOOTER — paling bawah halaman -->
<footer style="text-align:center;padding:0.6rem;color:var(--text-muted);font-size:0.7rem;border-top:1px solid var(--border-color);margin-top:auto;">
    &#x26A1; FitDaily &copy; <?= date('Y') ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>

</body>
</html>
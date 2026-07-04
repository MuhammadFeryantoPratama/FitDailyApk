<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — FitDaily</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <script>
        (function(){ var t=localStorage.getItem('fitdaily-theme')||'dark'; document.documentElement.setAttribute('data-theme',t); })();
    </script>
</head>
<body>

<div class="bg-animated"></div>

<div class="auth-wrapper">
    <div class="auth-card animate-fadeInUp">
        <div class="glass-card">

            <div class="text-end mb-3">
                <div class="theme-toggle d-inline-flex" id="themeToggle">
                    <div class="toggle-thumb"><i class="bi bi-moon-fill"></i></div>
                </div>
            </div>

            <div class="auth-logo">
                <img src="/images/logo.png" alt="FitDaily" width="36" height="36" style="vertical-align: bottom; margin-right: 5px; border-radius: 5px;"> FitDaily
            </div>
            <p class="auth-subtitle">Create a new account & start living healthy</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-glass alert-glass-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="/registerProcess" method="post">

                <div class="mb-3">
                    <label class="form-label-glass">
                        <i class="bi bi-person"></i> Full Name
                    </label>
                    <input type="text" name="nama" class="form-control form-control-glass" placeholder="Your name" required minlength="3">
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">
                        <i class="bi bi-envelope"></i> Email
                    </label>
                    <input type="email" name="email" class="form-control form-control-glass" placeholder="nama@email.com" required>
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">
                        <i class="bi bi-lock"></i> Password
                    </label>
                    <input type="password" name="password" class="form-control form-control-glass" placeholder="Min. 6 characters" required minlength="6">
                </div>

                <button type="submit" class="btn-gradient w-100 py-2" style="font-size:1rem;">
                    <i class="bi bi-person-plus-fill"></i> Register
                </button>

            </form>

            <div class="text-center mt-4">
                <span style="color:var(--text-muted);">Already have an account?</span>
                <a href="/login" style="font-weight:600;"> Login</a>
            </div>

        </div>
    </div>
</div>

<script src="/js/app.js"></script>
</body>
</html>
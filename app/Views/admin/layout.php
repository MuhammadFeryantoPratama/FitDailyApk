<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>FitDaily Admin — <?= $this->renderSection('title') ?? 'Admin Panel' ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="description" content="FitDaily — Admin Panel" />

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="/dist/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!--fitdaily custom styles-->
    <link rel="stylesheet" href="/css/style.css" />

    <script>
        (function(){ var t=localStorage.getItem('fitdaily-theme')||'dark'; document.documentElement.setAttribute('data-theme',t); document.documentElement.setAttribute('data-bs-theme',t); })();
    </script>

    <?= $this->renderSection('styles') ?>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="bg-animated"></div>
    <!--begin::App Wrapper-->
    <div class="app-wrapper">

      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="/admin" class="nav-link">
                <img src="/images/logo.png" alt="FitDaily" width="20" height="20" class="me-1" style="vertical-align: text-bottom; border-radius: 3px;">
                <strong>FitDaily Admin</strong>
              </a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::Color Mode Toggle-->
            <li class="nav-item dropdown">
              <a
                class="nav-link"
                href="#"
                id="bd-theme"
                aria-label="Toggle color scheme"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme" style="--bs-dropdown-min-width: 8rem">
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
                    <i class="bi bi-sun-fill me-2"></i> Light
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                    <i class="bi bi-moon-fill me-2"></i> Dark
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
                    <i class="bi bi-circle-half me-2"></i> Auto
                    <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
              </ul>
            </li>
            <!--end::Color Mode Toggle-->

            <!--begin::User Menu-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" style="display:flex; align-items:center; gap:0.5rem;">
                <?php if (session()->get('foto_profil')): ?>
                  <img src="/uploads/profiles/<?= esc(session()->get('foto_profil')) ?>" alt="User Image" class="rounded-circle shadow-sm" width="30" height="30" style="object-fit: cover;">
                <?php else: ?>
                  <i class="bi bi-person-circle fs-5"></i>
                <?php endif; ?>
                <span class="d-none d-md-inline"><?= esc(session()->get('nama') ?? 'Admin') ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <h6 class="dropdown-header">
                    <i class="bi bi-person-fill me-1"></i> <?= esc(session()->get('nama') ?? 'Admin') ?>
                  </h6>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <a href="/profile" class="dropdown-item">
                    <i class="bi bi-person-badge me-2"></i> Profile
                  </a>
                </li>
                <li>
                  <a href="#" class="dropdown-item text-danger" onclick="fitdailyConfirm({ title: 'Logout?', message: 'Are you sure you want to log out?', confirmUrl: '/logout', confirmText: 'Yes, Logout', type: 'danger' })">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                  </a>
                </li>
              </ul>
            </li>
            <!--end::User Menu-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
      </nav>
      <!--end::Header-->

      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <a href="/admin" class="brand-link">
            <img src="/images/logo.png" alt="FitDaily Logo" class="brand-image" style="opacity: .8; border-radius: 4px;">
            <span class="brand-text fw-light">Admin Panel</span>
          </a>
        </div>
        <!--end::Sidebar Brand-->

        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Admin navigation"
              data-accordion="false"
            >
              <li class="nav-header">ADMIN PANEL</li>


              <!-- Users Management -->
              <li class="nav-item">
                <a href="/admin/users" class="nav-link <?= (url_is('admin/users*') || url_is('/admin/users*')) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-people-fill"></i>
                  <p>Users Management</p>
                </a>
              </li>



              <!-- Logout -->
              <li class="nav-item">
                <a href="#" class="nav-link" onclick="fitdailyConfirm({ title: 'Logout?', message: 'Are you sure you want to log out?', confirmUrl: '/logout', confirmText: 'Yes, Logout', type: 'danger' })">
                  <i class="nav-icon bi bi-box-arrow-right text-danger"></i>
                  <p class="text-danger">Logout</p>
                </a>
              </li>
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <?php if (! url_is('admin')): ?>
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0"><?= $this->renderSection('page_title') ?? $this->renderSection('title') ?? 'Admin Panel' ?></h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="/admin">⬅ Back</a></li>
                  <li class="breadcrumb-item active" aria-current="page"><?= $this->renderSection('title') ?? 'Dashboard' ?></li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <?php endif; ?>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
          <div class="container-fluid">
            <?= $this->renderSection('content') ?>
          </div>
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->

      <!--begin::Custom Confirm Modal-->
      <div class="fitdaily-modal-overlay" id="fitdailyModal">
        <div class="fitdaily-modal">
          <div class="fitdaily-modal-icon" id="fitdailyModalIcon">
            <i class="bi bi-question-circle-fill"></i>
          </div>
          <h4 class="fitdaily-modal-title" id="fitdailyModalTitle">Confirmation</h4>
          <p class="fitdaily-modal-msg" id="fitdailyModalMsg">Are you sure?</p>
          <div class="fitdaily-modal-actions">
            <button class="fitdaily-modal-btn cancel" id="fitdailyModalCancel">
              <i class="bi bi-x-lg"></i> Cancel
            </button>
            <a class="fitdaily-modal-btn confirm" id="fitdailyModalConfirm" href="#">
              <i class="bi bi-check-lg"></i> Yes, Continue
            </a>
          </div>
        </div>
      </div>
      <!--end::Custom Confirm Modal-->

      <!--begin::Footer-->
      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Admin Panel 🛡️</div>
        <strong>
          &copy; 2026&nbsp;
          <a href="/admin" class="text-decoration-none">FitDaily Admin Panel</a>.
        </strong>
        All rights reserved.
      </footer>
      <!--end::Footer-->

    </div>
    <!--end::App Wrapper-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->

    <!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <script src="/dist/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->

    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;
        if (
          sidebarWrapper &&
          typeof OverlayScrollbarsGlobal !== 'undefined' &&
          OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <script>
      (() => {
        'use strict';
        const STORAGE_KEY = 'fitdaily-theme';
        const getStoredTheme = () => localStorage.getItem(STORAGE_KEY);
        const setStoredTheme = (theme) => localStorage.setItem(STORAGE_KEY, theme);
        const prefersDark = () => globalThis.matchMedia('(prefers-color-scheme: dark)').matches;
        const getPreferredTheme = () => {
          const stored = getStoredTheme();
          if (stored) return stored;
          return prefersDark() ? 'dark' : 'light';
        };
        const setTheme = (theme) => {
          const resolved = theme === 'auto' ? (prefersDark() ? 'dark' : 'light') : theme;
          document.documentElement.setAttribute('data-bs-theme', resolved);
          document.documentElement.setAttribute('data-theme', resolved);
        };
        setTheme(getPreferredTheme());
        const showActiveTheme = (theme) => {
          document.querySelectorAll('[data-bs-theme-value]').forEach((el) => {
            el.classList.remove('active');
            el.setAttribute('aria-pressed', 'false');
            const check = el.querySelector('.bi-check-lg');
            if (check) check.classList.add('d-none');
          });
          const active = document.querySelector(`[data-bs-theme-value="${theme}"]`);
          if (active) {
            active.classList.add('active');
            active.setAttribute('aria-pressed', 'true');
            const check = active.querySelector('.bi-check-lg');
            if (check) check.classList.remove('d-none');
          }
          document.querySelectorAll('[data-lte-theme-icon]').forEach((icon) => {
            icon.classList.toggle('d-none', icon.dataset.lteThemeIcon !== theme);
          });
        };
        globalThis.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
          const stored = getStoredTheme();
          if (!stored || stored === 'auto') setTheme(getPreferredTheme());
        });
        document.addEventListener('DOMContentLoaded', () => {
          showActiveTheme(getPreferredTheme());
          document.querySelectorAll('[data-bs-theme-value]').forEach((toggle) => {
            toggle.addEventListener('click', () => {
              const theme = toggle.getAttribute('data-bs-theme-value');
              setStoredTheme(theme);
              setTheme(theme);
              showActiveTheme(theme);
            });
          });
        });
      })();
    </script>
    <!--end::Color Mode Toggle-->

    <!--begin::Custom Confirm Modal JS-->
    <script>
      function fitdailyConfirm({ title, message, confirmUrl, confirmText, type }) {
        const overlay = document.getElementById('fitdailyModal');
        const iconEl  = document.getElementById('fitdailyModalIcon');
        const titleEl = document.getElementById('fitdailyModalTitle');
        const msgEl   = document.getElementById('fitdailyModalMsg');
        const confirmBtn = document.getElementById('fitdailyModalConfirm');
        const cancelBtn  = document.getElementById('fitdailyModalCancel');

        titleEl.textContent = title || 'Confirmation';
        msgEl.textContent   = message || 'Are you sure?';
        confirmBtn.href     = confirmUrl || '#';
        confirmBtn.innerHTML = '<i class="bi bi-check-lg"></i> ' + (confirmText || 'Yes, Continue');

        // Set icon & color based on type
        if (type === 'danger') {
          iconEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i>';
          iconEl.className = 'fitdaily-modal-icon danger';
          confirmBtn.className = 'fitdaily-modal-btn confirm danger';
        } else {
          iconEl.innerHTML = '<img src="/images/logo.png" alt="Logo" width="40" height="40" style="object-fit: contain; border-radius: 6px;">';
          iconEl.className = 'fitdaily-modal-icon';
          confirmBtn.className = 'fitdaily-modal-btn confirm';
        }

        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';

        // Close handlers
        cancelBtn.onclick = function() { closeModal(); };
        overlay.onclick = function(e) { if (e.target === overlay) closeModal(); };
        document.onkeydown = function(e) { if (e.key === 'Escape') closeModal(); };

        function closeModal() {
          overlay.classList.remove('active');
          document.body.style.overflow = '';
          document.onkeydown = null;
        }
      }
    </script>
    <!--end::Custom Confirm Modal JS-->

    <?= $this->renderSection('scripts') ?>
</body>
</html>

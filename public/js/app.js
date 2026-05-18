// ============================================
// FITDAILY — App JavaScript
// Dark/Light Mode Toggle + Animations
// ============================================

document.addEventListener('DOMContentLoaded', function() {

    // --- Dark/Light Mode ---
    const savedTheme = localStorage.getItem('fitdaily-theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);

    // Handle all theme toggles (desktop + mobile)
    document.querySelectorAll('#themeToggle, #themeToggleMobile').forEach(function(toggle) {
        if (toggle) {
            toggle.addEventListener('click', function() {
                const current = document.documentElement.getAttribute('data-theme');
                const next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', next);
                localStorage.setItem('fitdaily-theme', next);
                updateAllToggleIcons(next);
            });
        }
    });

    updateAllToggleIcons(savedTheme);

    function updateAllToggleIcons(theme) {
        document.querySelectorAll('.toggle-thumb i').forEach(function(icon) {
            icon.className = theme === 'dark' ? 'bi bi-moon-fill' : 'bi bi-sun-fill';
        });
    }

    // --- Scroll Reveal Animation ---
    var revealElements = document.querySelectorAll('.reveal');
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach(function(el) {
        observer.observe(el);
    });

    // --- Animated Counter ---
    var counters = document.querySelectorAll('.counter-animate');
    counters.forEach(function(counter) {
        var target = parseInt(counter.getAttribute('data-target'));
        if (isNaN(target) || target === 0) {
            counter.textContent = '0';
            return;
        }
        var duration = 1500;
        var step = target / (duration / 16);
        var current = 0;

        function updateCounter() {
            current += step;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        }

        var counterObserver = new IntersectionObserver(function(entries) {
            if (entries[0].isIntersecting) {
                updateCounter();
                counterObserver.unobserve(counter);
            }
        });
        counterObserver.observe(counter);
    });

    // --- Auto-dismiss alerts ---
    var alerts = document.querySelectorAll('.alert-glass');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function() { alert.remove(); }, 300);
        }, 5000);
    });

    // --- Active nav link ---
    var currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link-fitdaily').forEach(function(link) {
        var href = link.getAttribute('href');
        if (currentPath === href || (href !== '/dashboard' && currentPath.startsWith(href))) {
            link.classList.add('active');
        }
    });
});

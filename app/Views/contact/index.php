<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Contact<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <!-- Hero Header -->
        <div class="text-center mb-5 animate-fadeInUp">
            <div style="width:80px;height:80px;border-radius:50%;background:var(--gradient-1);display:inline-flex;align-items:center;justify-content:center;margin-bottom:1rem;box-shadow:0 10px 40px rgba(var(--accent-rgb),0.3);">
                <i class="bi bi-envelope-paper-heart-fill" style="font-size:2rem;color:white;"></i>
            </div>
            <h2 style="font-weight:800;color:var(--text-primary);font-size:2rem;">Contact Us</h2>
            <p style="color:var(--text-secondary);max-width:500px;margin:0.5rem auto 0;">
                Have questions, suggestions, or want to collaborate? Feel free to contact us!
            </p>
        </div>

        <!-- Contact Cards -->
        <div class="row g-4 mb-4">
            <!-- Email Card -->
            <div class="col-md-6 animate-fadeInUp animate-delay-1">
                <div class="glass-card h-100 text-center" style="position:relative;overflow:hidden;">
                    <div style="position:absolute;top:0;left:0;right:0;height:4px;background:var(--gradient-1);"></div>
                    <div style="width:60px;height:60px;border-radius:16px;background:rgba(var(--accent-rgb),0.12);display:inline-flex;align-items:center;justify-content:center;margin:0.5rem auto 1rem;">
                        <i class="bi bi-envelope-fill" style="font-size:1.5rem;color:var(--accent);"></i>
                    </div>
                    <h5 style="font-weight:700;color:var(--text-primary);margin-bottom:0.3rem;">Email</h5>
                    <p style="color:var(--text-muted);font-size:0.8rem;margin-bottom:1rem;">Send message directly to email</p>
                    <a href="mailto:muhammadferyantopratama@gmail.com" class="btn-gradient" style="font-size:0.85rem;display:inline-block;">
                        <i class="bi bi-send-fill"></i> Send Email
                    </a>
                    <p style="color:var(--text-secondary);font-size:0.8rem;margin-top:0.8rem;word-break:break-all;">
                        muhammadferyantopratama@gmail.com
                    </p>
                </div>
            </div>

            <!-- Social / Info Card -->
            <div class="col-md-6 animate-fadeInUp animate-delay-2">
                <div class="glass-card h-100 text-center" style="position:relative;overflow:hidden;">
                    <div style="position:absolute;top:0;left:0;right:0;height:4px;background:var(--gradient-4);"></div>
                    <div style="width:60px;height:60px;border-radius:16px;background:rgba(67,233,123,0.12);display:inline-flex;align-items:center;justify-content:center;margin:0.5rem auto 1rem;">
                        <i class="bi bi-clock-fill" style="font-size:1.5rem;color:var(--success);"></i>
                    </div>
                    <h5 style="font-weight:700;color:var(--text-primary);margin-bottom:0.3rem;">Operating Hours</h5>
                    <p style="color:var(--text-muted);font-size:0.8rem;margin-bottom:1rem;">Best time to reach out</p>
                    <div style="color:var(--text-secondary);font-size:0.85rem;line-height:1.8;">
                        <div><strong>Monday - Friday</strong></div>
                        <div>08:00 - 17:00 WIB</div>
                        <div style="margin-top:0.3rem;"><strong>Saturday - Sunday</strong></div>
                        <div>10:00 - 15:00 WIB</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Developer Info Card -->
        <div class="glass-card animate-fadeInUp animate-delay-3" style="position:relative;overflow:hidden;">
            <div style="position:absolute;top:0;left:0;right:0;height:4px;background:var(--gradient-hero);"></div>

            <div class="row align-items-center g-4">
                <div class="col-md-4 text-center">
                    <div style="width:110px;height:110px;border-radius:50%;background:var(--gradient-1);display:inline-flex;align-items:center;justify-content:center;box-shadow:0 10px 40px rgba(var(--accent-rgb),0.25);">
                        <i class="bi bi-person-fill" style="font-size:3rem;color:white;"></i>
                    </div>
                </div>
                <div class="col-md-8">
                    <h4 style="font-weight:800;color:var(--text-primary);margin-bottom:0.3rem;">Muhammad Feryanto Pratama</h4>
                    <p style="color:var(--accent);font-weight:600;font-size:0.9rem;margin-bottom:0.8rem;">
                        <i class="bi bi-code-slash"></i> Developer FitDaily
                    </p>
                    <p style="color:var(--text-secondary);font-size:0.85rem;line-height:1.6;margin-bottom:1rem;">
                        A student passionate about web development. FitDaily was created to help
                        people live a healthy lifestyle with structured workout schedules.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="mailto:muhammadferyantopratama@gmail.com" class="btn-gradient" style="font-size:0.8rem;">
                            <i class="bi bi-envelope-fill"></i> Email
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="mt-4 animate-fadeInUp animate-delay-4">
            <h5 style="font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
                <i class="bi bi-question-circle-fill" style="color:var(--accent);"></i> Frequently Asked Questions
            </h5>

            <div class="glass-card mb-2" style="padding:1rem 1.2rem;cursor:pointer;" onclick="this.querySelector('.faq-answer').classList.toggle('d-none')">
                <div class="d-flex justify-content-between align-items-center">
                    <strong style="color:var(--text-primary);font-size:0.9rem;">Is FitDaily free?</strong>
                    <i class="bi bi-chevron-down" style="color:var(--accent);"></i>
                </div>
                <div class="faq-answer d-none" style="margin-top:0.5rem;color:var(--text-secondary);font-size:0.85rem;">
                    Yes! FitDaily is completely free to use. All features including workout packages and progress tracking can be accessed without any cost.
                </div>
            </div>

            <div class="glass-card mb-2" style="padding:1rem 1.2rem;cursor:pointer;" onclick="this.querySelector('.faq-answer').classList.toggle('d-none')">
                <div class="d-flex justify-content-between align-items-center">
                    <strong style="color:var(--text-primary);font-size:0.9rem;">How do I start a workout package?</strong>
                    <i class="bi bi-chevron-down" style="color:var(--accent);"></i>
                </div>
                <div class="faq-answer d-none" style="margin-top:0.5rem;color:var(--text-secondary);font-size:0.85rem;">
                    Open the <strong>Packages</strong> menu, select a suitable difficulty level, then click <strong>Start!</strong> to commit for 30 days. Check-in every day to earn points.
                </div>
            </div>

            <div class="glass-card mb-2" style="padding:1rem 1.2rem;cursor:pointer;" onclick="this.querySelector('.faq-answer').classList.toggle('d-none')">
                <div class="d-flex justify-content-between align-items-center">
                    <strong style="color:var(--text-primary);font-size:0.9rem;">How does the points and leaderboard system work?</strong>
                    <i class="bi bi-chevron-down" style="color:var(--accent);"></i>
                </div>
                <div class="faq-answer d-none" style="margin-top:0.5rem;color:var(--text-secondary);font-size:0.85rem;">
                    Every daily check-in earns <strong>+10 points</strong>. Completing a full 30-day package earns <strong>+100 bonus points</strong>. Points are collected and displayed on the leaderboard.
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

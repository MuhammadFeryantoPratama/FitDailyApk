<?php
/** @var array $user */
/** @var int $currentStreak */

$milestones = [
    7 => '7 Days',
    30 => '1 Month',
    90 => '3 Months',
    180 => '6 Months',
    365 => '1 Year',
    730 => '2 Years'
];
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Profile<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-glass alert-glass-success mb-3 animate-slideDown">
        <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-glass alert-glass-danger mb-3 animate-slideDown">
        <i class="bi bi-exclamation-triangle-fill"></i> 
        <?php 
            $errors = session()->getFlashdata('error');
            if (is_array($errors)) {
                echo implode('<br>', $errors);
            } else {
                echo $errors;
            }
        ?>
    </div>
<?php endif; ?>

<div class="page-header animate-fadeInUp">
    <h2><i class="bi bi-person-badge"></i> User Profile</h2>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Info Profil -->
    <div class="col-lg-5 animate-fadeInUp animate-delay-1 d-flex flex-column justify-content-start">
        <div class="glass-card text-center w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="padding: 3rem 2rem;">
            <div class="profile-avatar-container mx-auto mb-4" style="cursor: default; width: 120px; height: 120px;">
                <?php if (!empty($user['foto_profil'])): ?>
                    <img src="/uploads/profiles/<?= esc($user['foto_profil']) ?>" alt="Avatar" class="profile-avatar-img">
                <?php else: ?>
                    <div class="profile-avatar-placeholder">
                        <i class="bi bi-person"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <h3 style="font-weight:800; color:var(--text-primary); margin-bottom:0.2rem;">
                <?= esc($user['nama']) ?>
            </h3>
            <div style="color:var(--accent); font-weight:600; margin-bottom:2rem; font-size: 1.1rem;">
                @<?= esc($user['username'] ?? 'username_belum_diatur') ?>
            </div>
            
            <?php if ($isOwnProfile): ?>
            <a href="/profile/edit" class="btn-gradient w-100 py-3 d-inline-block mt-0" style="border-radius: 15px; font-weight: 600; font-size: 1.05rem;">
                <i class="bi bi-pencil-square me-2"></i> Edit Profile
            </a>
            <?php else: ?>
            <a href="/leaderboard" class="btn-outline-glass w-100 py-3 d-inline-block mt-0" style="border-radius: 15px; font-weight: 600; font-size: 1.05rem;">
                <i class="bi bi-arrow-left me-2"></i> Back to Leaderboard
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kolom Kanan: Poin & Achievement -->
    <div class="col-lg-7 animate-fadeInUp animate-delay-2">
        
        <!-- Kartu Poin & Streak Info -->
        <div class="glass-card mb-4" style="background: var(--gradient-1); color: white; border: none; padding: 2rem;">
            <div class="row align-items-center">
                <div class="col-6 text-center" style="border-right: 1px solid rgba(255,255,255,0.2);">
                    <div style="font-size: 0.9rem; opacity: 0.9;">Total Points</div>
                    <div style="font-size: 2.5rem; font-weight: 800; font-family: 'Outfit';">
                        <?= number_format($user['poin'] ?? 0) ?>
                    </div>
                </div>
                <div class="col-6 text-center">
                    <div style="font-size: 0.9rem; opacity: 0.9;">Current Streak</div>
                    <div style="font-size: 2.5rem; font-weight: 800; font-family: 'Outfit'; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                        <?= $currentStreak ?> <i class="bi bi-fire" style="color: #FFD700; font-size: 2rem; animation: pulse 2s infinite;"></i>
                    </div>
                    <div style="font-size: 0.8rem; opacity: 0.9;">Consecutive Days</div>
                </div>
            </div>
        </div>

        <!-- Achievement Badges -->
        <div class="glass-card w-100">
            <h5 style="font-weight:700;margin-bottom:1.5rem;color:var(--text-primary);">
                <i class="bi bi-trophy-fill" style="color: #FFD700;"></i> Win Streak Achievements
            </h5>

            <div class="row g-3">
                <?php foreach ($milestones as $days => $label): ?>
                    <?php 
                        $isUnlocked = $currentStreak >= $days;
                        $progress = min(100, round(($currentStreak / $days) * 100));
                    ?>
                    <div class="col-6 col-md-4">
                        <div class="achievement-card <?= $isUnlocked ? 'unlocked' : 'locked' ?> h-100">
                            <div class="achievement-icon">
                                <?php if ($isUnlocked): ?>
                                    <i class="bi bi-fire fire-anim"></i>
                                <?php else: ?>
                                    <i class="bi bi-lock-fill"></i>
                                <?php endif; ?>
                            </div>
                            <div class="achievement-title">Win Streak</div>
                            <div class="achievement-label"><?= $label ?></div>
                            
                            <?php if (!$isUnlocked): ?>
                                <div class="achievement-progress mt-2">
                                    <div class="progress" style="height: 4px; background: rgba(255,255,255,0.1);">
                                        <div class="progress-bar" role="progressbar" style="width: <?= $progress ?>%; background: var(--accent);"></div>
                                    </div>
                                    <div style="font-size: 0.65rem; margin-top: 0.2rem; color: var(--text-muted);">
                                        <?= $currentStreak ?> / <?= $days ?> days
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
            // Check if img exists, if not replace placeholder
            let container = document.querySelector('.profile-avatar-container');
            let img = container.querySelector('.profile-avatar-img');
            
            if (img) {
                img.src = e.target.result;
            } else {
                let placeholder = container.querySelector('.profile-avatar-placeholder');
                if (placeholder) placeholder.remove();
                
                let newImg = document.createElement('img');
                newImg.src = e.target.result;
                newImg.className = 'profile-avatar-img';
                newImg.alt = 'Avatar';
                
                // insert before overlay
                container.insertBefore(newImg, container.querySelector('.profile-avatar-overlay'));
            }
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?= $this->endSection() ?>

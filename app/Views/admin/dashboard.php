<?php
/** @var int $totalUsers */
/** @var int $totalWorkouts */
/** @var int $totalPackages */
/** @var int $activeCommitments */
/** @var array $recentUsers */
/** @var array $recentWorkouts */
/** @var array $monthlyRegistrations */
/** @var array $topUsers */
?>

<?= $this->extend('admin/layout') ?>

<?= $this->section('title') ?>Admin Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Alerts -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-glass alert-glass-success mb-3">
        <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- Greeting -->
<div class="mb-4 animate-fadeInUp" style="padding-top: 1rem;">
    <h2 style="font-size:1.6rem;font-weight:800;color:var(--text-primary);-webkit-text-fill-color:unset;background:none;">
        Admin Panel 🛡️
    </h2>
    <p style="color:var(--text-muted);margin:0;">
        <?= date('l, d F Y') ?> — System Overview
    </p>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3 animate-fadeInUp animate-delay-1">
        <div class="stat-card stat-card-1">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-icon"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="stat-number counter-animate" data-target="<?= $totalUsers ?>"><?= $totalUsers ?></div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>
    <div class="col-6 col-lg-3 animate-fadeInUp animate-delay-2">
        <div class="stat-card stat-card-2">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-icon"><i class="bi bi-trophy-fill"></i></span>
            </div>
            <div class="stat-number counter-animate" data-target="<?= $totalWorkouts ?>"><?= $totalWorkouts ?></div>
            <div class="stat-label">Total Workouts</div>
        </div>
    </div>
    <div class="col-6 col-lg-3 animate-fadeInUp animate-delay-3">
        <div class="stat-card stat-card-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-icon"><i class="bi bi-box-seam-fill"></i></span>
            </div>
            <div class="stat-number counter-animate" data-target="<?= $totalPackages ?>"><?= $totalPackages ?></div>
            <div class="stat-label">Packages</div>
        </div>
    </div>
    <div class="col-6 col-lg-3 animate-fadeInUp animate-delay-4">
        <div class="stat-card stat-card-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-icon"><i class="bi bi-lightning-fill"></i></span>
            </div>
            <div class="stat-number counter-animate" data-target="<?= $activeCommitments ?>"><?= $activeCommitments ?></div>
            <div class="stat-label">Active Commitments</div>
        </div>
    </div>
</div>

<!-- Two-Column Layout -->
<div class="row g-4">
    <!-- Left Column: Recent Users -->
    <div class="col-lg-7 animate-fadeInUp animate-delay-3">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="font-weight:700;margin:0;color:var(--text-primary);">
                    <i class="bi bi-people"></i> Recent Users
                </h5>
                <a href="/admin/users" class="btn-outline-glass" style="font-size:0.8rem;">
                    See All <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <?php if (!empty($recentUsers)): ?>
                <?php foreach ($recentUsers as $i => $user): ?>
                    <div class="workout-card-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <span style="font-size:0.85rem;font-weight:700;color:var(--text-muted);min-width:20px;"><?= $i + 1 ?></span>
                                <div>
                                    <strong style="color:var(--text-primary);"><?= esc($user['nama']) ?></strong>
                                    <div style="font-size:0.8rem;color:var(--text-muted);">
                                        <i class="bi bi-envelope"></i> <?= esc($user['email']) ?>
                                    </div>
                                </div>
                            </div>
                            <span style="font-size:0.78rem;color:var(--text-muted);white-space:nowrap;">
                                <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($user['created_at'])) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-people d-block"></i>
                    <p>No users registered yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-5">
        <!-- Top Users by Points -->
        <div class="glass-card animate-fadeInUp animate-delay-4">
            <h5 style="font-weight:700;margin-bottom:1rem;color:var(--text-primary);">
                <i class="bi bi-star-fill"></i> Top Users by Points
            </h5>

            <?php if (!empty($topUsers)): ?>
                <?php
                $medals = ['🥇', '🥈', '🥉'];
                ?>
                <?php foreach (array_slice($topUsers, 0, 5) as $rank => $tu): ?>
                    <div class="workout-card-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <span style="font-size:1.1rem;min-width:28px;text-align:center;">
                                    <?= $rank < 3 ? $medals[$rank] : '<span style="font-weight:700;color:var(--text-muted);">' . ($rank + 1) . '</span>' ?>
                                </span>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($tu['foto_profil'])): ?>
                                        <img src="<?= esc($tu['foto_profil']) ?>" alt="<?= esc($tu['nama']) ?>"
                                             style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.15);">
                                    <?php else: ?>
                                        <div style="width:32px;height:32px;border-radius:50%;background:var(--bg-input);display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-person-fill" style="color:var(--text-muted);"></i>
                                        </div>
                                    <?php endif; ?>
                                    <strong style="color:var(--text-primary);"><?= esc($tu['nama']) ?></strong>
                                </div>
                            </div>
                            <span class="badge-success-glass">
                                <?= esc($tu['poin']) ?> pts
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state" style="padding:1rem;">
                    <p style="margin:0;">No user data available.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Stats / System Overview -->
        <div class="glass-card mt-4 animate-fadeInUp animate-delay-5">
            <h5 style="font-weight:700;margin-bottom:1rem;color:var(--text-primary);">
                <i class="bi bi-gear-fill"></i> System Overview
            </h5>

            <div class="workout-card-item">
                <div class="d-flex justify-content-between align-items-center">
                    <span style="color:var(--text-muted);font-size:0.85rem;">
                        <i class="bi bi-database"></i> Database Tables
                    </span>
                    <strong style="color:var(--text-primary);font-size:0.85rem;">
                        <?= isset($dbTableCount) ? $dbTableCount : '—' ?>
                    </strong>
                </div>
            </div>
            <div class="workout-card-item">
                <div class="d-flex justify-content-between align-items-center">
                    <span style="color:var(--text-muted);font-size:0.85rem;">
                        <i class="bi bi-clock-history"></i> Last Activity
                    </span>
                    <strong style="color:var(--text-primary);font-size:0.85rem;">
                        <?= isset($lastActivity) ? esc($lastActivity) : '—' ?>
                    </strong>
                </div>
            </div>
            <div class="workout-card-item">
                <div class="d-flex justify-content-between align-items-center">
                    <span style="color:var(--text-muted);font-size:0.85rem;">
                        <i class="bi bi-hdd-rack"></i> Server Time
                    </span>
                    <strong style="color:var(--text-primary);font-size:0.85rem;">
                        <?= date('H:i:s — d M Y') ?>
                    </strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Workouts (All Users) -->
<div class="row g-4 mt-1">
    <div class="col-12 animate-fadeInUp animate-delay-5">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="font-weight:700;margin:0;color:var(--text-primary);">
                    <i class="bi bi-activity"></i> Recent Workouts (All Users)
                </h5>
                <a href="/admin/workouts" class="btn-outline-glass" style="font-size:0.8rem;">
                    See All <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <?php if (!empty($recentWorkouts)): ?>
                <?php foreach ($recentWorkouts as $w): ?>
                    <div class="workout-card-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong style="color:var(--text-primary);"><?= esc($w['nama_latihan']) ?></strong>
                                <div style="font-size:0.8rem;color:var(--text-muted);">
                                    <i class="bi bi-tag"></i> <?= esc($w['kategori']) ?>
                                    &nbsp;·&nbsp;
                                    <i class="bi bi-clock"></i> <?= esc($w['durasi']) ?> menit
                                    &nbsp;·&nbsp;
                                    <i class="bi bi-calendar3"></i> <?= esc($w['tanggal']) ?>
                                    &nbsp;·&nbsp;
                                    <i class="bi bi-person"></i> <?= esc($w['user_nama']) ?>
                                </div>
                            </div>
                            <span class="<?= $w['status'] === 'Selesai' ? 'badge-success-glass' : 'badge-warning-glass' ?>">
                                <?= $w['status'] === 'Selesai' ? 'Completed' : 'Pending' ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-journal-x d-block"></i>
                    <p>No workouts recorded yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

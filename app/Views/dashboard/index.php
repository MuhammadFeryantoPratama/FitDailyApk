<?php
/** @var int $totalWorkout */
/** @var int $completedWorkout */
/** @var int $pendingWorkout */
/** @var int $totalDurasi */
/** @var array $recentWorkouts */
/** @var array $progress */
/** @var array|null $latestProgress */

$quotes = [
    "The only bad workout is the one that didn't happen.",
    "Push yourself, because no one else is going to do it for you.",
    "Success starts with self-discipline.",
    "Your body can stand almost anything. It's your mind you have to convince.",
    "Fitness is not about being better than someone else. It's about being better than you used to be.",
    "Don't stop when you're tired. Stop when you're done.",
    "The pain you feel today will be the strength you feel tomorrow.",
    "Take care of your body. It's the only place you have to live.",
];
$quote = $quotes[array_rand($quotes)];
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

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
        Hello, <?= esc(session()->get('nama')) ?>! 👋
    </h2>
    <p style="color:var(--text-muted);margin:0;">
        <?= date('l, d F Y') ?> — Keep up the great work!
    </p>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3 animate-fadeInUp animate-delay-1">
        <div class="stat-card stat-card-1">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-icon"><i class="bi bi-trophy-fill"></i></span>
            </div>
            <div class="stat-number counter-animate" data-target="<?= $totalWorkout ?>"><?= $totalWorkout ?></div>
            <div class="stat-label">Total Workout</div>
        </div>
    </div>
    <div class="col-6 col-lg-3 animate-fadeInUp animate-delay-2">
        <div class="stat-card stat-card-2">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-icon"><i class="bi bi-check-circle-fill"></i></span>
            </div>
            <div class="stat-number counter-animate" data-target="<?= $completedWorkout ?>"><?= $completedWorkout ?></div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
    <div class="col-6 col-lg-3 animate-fadeInUp animate-delay-3">
        <div class="stat-card stat-card-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-icon"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <div class="stat-number counter-animate" data-target="<?= $pendingWorkout ?>"><?= $pendingWorkout ?></div>
            <div class="stat-label">Pending</div>
        </div>
    </div>
    <div class="col-6 col-lg-3 animate-fadeInUp animate-delay-4">
        <div class="stat-card stat-card-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-icon"><i class="bi bi-stopwatch-fill"></i></span>
            </div>
            <div class="stat-number counter-animate" data-target="<?= $totalDurasi ?>"><?= $totalDurasi ?></div>
            <div class="stat-label">Total Minutes</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Workouts -->
    <div class="col-lg-7 animate-fadeInUp animate-delay-3">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="font-weight:700;margin:0;color:var(--text-primary);">
                    <i class="bi bi-activity"></i> Recent Workouts
                </h5>
                <a href="/workout" class="btn-outline-glass" style="font-size:0.8rem;">
                    See All <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <?php if (!empty($recentWorkouts)): ?>
                <?php foreach ($recentWorkouts as $i => $w): ?>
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
                    <p>No workouts yet. <a href="/workout/create">Add now!</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-5">
        <!-- Quote -->
        <div class="quote-card mb-4 animate-fadeInUp animate-delay-4">
            <div class="quote-text">
                <i class="bi bi-quote"></i> <?= $quote ?>
            </div>
        </div>

        <!-- Nutrisi Hari Ini -->
        <div class="glass-card mb-4 animate-fadeInUp animate-delay-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="font-weight:700;margin:0;color:var(--text-primary);">
                    <i class="bi bi-egg-fried"></i> Today's Nutrition
                </h5>
                <a href="/diet" class="btn-outline-glass" style="font-size:0.8rem;">
                    Details <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem; color:var(--text-muted);">
                    <span>Protein Consumed</span>
                    <strong style="color:var(--text-primary);"><?= $todayProtein ?>g / 120g</strong>
                </div>
                <div style="height:6px; border-radius:10px; background:var(--bg-input); overflow:hidden;">
                    <div style="height:100%; width:<?= min(100, round(($todayProtein / 120) * 100)) ?>%; background:var(--gradient-1); border-radius:10px;"></div>
                </div>
            </div>
            
            <div>
                <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem; color:var(--text-muted);">
                    <span>Calories Consumed</span>
                    <strong style="color:var(--text-primary);"><?= $todayKalori ?> kcal / 2000 kcal</strong>
                </div>
                <div style="height:6px; border-radius:10px; background:var(--bg-input); overflow:hidden;">
                    <div style="height:100%; width:<?= min(100, round(($todayKalori / 2000) * 100)) ?>%; background:var(--gradient-4); border-radius:10px;"></div>
                </div>
            </div>
        </div>

        <!-- Latest Progress -->
        <div class="glass-card animate-fadeInUp animate-delay-5">
            <h5 style="font-weight:700;margin-bottom:1rem;color:var(--text-primary);">
                <i class="bi bi-graph-up-arrow"></i> Latest Progress
            </h5>
            <?php if ($latestProgress): ?>
                <div class="d-flex justify-content-between mb-2">
                    <span style="color:var(--text-muted);font-size:0.85rem;">Weight</span>
                    <strong><?= esc($latestProgress['berat_badan']) ?> kg</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span style="color:var(--text-muted);font-size:0.85rem;">Target</span>
                    <strong><?= esc($latestProgress['target']) ?> kg</strong>
                </div>
                <?php if ($latestProgress['catatan']): ?>
                    <div style="font-size:0.85rem;color:var(--text-secondary);margin-top:0.5rem;padding:0.5rem;background:var(--bg-input);border-radius:10px;">
                        <i class="bi bi-chat-text"></i> <?= esc($latestProgress['catatan']) ?>
                    </div>
                <?php endif; ?>
                <div class="text-end mt-3">
                    <a href="/progress" class="btn-outline-glass" style="font-size:0.8rem;">
                        Details <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            <?php else: ?>
                <div class="empty-state" style="padding:1rem;">
                    <p style="margin:0;">No data yet. <a href="/progress">Log now!</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
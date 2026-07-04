<?php
/** @var array $commitment */
/** @var array $package */
/** @var int $hariKe */
/** @var array|null $todayCheckedIn */
/** @var int $totalCheckIns */
/** @var string $todayName */
/** @var array|null $todayDay */
/** @var array $todayExercises */
/** @var array $logs */
$progress = min(100, round(($totalCheckIns / $package['durasi_hari']) * 100));
$emojiMap = ['Mudah' => '&#x1F331;', 'Sedang' => '&#x26A1;', 'Berat' => '&#x1F525;', 'Rekomendasi' => '&#x1F3E0;'];
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Commitment<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-glass alert-glass-success mb-3"><i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-glass alert-glass-danger mb-3"><i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- Header Card -->
<div class="glass-card mb-4 animate-fadeInUp">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <span style="font-size:2rem;"><?= $emojiMap[$package['tingkat']] ?? '&#x1F4AA;' ?></span>
            <h3 style="font-weight:800;color:var(--text-primary);margin:0;"><?= esc($package['nama_paket']) ?></h3>
            <p style="color:var(--text-muted);font-size:0.85rem;margin:0;">
                Day <?= $hariKe ?> of <?= $package['durasi_hari'] ?> days
            </p>
        </div>
        <a href="/paket/cancel" class="btn-danger-glass" style="font-size:0.8rem;" onclick="event.preventDefault(); fitdailyConfirm({ title: 'Cancel Package?', message: 'Are you sure? Your progress will be lost!', confirmUrl: '/paket/cancel', confirmText: 'Yes, Cancel', type: 'danger' })">
            <i class="bi bi-x-lg"></i> Cancel
        </a>
    </div>

    <!-- Progress Bar -->
    <div style="margin-top:1rem;">
        <div class="d-flex justify-content-between" style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.3rem;">
            <span><?= $totalCheckIns ?>/<?= $package['durasi_hari'] ?> days completed</span>
            <span><?= $progress ?>%</span>
        </div>
        <div style="height:8px;border-radius:10px;background:var(--bg-input);overflow:hidden;">
            <div style="height:100%;width:<?= $progress ?>%;background:var(--gradient-4);border-radius:10px;transition:width 1s ease;"></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Today's Workout -->
    <div class="col-lg-7 animate-fadeInUp animate-delay-1">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="font-weight:700;color:var(--text-primary);margin:0;">
                    <?php 
                    $engDays = ['Senin'=>'Monday', 'Selasa'=>'Tuesday', 'Rabu'=>'Wednesday', 'Kamis'=>'Thursday', 'Jumat'=>'Friday', 'Sabtu'=>'Saturday', 'Minggu'=>'Sunday'];
                    $displayTodayName = $engDays[$todayName] ?? $todayName;
                    ?>
                    <i class="bi bi-calendar-check"></i> Today's Workout — <?= $displayTodayName ?>
                </h5>
                <?php if ($todayDay && !$todayDay['is_rest']): ?>
                    <span style="font-size:0.8rem;color:var(--text-muted);"><i class="bi bi-clock"></i> <?= $todayDay['durasi_menit'] ?> mins</span>
                <?php endif; ?>
            </div>

            <?php if ($todayDay && $todayDay['is_rest']): ?>
                <div class="text-center" style="padding:2rem;">
                    <div style="font-size:3rem;">😴</div>
                    <h5 style="color:var(--text-primary);margin-top:0.5rem;">REST DAY</h5>
                    <p style="color:var(--text-muted);font-size:0.85rem;"><?= esc($todayDay['deskripsi']) ?></p>
                </div>
            <?php elseif (!empty($todayExercises)): ?>
                <h6 style="font-weight:700;color:var(--accent);margin-bottom:0.8rem;"><?= esc($todayDay['judul']) ?></h6>
                <?php foreach ($todayExercises as $ex): ?>
                    <div class="workout-card-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="color:var(--text-primary);font-weight:500;">
                                <?php if ($ex['kategori'] === 'Abs'): ?>&#x1F525;
                                <?php elseif ($ex['kategori'] === 'Cardio'): ?>&#x1F3C3;
                                <?php elseif ($ex['kategori'] === 'Recovery'): ?>&#x1F9D8;
                                <?php else: ?>&#x1F4AA;
                                <?php endif; ?>
                                <?= esc($ex['nama_latihan']) ?>
                            </span>
                            <span class="badge-success-glass" style="font-size:0.8rem;"><?= esc($ex['sets_reps']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state" style="padding:1.5rem;"><p>No workouts today.</p></div>
            <?php endif; ?>

            <!-- Check-in Button -->
            <div class="mt-3">
                <?php if ($todayCheckedIn): ?>
                    <button class="btn-success-glass w-100 py-2" disabled style="font-size:1rem;opacity:0.7;">
                        <i class="bi bi-check-circle-fill"></i> Already Checked-in Today ✅
                    </button>
                <?php else: ?>
                    <form action="/paket/checkin" method="post">
                        <button type="submit" class="btn-gradient w-100 py-2" style="font-size:1rem;">
                            <i class="bi bi-check2-circle"></i> Check-in Completed (+10 points)
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Side Panel -->
    <div class="col-lg-5">
        <!-- Stats -->
        <div class="row g-3 mb-3">
            <div class="col-6 animate-fadeInUp animate-delay-2">
                <div class="stat-card stat-card-1" style="padding:1rem;">
                    <div class="stat-number" style="font-size:1.5rem;"><?= $totalCheckIns ?></div>
                    <div class="stat-label">Check-in</div>
                </div>
            </div>
            <div class="col-6 animate-fadeInUp animate-delay-3">
                <div class="stat-card stat-card-4" style="padding:1rem;">
                    <div class="stat-number" style="font-size:1.5rem;"><?= $totalCheckIns * 10 ?></div>
                    <div class="stat-label">Points</div>
                </div>
            </div>
        </div>

        <!-- Recent Logs -->
        <div class="glass-card animate-fadeInUp animate-delay-4">
            <h6 style="font-weight:700;color:var(--text-primary);margin-bottom:0.8rem;">
                <i class="bi bi-clock-history"></i> Check-in History
            </h6>
            <?php if (!empty($logs)): ?>
                <?php foreach ($logs as $log): ?>
                    <div style="display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--border-color);font-size:0.85rem;">
                        <span style="color:var(--text-primary);"><i class="bi bi-calendar3"></i> <?= esc($log['tanggal']) ?></span>
                        <span class="badge-success-glass" style="font-size:0.75rem;">✅ <?= esc($log['status']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:var(--text-muted);font-size:0.85rem;margin:0;">No check-ins yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

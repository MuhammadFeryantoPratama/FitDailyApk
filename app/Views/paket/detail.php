<?php /** @var array $package */ /** @var array $days */ /** @var array|null $activeCommitment */ 
$emojiMap = ['Mudah' => '&#x1F331;', 'Sedang' => '&#x26A1;', 'Berat' => '&#x1F525;', 'Rekomendasi' => '&#x1F3E0;'];
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= esc($package['nama_paket']) ?><?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="mb-3 animate-fadeInUp">
    <a href="/paket" style="color:var(--text-muted);font-size:0.85rem;"><i class="bi bi-arrow-left"></i> Back to Packages</a>
</div>

<!-- Header -->
<div class="glass-card mb-4 animate-fadeInUp animate-delay-1">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <span style="font-size:2.5rem;"><?= $emojiMap[$package['tingkat']] ?? '&#x1F4AA;' ?></span>
            <h2 style="font-weight:800;color:var(--text-primary);margin:0.3rem 0 0;"><?= esc($package['nama_paket']) ?></h2>
            <p style="color:var(--text-secondary);margin:0.3rem 0 0;"><?= esc($package['deskripsi']) ?></p>
            <div class="d-flex gap-3 mt-2" style="font-size:0.85rem;color:var(--text-muted);">
                <span><i class="bi bi-bar-chart"></i> <?= $package['tingkat'] === 'Rekomendasi' ? 'Featured' : ($package['tingkat'] === 'Mudah' ? 'Easy' : ($package['tingkat'] === 'Sedang' ? 'Medium' : ($package['tingkat'] === 'Berat' ? 'Hard' : esc($package['tingkat'])))) ?></span>
                <span><i class="bi bi-calendar3"></i> <?= $package['durasi_hari'] ?> days</span>
                <span><i class="bi bi-trophy"></i> +<?= $package['durasi_hari'] * 10 + 100 ?> max points</span>
            </div>
        </div>
        <?php if (!$activeCommitment): ?>
            <a href="#" class="btn-gradient"
               onclick="event.preventDefault(); fitdailyConfirm({ title: 'Start Package?', message: 'Are you sure you want to commit to <?= esc($package['nama_paket']) ?>? Collect points and reach your goals! 🔥', confirmUrl: '/paket/commit/<?= $package['id'] ?>', confirmText: 'Yes, Start!' })">
                <i class="bi bi-lightning-charge"></i> Start 30 Days!
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Daily Schedule -->
<?php
$dayColors = [
    'Senin'=>'var(--gradient-1)', 'Selasa'=>'var(--gradient-3)', 'Rabu'=>'var(--gradient-2)',
    'Kamis'=>'var(--gradient-4)', 'Jumat'=>'var(--gradient-1)', 'Sabtu'=>'var(--gradient-3)', 'Minggu'=>'var(--gradient-2)'
];
?>

<div class="row g-3">
<?php foreach ($days as $i => $day): ?>
    <div class="col-md-6 col-lg-4 animate-fadeInUp" style="animation-delay:<?= ($i+2)*0.1 ?>s">
        <div class="glass-card h-100" style="position:relative;overflow:hidden;<?= $day['is_rest'] ? 'opacity:0.7;' : '' ?>">
            <div style="position:absolute;top:0;left:0;right:0;height:3px;background:<?= $dayColors[$day['hari']] ?? 'var(--gradient-1)' ?>;"></div>

            <div class="d-flex justify-content-between align-items-center mb-2 mt-1">
                <span style="font-weight:700;font-size:0.8rem;text-transform:uppercase;letter-spacing:1px;color:var(--accent);">
                    <?php 
                    $engDays = ['Senin'=>'Monday', 'Selasa'=>'Tuesday', 'Rabu'=>'Wednesday', 'Kamis'=>'Thursday', 'Jumat'=>'Friday', 'Sabtu'=>'Saturday', 'Minggu'=>'Sunday'];
                    echo esc($engDays[$day['hari']] ?? $day['hari']);
                    ?>
                </span>
                <?php if ($day['is_rest']): ?>
                    <span class="badge-success-glass" style="font-size:0.7rem;">REST</span>
                <?php else: ?>
                    <span style="font-size:0.75rem;color:var(--text-muted);"><i class="bi bi-clock"></i> <?= $day['durasi_menit'] ?>m</span>
                <?php endif; ?>
            </div>

            <h6 style="font-weight:700;color:var(--text-primary);margin-bottom:0.5rem;"><?= esc($day['judul']) ?></h6>

            <?php if (!empty($day['deskripsi'])): ?>
                <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.8rem;"><?= esc($day['deskripsi']) ?></p>
            <?php endif; ?>

            <?php if (!empty($day['exercises'])): ?>
                <?php foreach ($day['exercises'] as $ex): ?>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:0.4rem 0;border-bottom:1px solid var(--border-color);font-size:0.85rem;">
                        <span style="color:var(--text-primary);">
                            <?php if ($ex['kategori'] === 'Abs'): ?><span style="color:var(--warning);">&#x1F525;</span>
                            <?php elseif ($ex['kategori'] === 'Cardio'): ?><span>&#x1F3C3;</span>
                            <?php elseif ($ex['kategori'] === 'Recovery'): ?><span>&#x1F9D8;</span>
                            <?php elseif ($ex['kategori'] === 'HIIT'): ?><span>&#x26A1;</span>
                            <?php else: ?><span>&#x1F4AA;</span>
                            <?php endif; ?>
                            <?= esc($ex['nama_latihan']) ?>
                        </span>
                        <span style="color:var(--accent);font-weight:600;font-size:0.8rem;"><?= esc($ex['sets_reps']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?= $this->endSection() ?>

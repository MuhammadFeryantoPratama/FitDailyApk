<?php /** @var array $packages */ /** @var array|null $activeCommitment */ ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Workout Packages<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-glass alert-glass-success mb-3"><i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-glass alert-glass-danger mb-3"><i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="page-header animate-fadeInUp">
    <h2><i class="bi bi-box-seam-fill"></i> Daily Workout Packages</h2>
    <p style="color:var(--text-muted);margin:0;">Choose a package, commit for 30 days, collect points! 🏆</p>
</div>

<?php if ($activeCommitment): ?>
    <div class="glass-card mb-4 animate-fadeInUp animate-delay-1" style="border-left:4px solid var(--success);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <strong style="color:var(--success);"><i class="bi bi-lightning-charge-fill"></i> Active Package!</strong>
                <span style="color:var(--text-muted);font-size:0.85rem;"> — You are currently in a program</span>
            </div>
            <a href="/paket/commitment" class="btn-gradient" style="font-size:0.85rem;">
                <i class="bi bi-arrow-right"></i> View Progress
            </a>
        </div>
    </div>
<?php endif; ?>

<!-- Filter Tabs -->
<div class="d-flex flex-wrap gap-2 mb-4 animate-fadeInUp animate-delay-1">
    <button class="btn-outline-glass filter-btn active" onclick="filterPackages('all')" style="font-size:0.8rem;">All</button>
    <button class="btn-outline-glass filter-btn" onclick="filterPackages('Rekomendasi')" style="font-size:0.8rem;">👑 Featured</button>
    <button class="btn-outline-glass filter-btn" onclick="filterPackages('Mudah')" style="font-size:0.8rem;">🌱 Easy</button>
    <button class="btn-outline-glass filter-btn" onclick="filterPackages('Sedang')" style="font-size:0.8rem;">⚡ Medium</button>
    <button class="btn-outline-glass filter-btn" onclick="filterPackages('Berat')" style="font-size:0.8rem;">🔥 Hard</button>
</div>

<div class="row g-3" id="packageGrid">
<?php
$gradients = ['Mudah' => 'var(--gradient-4)', 'Sedang' => 'var(--gradient-3)', 'Berat' => 'var(--gradient-2)', 'Rekomendasi' => 'var(--gradient-1)'];
$badgeColors = ['Mudah' => 'badge-success-glass', 'Sedang' => 'badge-warning-glass', 'Berat' => 'badge-danger-glass', 'Rekomendasi' => 'badge-purple-glass'];
$emojiMap = ['Mudah' => '&#x1F331;', 'Sedang' => '&#x26A1;', 'Berat' => '&#x1F525;', 'Rekomendasi' => '&#x1F3E0;'];
?>
<?php foreach ($packages as $i => $pkg): ?>
    <div class="col-md-6 col-lg-4 animate-fadeInUp package-item" data-tingkat="<?= $pkg['tingkat'] ?>" style="animation-delay:<?= ($i+2)*0.1 ?>s">
        <div class="glass-card h-100" style="position:relative;overflow:hidden;">
            <!-- Top gradient bar -->
            <div style="position:absolute;top:0;left:0;right:0;height:4px;background:<?= $gradients[$pkg['tingkat']] ?? 'var(--gradient-1)' ?>;"></div>

            <div class="d-flex justify-content-between align-items-start mb-3 mt-1">
                <div>
                    <span style="font-size:2rem;"><?= $emojiMap[$pkg['tingkat']] ?? '&#x1F4AA;' ?></span>
                    <h5 style="font-weight:700;color:var(--text-primary);margin:0.3rem 0 0;"><?= esc($pkg['nama_paket']) ?></h5>
                </div>
                <span class="<?= $badgeColors[$pkg['tingkat']] ?? 'badge-success-glass' ?>"><?= $pkg['tingkat'] === 'Rekomendasi' ? 'Featured' : ($pkg['tingkat'] === 'Mudah' ? 'Easy' : ($pkg['tingkat'] === 'Sedang' ? 'Medium' : ($pkg['tingkat'] === 'Berat' ? 'Hard' : esc($pkg['tingkat'])))) ?></span>
            </div>

            <p style="color:var(--text-secondary);font-size:0.85rem;line-height:1.5;margin-bottom:1rem;"><?= esc($pkg['deskripsi']) ?></p>

            <div class="d-flex gap-3 mb-3" style="font-size:0.8rem;color:var(--text-muted);">
                <span><i class="bi bi-calendar3"></i> <?= $pkg['durasi_hari'] ?> days</span>
                <span><i class="bi bi-trophy"></i> +<?= $pkg['durasi_hari'] * 10 + 100 ?> max points</span>
            </div>

            <div class="d-flex gap-2">
                <a href="/paket/detail/<?= $pkg['id'] ?>" class="btn-outline-glass flex-grow-1 text-center" style="font-size:0.85rem;">
                    <i class="bi bi-eye"></i> View Details
                </a>
                <?php if (!$activeCommitment): ?>
                    <a href="#" class="btn-gradient flex-grow-1 text-center" style="font-size:0.85rem;"
                       onclick="event.preventDefault(); fitdailyConfirm({ title: 'Start Package?', message: 'Are you sure you want to commit to <?= esc($pkg['nama_paket']) ?> for <?= $pkg['durasi_hari'] ?> days? Collect points and reach your goals! 🔥', confirmUrl: '/paket/commit/<?= $pkg['id'] ?>', confirmText: 'Yes, Start!' })">
                        <i class="bi bi-lightning-charge"></i> Start!
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<script>
function filterPackages(tingkat) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    event.target.classList.add('active');
    document.querySelectorAll('.package-item').forEach(item => {
        if (tingkat === 'all' || item.dataset.tingkat === tingkat) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>

<?= $this->endSection() ?>

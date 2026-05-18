<?php /** @var array $packages */ /** @var array|null $activeCommitment */ ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Paket Workout<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-glass alert-glass-success mb-3"><i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-glass alert-glass-danger mb-3"><i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="page-header animate-fadeInUp">
    <h2><i class="bi bi-box-seam-fill"></i> Paket Workout Harian</h2>
    <p style="color:var(--text-muted);margin:0;">Pilih paket, komit 30 hari, kumpulkan poin! 🏆</p>
</div>

<?php if ($activeCommitment): ?>
    <div class="glass-card mb-4 animate-fadeInUp animate-delay-1" style="border-left:4px solid var(--success);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <strong style="color:var(--success);"><i class="bi bi-lightning-charge-fill"></i> Paket Aktif!</strong>
                <span style="color:var(--text-muted);font-size:0.85rem;"> — Kamu sedang menjalankan program</span>
            </div>
            <a href="/paket/commitment" class="btn-gradient" style="font-size:0.85rem;">
                <i class="bi bi-arrow-right"></i> Lihat Progress
            </a>
        </div>
    </div>
<?php endif; ?>

<!-- Filter Tabs -->
<div class="d-flex flex-wrap gap-2 mb-4 animate-fadeInUp animate-delay-1">
    <button class="btn-outline-glass filter-btn active" onclick="filterPackages('all')" style="font-size:0.8rem;">Semua</button>
    <button class="btn-outline-glass filter-btn" onclick="filterPackages('Rekomendasi')" style="font-size:0.8rem;">⭐ Rekomendasi</button>
    <button class="btn-outline-glass filter-btn" onclick="filterPackages('Mudah')" style="font-size:0.8rem;">🌱 Mudah</button>
    <button class="btn-outline-glass filter-btn" onclick="filterPackages('Sedang')" style="font-size:0.8rem;">⚡ Sedang</button>
    <button class="btn-outline-glass filter-btn" onclick="filterPackages('Berat')" style="font-size:0.8rem;">🔥 Berat</button>
</div>

<div class="row g-3" id="packageGrid">
<?php
$gradients = ['Mudah' => 'var(--gradient-4)', 'Sedang' => 'var(--gradient-3)', 'Berat' => 'var(--gradient-2)', 'Rekomendasi' => 'var(--gradient-1)'];
$badgeColors = ['Mudah' => 'badge-success-glass', 'Sedang' => 'badge-warning-glass', 'Berat' => 'badge-warning-glass', 'Rekomendasi' => 'badge-success-glass'];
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
                <span class="<?= $badgeColors[$pkg['tingkat']] ?? 'badge-success-glass' ?>"><?= esc($pkg['tingkat']) ?></span>
            </div>

            <p style="color:var(--text-secondary);font-size:0.85rem;line-height:1.5;margin-bottom:1rem;"><?= esc($pkg['deskripsi']) ?></p>

            <div class="d-flex gap-3 mb-3" style="font-size:0.8rem;color:var(--text-muted);">
                <span><i class="bi bi-calendar3"></i> <?= $pkg['durasi_hari'] ?> hari</span>
                <span><i class="bi bi-trophy"></i> +<?= $pkg['durasi_hari'] * 10 + 100 ?> poin max</span>
            </div>

            <div class="d-flex gap-2">
                <a href="/paket/detail/<?= $pkg['id'] ?>" class="btn-outline-glass flex-grow-1 text-center" style="font-size:0.85rem;">
                    <i class="bi bi-eye"></i> Lihat Detail
                </a>
                <?php if (!$activeCommitment): ?>
                    <a href="/paket/commit/<?= $pkg['id'] ?>" class="btn-gradient flex-grow-1 text-center" style="font-size:0.85rem;"
                       onclick="return confirm('Yakin komit paket ini selama <?= $pkg['durasi_hari'] ?> hari?')">
                        <i class="bi bi-lightning-charge"></i> Mulai!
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

<?php /** @var array $progress */ ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Progress<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-glass alert-glass-success mb-3">
        <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-glass alert-glass-danger mb-3">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="page-header animate-fadeInUp">
    <h2><i class="bi bi-graph-up-arrow"></i> Progress & Health</h2>
</div>

<div class="row g-4">

    <!-- Form Tambah Progress -->
    <div class="col-lg-5 animate-fadeInUp animate-delay-1">
        <div class="glass-card">
            <h5 style="font-weight:700;margin-bottom:1.2rem;color:var(--text-primary);">
                <i class="bi bi-plus-circle-fill" style="color:var(--accent);"></i> Log New Progress
            </h5>

            <form action="/progress/store" method="post">

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label-glass">Weight (kg)</label>
                        <input type="number" name="berat_badan" class="form-control form-control-glass"
                               placeholder="58" step="0.1" min="1" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label-glass">Target (kg)</label>
                        <input type="number" name="target" class="form-control form-control-glass"
                               placeholder="65" step="0.1" min="1" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Date</label>
                    <input type="date" name="tanggal" class="form-control form-control-glass"
                           value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Notes (optional)</label>
                    <textarea name="catatan" class="form-control form-control-glass" rows="3"
                              placeholder="How are you feeling today?"></textarea>
                </div>

                <button type="submit" class="btn-gradient w-100 py-2">
                    <i class="bi bi-save"></i> Save Progress
                </button>

            </form>
        </div>
    </div>

    <!-- Timeline Progress -->
    <div class="col-lg-7 animate-fadeInUp animate-delay-2">
        <div class="glass-card">
            <h5 style="font-weight:700;margin-bottom:1.2rem;color:var(--text-primary);">
                <i class="bi bi-clock-history"></i> Progress History
            </h5>

            <?php if (!empty($progress)): ?>
                <div style="padding-left:0.5rem;">
                    <?php foreach ($progress as $i => $p): ?>
                        <div class="timeline-item" style="animation: slideInLeft 0.4s ease <?= $i * 0.1 ?>s forwards; opacity:0;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.3rem;">
                                        <i class="bi bi-calendar3"></i> <?= esc($p['tanggal']) ?>
                                    </div>
                                    <div class="d-flex gap-3 mb-1">
                                        <span style="color:var(--text-primary);font-weight:600;">
                                            <i class="bi bi-speedometer2"></i> <?= esc($p['berat_badan']) ?> kg
                                        </span>
                                        <span style="color:var(--accent);font-weight:600;">
                                            <i class="bi bi-bullseye"></i> Target: <?= esc($p['target']) ?> kg
                                        </span>
                                    </div>
                                    <?php if ($p['catatan']): ?>
                                        <div style="font-size:0.85rem;color:var(--text-secondary);padding:0.4rem 0.6rem;background:var(--bg-input);border-radius:8px;margin-top:0.3rem;">
                                            <?= esc($p['catatan']) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <a href="/progress/delete/<?= $p['id'] ?>" class="btn-danger-glass"
                                   style="font-size:0.7rem;padding:0.25rem 0.5rem;white-space:nowrap;"
                                   onclick="event.preventDefault(); fitdailyConfirm({ title: 'Delete Progress?', message: 'Are you sure you want to delete this progress?', confirmUrl: '/progress/delete/<?= $p['id'] ?>', confirmText: 'Yes, Delete', type: 'danger' })">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-clipboard-data d-block"></i>
                    <p>No progress data yet. Start logging now!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?= $this->endSection() ?>

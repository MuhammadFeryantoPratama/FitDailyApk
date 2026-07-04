<?php /** @var array $workouts */ ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Workout<?= $this->endSection() ?>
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

<div class="d-flex justify-content-between align-items-center mb-4 animate-fadeInUp">
    <div class="page-header" style="margin-bottom:0;">
        <h2><i class="bi bi-trophy-fill"></i> Workout List</h2>
    </div>
    <div class="d-flex gap-2">
        <a href="/workout/reset-all" class="btn-outline-glass" style="padding:0.55rem 1.2rem;background:rgba(0,210,190,0.12);border-color:rgba(0,210,190,0.4);color:#00d2be;"
           onclick="event.preventDefault(); fitdailyConfirm({ title: 'Reset All Completed Workouts?', message: 'All workouts with Completed status will be saved to history and removed from this list.', confirmUrl: '/workout/reset-all', confirmText: 'Yes, Reset All', type: 'info' })">
            <i class="bi bi-arrow-counterclockwise"></i> Reset
        </a>
        <a href="/workout/create" class="btn-gradient">
            <i class="bi bi-plus-lg"></i> Add Workout
        </a>
    </div>
</div>

<!-- Desktop Table -->
<div class="glass-card animate-fadeInUp animate-delay-1 d-none d-md-block">
    <table class="table-glass">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Duration</th>
                <th>Date</th>
                <th>Status</th>
                <th style="width:180px">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($workouts)): ?>
            <?php foreach ($workouts as $w): ?>
            <tr>
                <td><strong><?= esc($w['nama_latihan']) ?></strong></td>
                <td><i class="bi bi-tag"></i> <?= esc($w['kategori']) ?></td>
                <td><i class="bi bi-clock"></i> <?= esc($w['durasi']) ?> mins</td>
                <td><?= esc($w['tanggal']) ?></td>
                <td>
                    <span class="<?= $w['status'] === 'Selesai' ? 'badge-success-glass' : 'badge-warning-glass' ?>">
                        <?= $w['status'] === 'Selesai' ? 'Completed' : 'Pending' ?>
                    </span>
                </td>
                <td>
                    <a href="/workout/edit/<?= $w['id'] ?>" class="btn-outline-glass" style="font-size:0.8rem;padding:0.35rem 0.8rem;">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="/workout/delete/<?= $w['id'] ?>" class="btn-danger-glass" style="font-size:0.8rem;padding:0.35rem 0.8rem;"
                       onclick="event.preventDefault(); fitdailyConfirm({ title: 'Delete Workout?', message: 'Are you sure you want to delete this workout?', confirmUrl: '/workout/delete/<?= $w['id'] ?>', confirmText: 'Yes, Delete', type: 'danger' })">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">
                <div class="empty-state">
                    <i class="bi bi-journal-x d-block"></i>
                    <p>No workouts yet. Let's start exercising!</p>
                </div>
            </td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Mobile Cards -->
<div class="d-md-none">
    <?php if (!empty($workouts)): ?>
        <?php foreach ($workouts as $i => $w): ?>
            <div class="workout-card-item animate-fadeInUp" style="animation-delay:<?= $i * 0.1 ?>s">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <strong style="color:var(--text-primary);"><?= esc($w['nama_latihan']) ?></strong>
                    <span class="<?= $w['status'] === 'Selesai' ? 'badge-success-glass' : 'badge-warning-glass' ?>" style="font-size:0.75rem;">
                        <?= $w['status'] === 'Selesai' ? 'Completed' : 'Pending' ?>
                    </span>
                </div>
                <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.5rem;">
                    <i class="bi bi-tag"></i> <?= esc($w['kategori']) ?> · <i class="bi bi-clock"></i> <?= esc($w['durasi']) ?>m · <i class="bi bi-calendar3"></i> <?= esc($w['tanggal']) ?>
                </div>
                <div class="d-flex gap-2">
                    <a href="/workout/edit/<?= $w['id'] ?>" class="btn-outline-glass" style="font-size:0.75rem;padding:0.3rem 0.6rem;">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="/workout/delete/<?= $w['id'] ?>" class="btn-danger-glass" style="font-size:0.75rem;padding:0.3rem 0.6rem;"
                       onclick="event.preventDefault(); fitdailyConfirm({ title: 'Delete Workout?', message: 'Are you sure you want to delete this workout?', confirmUrl: '/workout/delete/<?= $w['id'] ?>', confirmText: 'Yes, Delete', type: 'danger' })">
                        <i class="bi bi-trash"></i> Delete
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="glass-card empty-state">
            <i class="bi bi-journal-x d-block"></i>
            <p>No workouts yet.</p>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
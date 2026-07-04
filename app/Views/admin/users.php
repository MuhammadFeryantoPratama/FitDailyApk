<?php /** @var array $users */ /** @var object|null $pager */ /** @var string $search */ ?>

<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Users Management<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-glass alert-glass-success mb-3 animate-fadeInUp">
        <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-glass alert-glass-danger mb-3 animate-fadeInUp">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 animate-fadeInUp">
    <div class="page-header" style="margin-bottom:0;">
        <h2><i class="bi bi-people-fill"></i> Users Management</h2>
    </div>
    <div>
        <span class="badge-purple-glass" style="font-size:0.9rem;padding:0.5rem 1rem;">
            <i class="bi bi-people"></i> <?= count($users) ?> user<?= count($users) !== 1 ? 's' : '' ?>
        </span>
    </div>
</div>

<!-- Search Bar -->
<div class="glass-card mb-4 animate-fadeInUp animate-delay-1">
    <form method="get" action="/admin/users" class="d-flex gap-2 align-items-center flex-wrap">
        <div class="flex-grow-1">
            <input type="text"
                   name="search"
                   class="form-control-glass"
                   placeholder="Search by name or email..."
                   value="<?= esc($search) ?>"
                   style="width:100%;">
        </div>
        <button type="submit" class="btn-gradient" style="padding:0.55rem 1.2rem;">
            <i class="bi bi-search"></i> Search
        </button>
        <?php if (!empty($search)): ?>
            <a href="/admin/users" class="btn-outline-glass" style="padding:0.55rem 1.2rem;">
                <i class="bi bi-x-lg"></i> Clear
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- Users List -->
<div class="glass-card animate-fadeInUp animate-delay-2">
    <?php if (!empty($users)): ?>
        <?php foreach ($users as $i => $user): ?>
            <div class="workout-card-item" style="animation-delay:<?= $i * 0.05 ?>s">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <!-- Left: Avatar + Info -->
                    <div class="d-flex align-items-center gap-3" style="min-width:0;flex:1;">
                        <!-- Profile Photo -->
                        <div style="width:45px;height:45px;border-radius:50%;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;background:rgba(var(--accent-rgb),0.1);">
                            <?php if (!empty($user['foto_profil'])): ?>
                                <img src="/uploads/profiles/<?= esc($user['foto_profil']) ?>"
                                     alt="<?= esc($user['nama']) ?>"
                                     style="width:45px;height:45px;object-fit:cover;border-radius:50%;">
                            <?php else: ?>
                                <i class="bi bi-person-circle" style="font-size:1.8rem;color:var(--text-muted);"></i>
                            <?php endif; ?>
                        </div>

                        <!-- User Info -->
                        <div style="min-width:0;">
                            <div style="font-weight:700;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <?= esc($user['nama']) ?>
                            </div>
                            <div style="font-size:0.8rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <i class="bi bi-envelope"></i> <?= esc($user['email']) ?>
                                <?php if (!empty($user['username'])): ?>
                                    <span class="d-none d-sm-inline"> · <i class="bi bi-at"></i><?= esc($user['username']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Points, Date, Delete -->
                    <div class="d-flex align-items-center gap-2 flex-shrink-0 flex-wrap" style="justify-content:flex-end;">
                        <!-- Status Badge -->
                        <?php if (isset($user['status']) && $user['status'] === 'Inactive'): ?>
                            <span class="badge-danger-glass" style="font-size:0.8rem;">
                                <i class="bi bi-x-circle-fill"></i> Inactive
                            </span>
                        <?php else: ?>
                            <span class="badge-success-glass" style="font-size:0.8rem;">
                                <i class="bi bi-check-circle-fill"></i> Active
                            </span>
                        <?php endif; ?>

                        <!-- Points Badge -->
                        <span class="badge-purple-glass" style="font-size:0.8rem;">
                            <i class="bi bi-star-fill"></i> <?= esc($user['poin'] ?? 0) ?> pts
                        </span>

                        <!-- Join Date -->
                        <span style="font-size:0.75rem;color:var(--text-muted);white-space:nowrap;" class="d-none d-md-inline">
                            <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($user['created_at'])) ?>
                        </span>

                        <!-- Action Buttons -->
                        <?php if ($user['email'] !== 'adminfitdaily@gmail.com'): ?>
                            <?php $isInactive = (isset($user['status']) && $user['status'] === 'Inactive'); ?>
                            <a href="#"
                               class="btn-<?= $isInactive ? 'success' : 'warning' ?>-glass"
                               style="font-size:0.75rem;padding:0.3rem 0.6rem;"
                               onclick="event.preventDefault(); fitdailyConfirm({
                                   title: '<?= $isInactive ? 'Activate' : 'Deactivate' ?> User?',
                                   message: '<?= $isInactive ? 'Activate' : 'Deactivate' ?> user <?= esc($user['nama'], 'js') ?>?',
                                   confirmUrl: '/admin/toggleStatus/<?= $user['id'] ?>',
                                   confirmText: 'Yes, <?= $isInactive ? 'Activate' : 'Deactivate' ?>',
                                   type: '<?= $isInactive ? 'success' : 'warning' ?>'
                               })">
                                <i class="bi bi-<?= $isInactive ? 'unlock' : 'lock' ?>"></i> <?= $isInactive ? 'Activate' : 'Deactivate' ?>
                            </a>
                            <a href="#"
                               class="btn-danger-glass"
                               style="font-size:0.75rem;padding:0.3rem 0.6rem;"
                               onclick="event.preventDefault(); fitdailyConfirm({
                                   title: 'Delete User?',
                                   message: 'Delete user <?= esc($user['nama'], 'js') ?>? This cannot be undone.',
                                   confirmUrl: '/admin/deleteUser/<?= $user['id'] ?>',
                                   confirmText: 'Yes, Delete',
                                   type: 'danger'
                               })">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        <?php else: ?>
                            <span style="font-size:0.7rem;color:var(--text-muted);padding:0.3rem 0.6rem;" title="Admin account cannot be deleted">
                                <i class="bi bi-shield-lock"></i> Admin
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-people d-block" style="font-size:2.5rem;"></i>
            <?php if (!empty($search)): ?>
                <p>No users found matching "<strong><?= esc($search) ?></strong>"</p>
                <a href="/admin/users" class="btn-outline-glass" style="font-size:0.85rem;padding:0.4rem 1rem;">
                    <i class="bi bi-x-lg"></i> Clear Search
                </a>
            <?php else: ?>
                <p>No users registered yet.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($pager !== null): ?>
    <div class="d-flex justify-content-center mt-4 animate-fadeInUp animate-delay-3 fitdaily-pagination">
        <style>
            .fitdaily-pagination .pagination { display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center; margin: 0; padding: 0; list-style: none; }
            .fitdaily-pagination .page-item .page-link { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: var(--text-primary); border-radius: 8px; padding: 0.4rem 0.8rem; font-size: 0.85rem; text-decoration: none; transition: all 0.3s ease; }
            .fitdaily-pagination .page-item.active .page-link { background: var(--accent); color: #fff; border-color: var(--accent); font-weight: 600; }
            .fitdaily-pagination .page-item:not(.active) .page-link:hover { background: rgba(255,255,255,0.1); transform: translateY(-2px); }
        </style>
        <?= $pager->links() ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

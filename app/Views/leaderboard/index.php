<?php /** @var array $users */ /** @var int $myRank */ /** @var int $myPoin */ ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Leaderboard<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="page-header animate-fadeInUp">
    <h2><i class="bi bi-star-fill"></i> Leaderboard</h2>
</div>

<!-- My Rank -->
<div class="glass-card mb-4 animate-fadeInUp animate-delay-1" style="border-left:4px solid var(--accent);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span style="color:var(--text-muted);font-size:0.85rem;">Peringkat Kamu</span>
            <div style="font-size:1.5rem;font-weight:800;color:var(--text-primary);">
                #<?= $myRank ?> — <?= esc(session()->get('nama')) ?>
            </div>
        </div>
        <div style="text-align:right;">
            <span style="font-size:1.8rem;font-weight:800;background:var(--gradient-4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
                <?= $myPoin ?> poin
            </span>
        </div>
    </div>
</div>

<!-- Rankings -->
<div class="glass-card animate-fadeInUp animate-delay-2">
    <?php if (!empty($users)): ?>
        <?php foreach ($users as $i => $u): ?>
            <?php
            $rank = $i + 1;
            $isMe = ($u['id'] == session()->get('id'));
            $medal = '';
            if ($rank === 1) $medal = '🥇';
            elseif ($rank === 2) $medal = '🥈';
            elseif ($rank === 3) $medal = '🥉';
            ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:0.8rem;border-radius:12px;margin-bottom:0.3rem;
                        <?= $isMe ? 'background:rgba(var(--accent-rgb),0.1);border:1px solid rgba(var(--accent-rgb),0.2);' : '' ?>
                        transition:all 0.3s ease;"
                 class="<?= $rank <= 3 ? '' : '' ?>">

                <div class="d-flex align-items-center gap-3">
                    <span style="width:35px;text-align:center;font-weight:800;font-size:<?= $rank <= 3 ? '1.3rem' : '0.9rem' ?>;color:var(--text-primary);">
                        <?= $medal ?: '#'.$rank ?>
                    </span>
                    <div>
                        <strong style="color:var(--text-primary);"><?= esc($u['nama']) ?></strong>
                        <?php if ($isMe): ?>
                            <span style="font-size:0.7rem;color:var(--accent);font-weight:600;"> (Kamu)</span>
                        <?php endif; ?>
                    </div>
                </div>

                <span style="font-weight:700;color:<?= $rank <= 3 ? 'var(--accent)' : 'var(--text-secondary)' ?>;font-size:0.9rem;">
                    <?= $u['poin'] ?? 0 ?> poin
                </span>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-trophy d-block"></i>
            <p>Belum ada data leaderboard.</p>
        </div>
    <?php endif; ?>
</div>

<div class="text-center mt-3 animate-fadeInUp animate-delay-3" style="color:var(--text-muted);font-size:0.8rem;">
    <i class="bi bi-info-circle"></i> Poin didapat dari check-in harian (+10) dan menyelesaikan paket (+100 bonus)
</div>

<?= $this->endSection() ?>

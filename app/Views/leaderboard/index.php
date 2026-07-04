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
            <span style="color:var(--text-muted);font-size:0.85rem;">Your Rank</span>
            <div style="font-size:1.5rem;font-weight:800;color:var(--text-primary);">
                #<?= $myRank ?> — <?= esc(session()->get('nama')) ?>
            </div>
        </div>
        <div style="text-align:right;">
            <span style="font-size:1.8rem;font-weight:800;background:var(--gradient-4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
                <?= $myPoin ?> points
            </span>
        </div>
    </div>
</div>

<style>
.leaderboard-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.8rem;
    border-radius: 12px;
    margin-bottom: 0.3rem;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.leaderboard-row:hover {
    background: rgba(var(--accent-rgb), 0.05);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.leaderboard-row .hover-text {
    opacity: 0;
    transition: all 0.3s ease;
    font-size: 0.8rem;
    color: var(--accent);
    font-weight: 600;
    margin-right: 1rem;
    transform: translateX(10px);
}
.leaderboard-row:hover .hover-text {
    opacity: 1;
    transform: translateX(0);
}
.leaderboard-row:hover .points-text {
    display: none;
}
</style>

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
            <a href="/profile/view/<?= $u['id'] ?>" class="leaderboard-row <?= $rank <= 3 ? '' : '' ?>"
               style="<?= $isMe ? 'background:rgba(var(--accent-rgb),0.1);border:1px solid rgba(var(--accent-rgb),0.2);' : '' ?>">

                <div class="d-flex align-items-center gap-3">
                    <span style="width:35px;text-align:center;font-weight:800;font-size:<?= $rank <= 3 ? '1.3rem' : '0.9rem' ?>;color:var(--text-primary);">
                        <?= $medal ?: '#'.$rank ?>
                    </span>
                    <div>
                        <strong style="color:var(--text-primary);"><?= esc($u['nama']) ?></strong>
                        <?php if ($isMe): ?>
                            <span style="font-size:0.7rem;color:var(--accent);font-weight:600;"> (You)</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <span class="hover-text">View Profile <i class="bi bi-arrow-right"></i></span>
                    <span class="points-text" style="font-weight:700;color:<?= $rank <= 3 ? 'var(--accent)' : 'var(--text-secondary)' ?>;font-size:0.9rem;">
                        <?= $u['poin'] ?? 0 ?> points
                    </span>
                </div>
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-trophy d-block"></i>
            <p>No leaderboard data yet.</p>
        </div>
    <?php endif; ?>
</div>

<div class="text-center mt-3 animate-fadeInUp animate-delay-3" style="color:var(--text-muted);font-size:0.8rem;">
    <i class="bi bi-info-circle"></i> Points are earned from daily check-ins (+10) and completing packages (+100 bonus)
</div>

<?= $this->endSection() ?>

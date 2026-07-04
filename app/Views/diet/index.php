<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Nutrition<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Alerts -->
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

<!-- Header & Date Picker -->
<div class="d-flex justify-content-between align-items-center mb-4 animate-fadeInUp flex-wrap gap-2">
    <div class="page-header" style="margin-bottom:0;">
        <h2><i class="bi bi-egg-fried text-warning"></i> Daily Nutrition</h2>
    </div>
    <div class="d-flex gap-2">
        <form method="get" action="/diet" class="d-inline-flex gap-2 align-items-center">
            <input type="date" name="tanggal" class="form-control form-control-glass" style="max-width:180px; padding:0.4rem 0.8rem;" value="<?= $tanggal ?>" onchange="this.form.submit()">
        </form>
        <button type="button" class="btn-gradient" data-bs-toggle="modal" data-bs-target="#addFoodModal" style="font-size:0.85rem; padding:0.5rem 1rem;">
            <i class="bi bi-plus-lg"></i> Log Food
        </button>
    </div>
</div>

<!-- Stats Dashboard -->
<div class="row g-3 mb-4 animate-fadeInUp animate-delay-1">
    <!-- Protein Stat Card -->
    <div class="col-md-6">
        <div class="glass-card h-100" style="border-left: 4px solid var(--accent);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="form-label-glass" style="font-size:0.75rem;">DAILY PROTEIN</span>
                <span style="font-size:1.5rem; color:var(--accent);"><i class="bi bi-activity"></i></span>
            </div>
            <h3 class="fw-bold mb-3" style="color:var(--text-primary);">
                <?= $totalProtein ?>g <span style="font-size:0.9rem; color:var(--text-muted); font-weight:normal;">/ <?= $targetProtein ?>g</span>
            </h3>
            <div style="height:8px; border-radius:10px; background:var(--bg-input); overflow:hidden; margin-bottom:0.5rem;">
                <div style="height:100%; width:<?= $proteinPct ?>%; background:var(--gradient-1); border-radius:10px; transition:width 1s ease;"></div>
            </div>
            <div class="d-flex justify-content-between" style="font-size:0.8rem; color:var(--text-muted);">
                <span>Progress: <?= $proteinPct ?>%</span>
                <span>Remaining: <?= max(0, $targetProtein - $totalProtein) ?>g</span>
            </div>
        </div>
    </div>

    <!-- Calories Stat Card -->
    <div class="col-md-6">
        <div class="glass-card h-100" style="border-left: 4px solid var(--success);">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="form-label-glass" style="font-size:0.75rem;">DAILY CALORIES</span>
                <span style="font-size:1.5rem; color:var(--success);"><i class="bi bi-fire"></i></span>
            </div>
            <h3 class="fw-bold mb-3" style="color:var(--text-primary);">
                <?= $totalKalori ?> <span style="font-size: 0.85rem; color:var(--text-muted);">kcal</span> <span style="font-size:0.9rem; color:var(--text-muted); font-weight:normal;">/ <?= $targetKalori ?> kcal</span>
            </h3>
            <div style="height:8px; border-radius:10px; background:var(--bg-input); overflow:hidden; margin-bottom:0.5rem;">
                <div style="height:100%; width:<?= $kaloriPct ?>%; background:var(--gradient-4); border-radius:10px; transition:width 1s ease;"></div>
            </div>
            <div class="d-flex justify-content-between" style="font-size:0.8rem; color:var(--text-muted);">
                <span>Progress: <?= $kaloriPct ?>%</span>
                <span>Remaining: <?= max(0, $targetKalori - $totalKalori) ?> kcal</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Log Harian Makanan -->
    <div class="col-lg-7 animate-fadeInUp animate-delay-2">
        <div class="glass-card">
            <h5 style="font-weight:700; margin-bottom:1.5rem; color:var(--text-primary);">
                <i class="bi bi-calendar-check"></i> Today's Food Logs
            </h5>
            
            <?php
            $mealTimes = [
                'Sarapan' => ['icon' => 'bi-sun text-warning', 'badge' => 'badge-success-glass'],
                'Makan Siang' => ['icon' => 'bi-brightness-high-fill text-danger', 'badge' => 'badge-warning-glass'],
                'Makan Malam' => ['icon' => 'bi-moon-stars-fill text-primary', 'badge' => 'badge-success-glass'],
                'Cemilan' => ['icon' => 'bi-cup-hot-fill text-success', 'badge' => 'badge-warning-glass']
            ];
            ?>
            <?php
            $engMealTimes = [
                'Sarapan' => 'Breakfast',
                'Makan Siang' => 'Lunch',
                'Makan Malam' => 'Dinner',
                'Cemilan' => 'Snacks'
            ];
            ?>
            <?php foreach ($mealTimes as $time => $meta): ?>
                <div class="d-flex justify-content-between align-items-center py-2 px-1 mt-3 mb-2" style="border-bottom:1px solid var(--border-color);">
                    <strong style="font-size:0.9rem; color:var(--text-primary);"><i class="bi <?= $meta['icon'] ?> me-2"></i> <?= $engMealTimes[$time] ?? $time ?></strong>
                </div>
                
                <?php if (!empty($groupedLogs[$time])): ?>
                    <?php foreach ($groupedLogs[$time] as $log): ?>
                        <div class="workout-card-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong style="color:var(--text-primary);"><?= esc($log['nama_makanan']) ?></strong>
                                    <div style="font-size:0.8rem; color:var(--text-muted); margin-top:0.2rem;">
                                        <span class="<?= $meta['badge'] ?>" style="font-size:0.7rem; padding:0.2rem 0.5rem;"><?= esc($log['kategori']) ?></span>
                                        &nbsp;·&nbsp;
                                        <i class="bi bi-egg"></i> <?= esc($log['protein']) ?>g protein
                                        &nbsp;·&nbsp;
                                        <i class="bi bi-fire"></i> <?= esc($log['kalori']) ?> kcal
                                    </div>
                                </div>
                                <a href="/diet/delete/<?= $log['id'] ?>" class="btn-danger-glass" style="font-size:0.8rem; padding:0.35rem 0.8rem;" onclick="event.preventDefault(); fitdailyConfirm({ title: 'Delete Log?', message: 'Are you sure you want to delete this food log?', confirmUrl: '/diet/delete/<?= $log['id'] ?>', confirmText: 'Yes, Delete', type: 'danger' })">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-2" style="font-size:0.85rem; font-style:italic;">
                        No food logged yet.
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Rekomendasi Makanan Berprotein Tinggi -->
    <div class="col-lg-5 animate-fadeInUp animate-delay-3">
        <div class="glass-card" style="border-left: 4px solid var(--warning);">
            <h5 style="font-weight:700; margin-bottom:1rem; color:var(--text-primary);">
                <i class="bi bi-star-fill text-warning"></i> High Protein Recommendations
            </h5>
            <p class="text-muted" style="font-size:0.8rem; margin-bottom:1.2rem;">
                Click an item below to add it directly to your log.
            </p>
            
            <div style="max-height: 480px; overflow-y: auto; padding-right:0.3rem;">
                <?php foreach ($recommendations as $rec): ?>
                    <div class="workout-card-item" style="cursor:pointer; transition:all 0.2s;" onclick="fillLogModal('<?= esc($rec['nama']) ?>', '<?= esc($rec['kategori']) ?>', <?= $rec['protein'] ?>, <?= $rec['kalori'] ?>)">
                        <div class="d-flex align-items-center gap-3">
                            <span style="font-size:2rem;"><?= $rec['emoji'] ?></span>
                            <div class="flex-grow-1">
                                <strong style="color:var(--text-primary); font-size:0.9rem;"><?= esc($rec['nama']) ?></strong>
                                <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">
                                    Serving: <?= esc($rec['porsi']) ?>
                                </div>
                                <div class="d-flex gap-2 mt-2">
                                    <span class="badge-success-glass" style="font-size:0.7rem; padding:0.15rem 0.4rem;">+<?= esc($rec['protein']) ?>g Protein</span>
                                    <span class="badge-warning-glass" style="font-size:0.7rem; padding:0.15rem 0.4rem; color:var(--text-secondary); background:rgba(255,255,255,0.05); border:1px solid var(--border-color);"><?= esc($rec['kalori']) ?> kcal</span>
                                </div>
                            </div>
                            <i class="bi bi-plus-circle-fill text-warning" style="font-size:1.2rem;"></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="addFoodModal" tabindex="-1" aria-labelledby="addFoodModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card" style="background:var(--bg-secondary); border:1px solid var(--border-color); padding:0;">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color); padding:1.2rem 1.5rem;">
                <h5 class="modal-title fw-bold" id="addFoodModalLabel" style="color:var(--text-primary);"><i class="bi bi-egg-fried text-warning me-1"></i> Log Food</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter: var(--theme-close-btn-filter);"></button>
            </div>
            <form action="/diet/store" method="post">
                <div class="modal-body" style="padding:1.5rem;">
                    <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                    
                    <div class="mb-3">
                        <label class="form-label-glass">Food / Drink Name</label>
                        <input type="text" name="nama_makanan" id="modal_nama_makanan" class="form-control form-control-glass" placeholder="Example: Grilled Chicken Breast, Boiled Egg..." required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label-glass">Nutrition Category</label>
                            <select name="kategori" id="modal_kategori" class="form-control form-control-glass" required style="padding-top:0.45rem; padding-bottom:0.45rem;">
                                <option value="Protein Tinggi">🍗 High Protein</option>
                                <option value="Karbohidrat">🍚 Carbohydrates</option>
                                <option value="Lemak Sehat">🥑 Healthy Fats</option>
                                <option value="Sayur & Buah">🥦 Veggies & Fruits</option>
                                <option value="Suplemen">🥛 Supplements</option>
                                <option value="Lainnya">🍬 Others</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-glass">Meal Time</label>
                            <select name="waktu_makan" id="modal_waktu_makan" class="form-control form-control-glass" required style="padding-top:0.45rem; padding-bottom:0.45rem;">
                                <option value="Sarapan">🌅 Breakfast</option>
                                <option value="Makan Siang">☀️ Lunch</option>
                                <option value="Makan Malam">🌌 Dinner</option>
                                <option value="Cemilan">🍪 Snack</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-2">
                        <div class="col-6">
                            <label class="form-label-glass">Protein (grams)</label>
                            <input type="number" name="protein" id="modal_protein" class="form-control form-control-glass" placeholder="0" step="0.1" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label-glass">Calories (kcal)</label>
                            <input type="number" name="kalori" id="modal_kalori" class="form-control form-control-glass" placeholder="0" min="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border-color); padding:1rem 1.5rem;">
                    <button type="button" class="btn-outline-glass" data-bs-dismiss="modal" style="font-size:0.9rem; padding:0.4rem 1rem;">Close</button>
                    <button type="submit" class="btn-gradient" style="font-size:0.9rem; padding:0.4rem 1.2rem;"><i class="bi bi-save"></i> Save Log</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function fillLogModal(nama, kategori, protein, kalori) {
    document.getElementById('modal_nama_makanan').value = nama;
    document.getElementById('modal_kategori').value = kategori;
    document.getElementById('modal_protein').value = protein;
    document.getElementById('modal_kalori').value = kalori;
    
    // Auto-detect meal time based on current hour
    const hour = new Date().getHours();
    let mealTime = 'Cemilan';
    if (hour >= 5 && hour < 11) {
        mealTime = 'Sarapan';
    } else if (hour >= 11 && hour < 16) {
        mealTime = 'Makan Siang';
    } else if (hour >= 16 && hour < 21) {
        mealTime = 'Makan Malam';
    }
    document.getElementById('modal_waktu_makan').value = mealTime;
    
    // Open the modal
    const modal = new bootstrap.Modal(document.getElementById('addFoodModal'));
    modal.show();
}
</script>

<?= $this->endSection() ?>

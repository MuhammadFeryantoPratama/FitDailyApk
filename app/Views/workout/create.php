<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Add Workout<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-glass alert-glass-danger mb-3">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="mb-4 animate-fadeInUp">
            <a href="/workout" style="color:var(--text-muted);font-size:0.85rem;">
                <i class="bi bi-arrow-left"></i> Back to Workouts
            </a>
        </div>

        <div class="glass-card animate-fadeInUp animate-delay-1">
            <h3 style="font-weight:800;margin-bottom:1.5rem;color:var(--text-primary);">
                <i class="bi bi-plus-circle-fill" style="color:var(--accent);"></i> Add Workout
            </h3>

            <form action="/workout/store" method="post">

                <div class="mb-3">
                    <label class="form-label-glass">Workout Name</label>
                    <input type="text" name="nama_latihan" class="form-control form-control-glass" placeholder="Example: Push Up, Squat, Jogging..." required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-glass">Category</label>
                        <select name="kategori" class="form-control form-control-glass" required>
                            <option value="">Select Category</option>
                            <option value="Chest">🏋️ Chest</option>
                            <option value="Back">💪 Back</option>
                            <option value="Shoulder">🤸 Shoulder</option>
                            <option value="Leg">🦵 Leg</option>
                            <option value="Cardio">🏃 Cardio</option>
                            <option value="Abs">🧘 Abs</option>
                            <option value="Full Body">⚡ Full Body</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-glass">Duration (Minutes)</label>
                        <input type="number" name="durasi" class="form-control form-control-glass" placeholder="30" min="1" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label-glass">Date</label>
                        <input type="date" name="tanggal" class="form-control form-control-glass" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-glass">Status</label>
                        <select name="status" class="form-control form-control-glass">
                            <option value="Pending">⏳ Pending</option>
                            <option value="Selesai">✅ Completed</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-gradient w-100 py-2" style="font-size:1rem;">
                    <i class="bi bi-save"></i> Save Workout
                </button>

            </form>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
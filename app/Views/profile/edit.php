<?php
/** @var array $user */
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit Profile<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert-glass alert-glass-danger mb-3 animate-slideDown">
        <i class="bi bi-exclamation-triangle-fill"></i> 
        <?php 
            $errors = session()->getFlashdata('error');
            if (is_array($errors)) {
                echo implode('<br>', $errors);
            } else {
                echo $errors;
            }
        ?>
    </div>
<?php endif; ?>

<div class="page-header animate-fadeInUp">
    <h2><i class="bi bi-pencil-square"></i> Edit Profile</h2>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 animate-fadeInUp animate-delay-1">
        <div class="glass-card">
            <h5 style="font-weight:700;margin-bottom:1.5rem;color:var(--text-primary);">
                Update Account Information
            </h5>

            <form action="/profile/update" method="post" enctype="multipart/form-data">
                
                <!-- Upload Foto Profil -->
                <div class="text-center mb-4">
                    <div class="profile-avatar-container mx-auto mb-3">
                        <?php if (!empty($user['foto_profil'])): ?>
                            <img src="/uploads/profiles/<?= esc($user['foto_profil']) ?>" alt="Avatar" class="profile-avatar-img">
                        <?php else: ?>
                            <div class="profile-avatar-placeholder">
                                <i class="bi bi-person"></i>
                            </div>
                        <?php endif; ?>
                        
                        <label for="foto_profil" class="profile-avatar-overlay">
                            <i class="bi bi-camera-fill"></i>
                        </label>
                        <input type="file" id="foto_profil" name="foto_profil" accept="image/png, image/jpeg, image/webp" class="d-none" onchange="previewImage(this)">
                    </div>
                    <div style="font-size:0.8rem; color:var(--text-muted);">
                        Click photo to change. (Max 2MB)
                    </div>
                </div>



                <div class="mb-3">
                    <label class="form-label-glass">Full Name</label>
                    <input type="text" name="nama" class="form-control form-control-glass" value="<?= esc(old('nama') ?? $user['nama']) ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">Username</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background:var(--bg-input); border:1px solid var(--border-color); color:var(--text-muted);">@</span>
                        <input type="text" name="username" class="form-control form-control-glass" style="border-left:none;" value="<?= esc(old('username') ?? $user['username'] ?? '') ?>" placeholder="username_kamu">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="/profile" class="btn btn-outline-glass flex-grow-1 py-2">
                        Cancel
                    </a>
                    <button type="submit" class="btn-gradient flex-grow-1 py-2">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
            let container = document.querySelector('.profile-avatar-container');
            let img = container.querySelector('.profile-avatar-img');
            
            if (img) {
                img.src = e.target.result;
            } else {
                let placeholder = container.querySelector('.profile-avatar-placeholder');
                if (placeholder) placeholder.remove();
                
                let newImg = document.createElement('img');
                newImg.src = e.target.result;
                newImg.className = 'profile-avatar-img';
                newImg.alt = 'Avatar';
                
                container.insertBefore(newImg, container.querySelector('.profile-avatar-overlay'));
            }
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?= $this->endSection() ?>

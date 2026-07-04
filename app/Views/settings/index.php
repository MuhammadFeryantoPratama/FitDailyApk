<?php
/** @var array $user */
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Settings<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert-glass alert-glass-success mb-3 animate-slideDown">
        <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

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
    <h2><i class="bi bi-gear-fill"></i> Account & Preferences Settings</h2>
</div>

<div class="row g-4">
    <!-- Left Column: Account & Security -->
    <div class="col-lg-6 animate-fadeInUp animate-delay-1">
        
        <!-- Change Email -->
        <div class="glass-card mb-4">
            <h5 style="font-weight:700;color:var(--text-primary);margin-bottom:1.5rem;">
                <i class="bi bi-envelope"></i> Change Email Address
            </h5>
            <form action="/settings/update-email" method="post">
                <div class="mb-3">
                    <label class="form-label" style="font-size:0.9rem;font-weight:600;color:var(--text-secondary);">Current Email</label>
                    <input type="email" class="form-control glass-input" value="<?= esc($user['email']) ?>" readonly style="background:rgba(0,0,0,0.05);">
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size:0.9rem;font-weight:600;color:var(--text-secondary);">New Email</label>
                    <input type="email" name="email" class="form-control glass-input" placeholder="example@gmail.com" required>
                </div>
                <button type="submit" class="btn-gradient w-100" style="border-radius:12px;padding:0.75rem;">
                    Save Email
                </button>
            </form>
        </div>

        <!-- Change Password -->
        <div class="glass-card">
            <h5 style="font-weight:700;color:var(--text-primary);margin-bottom:1.5rem;">
                <i class="bi bi-shield-lock"></i> Change Password
            </h5>
            <form action="/settings/update-password" method="post">
                <div class="mb-3">
                    <label class="form-label" style="font-size:0.9rem;font-weight:600;color:var(--text-secondary);">Current Password</label>
                    <input type="password" name="password_lama" class="form-control glass-input" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size:0.9rem;font-weight:600;color:var(--text-secondary);">New Password</label>
                    <input type="password" name="password_baru" class="form-control glass-input" required minlength="6">
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size:0.9rem;font-weight:600;color:var(--text-secondary);">Confirm New Password</label>
                    <input type="password" name="konfirmasi_password" class="form-control glass-input" required minlength="6">
                </div>
                <button type="submit" class="btn-gradient w-100" style="border-radius:12px;padding:0.75rem;">
                    Update Password
                </button>
            </form>
        </div>

    </div>

    <!-- Right Column: Preferences & Danger Zone -->
    <div class="col-lg-6 animate-fadeInUp animate-delay-2">
        
        <!-- Application Preferences -->
        <div class="glass-card mb-4">
            <h5 style="font-weight:700;color:var(--text-primary);margin-bottom:1.5rem;">
                <i class="bi bi-sliders"></i> Application Preferences
            </h5>
            <form action="/settings/update-preferences" method="post">
                
                <div class="mb-4">
                    <div class="form-check form-switch d-flex align-items-center gap-2" style="padding-left:0;">
                        <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" name="pengingat_harian" id="pengingat" value="1" <?= (!isset($user['pengingat_harian']) || $user['pengingat_harian'] == 1) ? 'checked' : '' ?> style="width:2.5rem;height:1.2rem;cursor:pointer;">
                        <label class="form-check-label" for="pengingat" style="font-size:0.95rem;font-weight:600;color:var(--text-primary);cursor:pointer;margin-top:2px;">
                            Enable Daily Reminders
                        </label>
                    </div>
                    <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.3rem;">
                        Receive notifications to remind you to work out today.
                    </div>
                    <!-- Status izin notifikasi -->
                    <div id="notif-status" style="margin-top:0.6rem;font-size:0.82rem;font-weight:600;"></div>
                </div>

                <button type="submit" class="btn-gradient w-100" style="border-radius:12px;padding:0.75rem;">
                    Save Preferences
                </button>
            </form>
        </div>

        <!-- Danger Zone -->
        <div class="glass-card" style="border: 1px solid rgba(220, 53, 69, 0.3);">
            <h5 style="font-weight:700;color:#dc3545;margin-bottom:1.5rem;">
                <i class="bi bi-exclamation-octagon-fill"></i> Danger Zone
            </h5>
            <p style="font-size:0.9rem;color:var(--text-secondary);">
                Deleting your account will permanently remove all your activity data, points, workouts, and history. This action cannot be undone.
            </p>
            <button type="button" class="btn-danger-glass w-100" style="padding:0.75rem;border-radius:12px;" onclick="showDeleteModal()">
                Permanently Delete Account
            </button>
        </div>

    </div>
</div>

<!-- Delete Account Modal -->
<div class="fitdaily-modal-overlay" id="deleteAccountModal">
    <div class="fitdaily-modal" style="border:1px solid rgba(220,53,69,0.3);">
        <div class="fitdaily-modal-icon danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h4 class="fitdaily-modal-title" style="color:#dc3545;">Delete Account?</h4>
        <p class="fitdaily-modal-msg">Please type your password to confirm account deletion.</p>
        
        <form action="/settings/delete-account" method="post" id="deleteAccountForm">
            <div class="mb-4 text-start">
                <input type="password" name="password_konfirmasi" class="form-control glass-input" placeholder="Your Password" required>
            </div>
            <div class="fitdaily-modal-actions">
                <button type="button" class="fitdaily-modal-btn cancel" onclick="hideDeleteModal()">
                    <i class="bi bi-x-lg"></i> Cancel
                </button>
                <button type="submit" class="fitdaily-modal-btn confirm danger">
                    <i class="bi bi-trash-fill"></i> Delete Account
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reminder Notification Confirmation Modal -->
<div class="fitdaily-modal-overlay" id="reminderConfirmModal">
    <div class="fitdaily-modal">
        <div class="fitdaily-modal-icon">
            <i class="bi bi-bell-fill"></i>
        </div>
        <h4 class="fitdaily-modal-title">Aktifkan Pengingat Harian?</h4>
        <p class="fitdaily-modal-msg">
            FitDaily akan mengirimkan notifikasi setiap hari untuk mengingatkan kamu berolahraga.<br><br>
            <span style="font-size:0.82rem;color:var(--text-muted);">Browser akan meminta izin notifikasi setelah kamu mengklik <strong>Aktifkan</strong>.</span>
        </p>
        <div class="fitdaily-modal-actions">
            <button type="button" class="fitdaily-modal-btn cancel" onclick="cancelReminderModal()">
                <i class="bi bi-x-lg"></i> Batal
            </button>
            <button type="button" class="fitdaily-modal-btn confirm" onclick="confirmReminderModal()">
                <i class="bi bi-bell-fill"></i> Aktifkan
            </button>
        </div>
    </div>
</div>

<!-- Reminder Disabled Confirmation Modal -->
<div class="fitdaily-modal-overlay" id="reminderOffModal">
    <div class="fitdaily-modal">
        <div class="fitdaily-modal-icon" style="background:rgba(108,117,125,0.15);color:#6c757d;">
            <i class="bi bi-bell-slash-fill"></i>
        </div>
        <h4 class="fitdaily-modal-title">Matikan Pengingat?</h4>
        <p class="fitdaily-modal-msg">Kamu tidak akan menerima notifikasi pengingat olahraga harian lagi.</p>
        <div class="fitdaily-modal-actions">
            <button type="button" class="fitdaily-modal-btn cancel" onclick="cancelReminderOffModal()">
                <i class="bi bi-x-lg"></i> Batal
            </button>
            <button type="button" class="fitdaily-modal-btn confirm" style="background:linear-gradient(135deg,#6c757d,#495057);" onclick="confirmReminderOffModal()">
                <i class="bi bi-bell-slash-fill"></i> Matikan
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // =============================================
    // DELETE ACCOUNT MODAL
    // =============================================
    function showDeleteModal() {
        document.getElementById('deleteAccountModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function hideDeleteModal() {
        document.getElementById('deleteAccountModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    // =============================================
    // FITUR NOTIFIKASI BROWSER (Web Notification API)
    // =============================================
    const toggleReminder = document.getElementById('pengingat');
    const notifStatus    = document.getElementById('notif-status');
    const NOTIF_KEY      = 'fitdaily-reminder-enabled';
    const NOTIF_TIME_KEY = 'fitdaily-reminder-lastshown';

    // --- Modal Helpers ---
    function showReminderModal()    { document.getElementById('reminderConfirmModal').classList.add('active'); document.body.style.overflow = 'hidden'; }
    function hideReminderModal()    { document.getElementById('reminderConfirmModal').classList.remove('active'); document.body.style.overflow = ''; }
    function showReminderOffModal() { document.getElementById('reminderOffModal').classList.add('active'); document.body.style.overflow = 'hidden'; }
    function hideReminderOffModal() { document.getElementById('reminderOffModal').classList.remove('active'); document.body.style.overflow = ''; }

    // Batalkan -> kembalikan toggle ke ON (karena user batal matikan)
    function cancelReminderOffModal() {
        toggleReminder.checked = true;
        hideReminderOffModal();
    }

    // Batalkan -> kembalikan toggle ke OFF (karena user batal nyalakan)
    function cancelReminderModal() {
        toggleReminder.checked = false;
        hideReminderModal();
    }

    // Konfirmasi MATIKAN reminder
    function confirmReminderOffModal() {
        localStorage.setItem(NOTIF_KEY, '0');
        hideReminderOffModal();
        updateNotifStatus();
    }

    // Konfirmasi AKTIFKAN reminder -> baru minta izin browser
    function confirmReminderModal() {
        hideReminderModal();
        if (!('Notification' in window)) {
            showCustomAlert('❌ Browser kamu tidak mendukung notifikasi.');
            toggleReminder.checked = false;
            return;
        }
        Notification.requestPermission().then(function(permission) {
            updateNotifStatus();
            if (permission === 'granted') {
                localStorage.setItem(NOTIF_KEY, '1');
                new Notification('✅ FitDaily Reminder Aktif!', {
                    body : 'Notifikasi pengingat olahraga harian kamu sudah aktif!',
                    icon : '/logo.png',
                    tag  : 'fitdaily-welcome'
                });
                startReminderScheduler();
            } else {
                toggleReminder.checked = false;
                localStorage.setItem(NOTIF_KEY, '0');
                updateNotifStatus();
            }
        });
    }

    // --- Tampilkan status izin notifikasi ---
    function updateNotifStatus() {
        if (!('Notification' in window)) {
            notifStatus.style.color = '#dc3545';
            notifStatus.innerHTML   = '❌ Browser kamu tidak mendukung notifikasi.';
            return;
        }
        if (Notification.permission === 'granted') {
            notifStatus.style.color = '#28a745';
            notifStatus.innerHTML   = '✅ Izin notifikasi sudah diberikan.';
        } else if (Notification.permission === 'denied') {
            notifStatus.style.color = '#dc3545';
            notifStatus.innerHTML   = '❌ Izin ditolak. Ubah izin di pengaturan browser kamu.';
        } else {
            notifStatus.style.color = '#f0ad4e';
            notifStatus.innerHTML   = '⚠️ Izin notifikasi belum diberikan.';
        }
    }

    // --- Kirim notifikasi browser ---
    function sendReminderNotification() {
        if (Notification.permission === 'granted') {
            const notif = new Notification('💪 FitDaily Reminder!', {
                body    : 'Hei! Jangan lupa olahraga hari ini ya. Yuk, mulai latihan sekarang!',
                icon    : '/logo.png',
                badge   : '/logo.png',
                tag     : 'fitdaily-daily-reminder',
                renotify: true
            });
            notif.onclick = function() {
                window.focus();
                window.location.href = '/dashboard';
                notif.close();
            };
            localStorage.setItem(NOTIF_TIME_KEY, Date.now());
        }
    }

    // --- Cek apakah sudah 24 jam ---
    function shouldShowReminder() {
        const last = localStorage.getItem(NOTIF_TIME_KEY);
        if (!last) return true;
        return (Date.now() - parseInt(last)) >= 24 * 60 * 60 * 1000;
    }

    // --- Jadwal pengingat harian ---
    function startReminderScheduler() {
        if (shouldShowReminder()) sendReminderNotification();
        setInterval(function() {
            if (localStorage.getItem(NOTIF_KEY) === '1' && shouldShowReminder()) {
                sendReminderNotification();
            }
        }, 60 * 1000);
    }

    // --- Saat toggle diklik -> tampilkan modal custom dulu ---
    toggleReminder.addEventListener('change', function() {
        if (this.checked) {
            showReminderModal();   // tampilkan modal konfirmasi AKTIFKAN
        } else {
            showReminderOffModal(); // tampilkan modal konfirmasi MATIKAN
        }
    });

    // --- Inisialisasi saat halaman dibuka ---
    updateNotifStatus();
    if (localStorage.getItem(NOTIF_KEY) === '1' && Notification.permission === 'granted') {
        startReminderScheduler();
    }
</script>
<?= $this->endSection() ?>

-- =========================================
-- DATABASE FITDAILY
-- Sistem Jadwal Workout & Pola Hidup Sehat
-- Import file ini di phpMyAdmin XAMPP
-- =========================================

CREATE DATABASE IF NOT EXISTS fitdaily_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fitdaily_db;
SET NAMES utf8mb4;

-- =========================================
-- TABLE USERS
-- =========================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    poin INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- TABLE WORKOUTS
-- =========================================

CREATE TABLE IF NOT EXISTS workouts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_latihan VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    durasi INT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Pending','Selesai') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- =========================================

CREATE TABLE IF NOT EXISTS progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    berat_badan DECIMAL(5,1) NOT NULL,
    target DECIMAL(5,1) NOT NULL,
    catatan TEXT,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Paket workout harian Senin-Minggu
-- =========================================

CREATE TABLE IF NOT EXISTS workout_packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    tingkat ENUM('Mudah','Sedang','Berat','Rekomendasi') DEFAULT 'Sedang',
    durasi_hari INT DEFAULT 30,
    emoji VARCHAR(10) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- TABLE PACKAGE DAYS
-- Detail latihan per hari dalam paket
-- =========================================

CREATE TABLE IF NOT EXISTS package_days (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_id INT NOT NULL,
    hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
    judul VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    durasi_menit INT DEFAULT 45,
    is_rest TINYINT(1) DEFAULT 0,
    FOREIGN KEY (package_id) REFERENCES workout_packages(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- TABLE PACKAGE EXERCISES
-- Detail latihan per hari
-- =========================================

CREATE TABLE IF NOT EXISTS package_exercises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day_id INT NOT NULL,
    nama_latihan VARCHAR(100) NOT NULL,
    sets_reps VARCHAR(50) NOT NULL,
    kategori VARCHAR(50) DEFAULT 'Utama',
    urutan INT DEFAULT 1,
    FOREIGN KEY (day_id) REFERENCES package_days(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- TABLE USER COMMITMENTS
-- User yang komit paket 30 hari
-- =========================================

CREATE TABLE IF NOT EXISTS user_commitments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    status ENUM('Aktif','Selesai','Gagal') DEFAULT 'Aktif',
    hari_selesai INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES workout_packages(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- TABLE COMMITMENT LOGS
-- Log harian check-in
-- =========================================

CREATE TABLE IF NOT EXISTS commitment_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commitment_id INT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Selesai','Skip') DEFAULT 'Selesai',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (commitment_id) REFERENCES user_commitments(id) ON DELETE CASCADE,
    UNIQUE KEY unique_log (commitment_id, tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- SAMPLE USER (password: 123456)
-- =========================================

INSERT INTO users (nama, email, password, poin) VALUES
('Admin FitDaily', 'admin@gmail.com', '$2y$10$6u32DJA1LEgQ1DrvaP8Eku3pYl7SA1E71E7Ga1HWz7gmcwX2nscr6', 0);

-- =========================================
-- PAKET 1: REKOMENDASI — Home Workout
-- =========================================

INSERT INTO workout_packages (nama_paket, deskripsi, tingkat, durasi_hari, emoji) VALUES
('Home Warrior', 'Program latihan rumahan lengkap Senin-Minggu. Fokus pembentukan otot tanpa alat gym. Cocok untuk pemula hingga menengah.', 'Rekomendasi', 30, '🏠');

SET @pkg1 = LAST_INSERT_ID();

-- Senin
INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg1, 'Senin', 'DADA + TRICEPS', 'Fokus otot dada dan triceps untuk upper body yang kuat', 50);
SET @d1 = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d1, 'Push Up', '4x12', 'Utama', 1),
(@d1, 'Wide Push Up', '4x10', 'Utama', 2),
(@d1, 'Incline Push Up', '3x12', 'Utama', 3),
(@d1, 'Diamond Push Up', '3x8', 'Utama', 4),
(@d1, 'Bench Dips (pakai kursi)', '3x10', 'Utama', 5),
(@d1, 'Plank', '1 menit x3', 'Abs', 6);

-- Selasa
INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg1, 'Selasa', 'PUNGGUNG + BAHU', 'Melatih punggung dan bahu untuk postur sempurna', 50);
SET @d2 = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d2, 'Superman Hold', '30 detik x4', 'Utama', 1),
(@d2, 'Reverse Snow Angel', '15x3', 'Utama', 2),
(@d2, 'Pike Push Up', '4x10', 'Utama', 3),
(@d2, 'Shoulder Tap', '20x3', 'Utama', 4),
(@d2, 'Towel Row', '4x10', 'Utama', 5),
(@d2, 'Leg Raise', '15x3', 'Abs', 6);

-- Rabu
INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg1, 'Rabu', 'CARDIO + ABS 🏃', 'Fokus bakar lemak supaya abs keluar. Jogging 20-40 menit.', 60);
SET @d3 = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d3, 'Jogging', '20-40 menit', 'Cardio', 1),
(@d3, 'Crunch', '25x4', 'Abs', 2),
(@d3, 'Leg Raise', '15x4', 'Abs', 3),
(@d3, 'Russian Twist', '20x4', 'Abs', 4),
(@d3, 'Plank', '1 menit x4', 'Abs', 5);

-- Kamis
INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg1, 'Kamis', 'DADA + FULL BODY', 'Kombinasi dada dan full body untuk kekuatan menyeluruh', 55);
SET @d4 = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d4, 'Push Up', '4x15', 'Utama', 1),
(@d4, 'Decline Push Up', '4x10', 'Utama', 2),
(@d4, 'Squat', '4x20', 'Utama', 3),
(@d4, 'Lunges', '3x15', 'Utama', 4),
(@d4, 'Burpees', '10x4', 'Utama', 5);

-- Jumat
INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg1, 'Jumat', 'BAHU + CORE', 'Membentuk bahu lebar dan core kuat', 50);
SET @d5 = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d5, 'Pike Push Up', '4x12', 'Utama', 1),
(@d5, 'Diamond Push Up', '3x10', 'Utama', 2),
(@d5, 'Plank Shoulder Tap', '20x3', 'Utama', 3),
(@d5, 'Mountain Climber', '30 detik x4', 'Utama', 4),
(@d5, 'Bicycle Crunch', '20x4', 'Abs', 5),
(@d5, 'Leg Raise', '15x4', 'Abs', 6);

-- Sabtu
INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg1, 'Sabtu', 'CARDIO DAY 🔥', 'Jogging santai 30-45 menit atau sprint interval. Stretching + plank ringan.', 45);
SET @d6 = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d6, 'Jogging Santai / Sprint Interval', '30-45 menit', 'Cardio', 1),
(@d6, 'Stretching', '10 menit', 'Recovery', 2),
(@d6, 'Plank Ringan', '30 detik x3', 'Abs', 3);

-- Minggu
INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit, is_rest) VALUES
(@pkg1, 'Minggu', 'REST DAY 😴', 'Istirahat total. Biarkan otot recovery. Boleh jalan santai atau stretching ringan.', 0, 1);

-- =========================================
-- PAKET 2: MUDAH — Beginner Starter
-- =========================================

INSERT INTO workout_packages (nama_paket, deskripsi, tingkat, durasi_hari, emoji) VALUES
('Beginner Starter', 'Paket ringan untuk pemula yang baru mulai berolahraga. Gerakan simple, durasi pendek, cocok membangun kebiasaan.', 'Mudah', 30, '🌱');

SET @pkg2 = LAST_INSERT_ID();

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg2, 'Senin', 'Upper Body Ringan', 'Latihan ringan untuk otot atas', 25);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Wall Push Up', '3x10', 'Utama', 1),
(@d, 'Knee Push Up', '3x8', 'Utama', 2),
(@d, 'Arm Circles', '30 detik x3', 'Utama', 3),
(@d, 'Plank (Lutut)', '20 detik x3', 'Abs', 4);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg2, 'Selasa', 'Lower Body Ringan', 'Latihan kaki dasar', 25);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Bodyweight Squat', '3x12', 'Utama', 1),
(@d, 'Calf Raise', '3x15', 'Utama', 2),
(@d, 'Glute Bridge', '3x12', 'Utama', 3),
(@d, 'Wall Sit', '20 detik x3', 'Utama', 4);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg2, 'Rabu', 'Cardio Ringan', 'Jalan cepat atau jogging ringan', 20);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Jalan Cepat / Jogging Ringan', '15-20 menit', 'Cardio', 1),
(@d, 'Stretching', '5 menit', 'Recovery', 2);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg2, 'Kamis', 'Core Dasar', 'Latihan perut untuk pemula', 20);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Crunch', '3x10', 'Abs', 1),
(@d, 'Leg Raise (Lutut Tekuk)', '3x8', 'Abs', 2),
(@d, 'Plank (Lutut)', '20 detik x3', 'Abs', 3),
(@d, 'Dead Bug', '3x8', 'Abs', 4);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg2, 'Jumat', 'Full Body Ringan', 'Latihan seluruh tubuh', 25);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Knee Push Up', '3x8', 'Utama', 1),
(@d, 'Squat', '3x10', 'Utama', 2),
(@d, 'Superman', '3x8', 'Utama', 3),
(@d, 'Plank', '20 detik x2', 'Abs', 4);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg2, 'Sabtu', 'Stretching & Yoga', 'Recovery aktif', 20);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Stretching Full Body', '10 menit', 'Recovery', 1),
(@d, 'Child Pose', '1 menit x3', 'Recovery', 2),
(@d, 'Cat-Cow Stretch', '10x3', 'Recovery', 3);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit, is_rest) VALUES
(@pkg2, 'Minggu', 'REST DAY 😴', 'Istirahat total.', 0, 1);

-- =========================================
-- PAKET 3: BERAT — Beast Mode
-- =========================================

INSERT INTO workout_packages (nama_paket, deskripsi, tingkat, durasi_hari, emoji) VALUES
('Beast Mode', 'Program intensif untuk yang sudah terbiasa olahraga. Volume tinggi, tantangan berat, hasil maksimal.', 'Berat', 30, '🔥');

SET @pkg3 = LAST_INSERT_ID();

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg3, 'Senin', 'CHEST DESTROYER', 'Push day intensif', 60);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Push Up', '5x20', 'Utama', 1),
(@d, 'Wide Push Up', '5x15', 'Utama', 2),
(@d, 'Diamond Push Up', '4x12', 'Utama', 3),
(@d, 'Decline Push Up', '4x15', 'Utama', 4),
(@d, 'Archer Push Up', '3x8', 'Utama', 5),
(@d, 'Dips (Kursi)', '4x12', 'Utama', 6),
(@d, 'Plank', '1.5 menit x3', 'Abs', 7);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg3, 'Selasa', 'BACK & SHOULDERS BURN', 'Punggung dan bahu superset', 60);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Pike Push Up', '5x12', 'Utama', 1),
(@d, 'Superman Hold', '45 detik x5', 'Utama', 2),
(@d, 'Towel Row', '5x12', 'Utama', 3),
(@d, 'Handstand Wall Hold', '30 detik x4', 'Utama', 4),
(@d, 'Reverse Snow Angel', '20x4', 'Utama', 5),
(@d, 'Plank Shoulder Tap', '30x3', 'Abs', 6);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg3, 'Rabu', 'HIIT CARDIO BLAST', 'High Intensity Interval Training', 50);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Burpees', '15x5', 'HIIT', 1),
(@d, 'Mountain Climber', '45 detik x5', 'HIIT', 2),
(@d, 'Jump Squat', '20x4', 'HIIT', 3),
(@d, 'High Knees', '45 detik x4', 'HIIT', 4),
(@d, 'Crunch', '30x4', 'Abs', 5),
(@d, 'Russian Twist', '30x4', 'Abs', 6),
(@d, 'Plank', '2 menit x3', 'Abs', 7);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg3, 'Kamis', 'LEG DAY EXTREME', 'Kaki dan glutes killer', 60);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Squat', '5x25', 'Utama', 1),
(@d, 'Jump Squat', '4x15', 'Utama', 2),
(@d, 'Lunges', '4x20', 'Utama', 3),
(@d, 'Bulgarian Split Squat', '3x12', 'Utama', 4),
(@d, 'Calf Raise', '5x25', 'Utama', 5),
(@d, 'Wall Sit', '1 menit x4', 'Utama', 6);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg3, 'Jumat', 'FULL BODY WARFARE', 'Total body superset', 65);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Burpees', '12x5', 'Utama', 1),
(@d, 'Push Up', '5x15', 'Utama', 2),
(@d, 'Squat', '5x20', 'Utama', 3),
(@d, 'Pike Push Up', '4x10', 'Utama', 4),
(@d, 'Mountain Climber', '40 detik x4', 'Utama', 5),
(@d, 'Plank', '2 menit x3', 'Abs', 6);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg3, 'Sabtu', 'ENDURANCE RUN', 'Cardio jarak jauh', 60);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Lari / Sprint Interval', '40-60 menit', 'Cardio', 1),
(@d, 'Plank', '1 menit x3', 'Abs', 2),
(@d, 'Stretching', '10 menit', 'Recovery', 3);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit, is_rest) VALUES
(@pkg3, 'Minggu', 'REST & RECOVER 😴', 'Recovery total. Foam rolling, stretching ringan.', 0, 1);

-- =========================================
-- PAKET 4: SEDANG — Fit Builder
-- =========================================

INSERT INTO workout_packages (nama_paket, deskripsi, tingkat, durasi_hari, emoji) VALUES
('Fit Builder', 'Program menengah yang seimbang antara kekuatan dan cardio. Ideal untuk membentuk tubuh ideal.', 'Sedang', 30, '⚡');

SET @pkg4 = LAST_INSERT_ID();

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg4, 'Senin', 'PUSH DAY', 'Dada, bahu, triceps', 40);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Push Up', '4x15', 'Utama', 1),
(@d, 'Wide Push Up', '3x12', 'Utama', 2),
(@d, 'Pike Push Up', '3x10', 'Utama', 3),
(@d, 'Diamond Push Up', '3x10', 'Utama', 4),
(@d, 'Plank', '1 menit x3', 'Abs', 5);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg4, 'Selasa', 'PULL DAY', 'Punggung dan biceps', 40);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Towel Row', '4x12', 'Utama', 1),
(@d, 'Superman Hold', '30 detik x4', 'Utama', 2),
(@d, 'Reverse Snow Angel', '15x3', 'Utama', 3),
(@d, 'Doorframe Row', '3x10', 'Utama', 4),
(@d, 'Leg Raise', '15x3', 'Abs', 5);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg4, 'Rabu', 'CARDIO + ABS', 'Bakar lemak dan bentuk perut', 40);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Jogging', '20-30 menit', 'Cardio', 1),
(@d, 'Crunch', '20x3', 'Abs', 2),
(@d, 'Russian Twist', '15x3', 'Abs', 3),
(@d, 'Plank', '1 menit x3', 'Abs', 4);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg4, 'Kamis', 'LEG DAY', 'Kaki dan glutes', 40);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Squat', '4x15', 'Utama', 1),
(@d, 'Lunges', '3x12', 'Utama', 2),
(@d, 'Glute Bridge', '3x15', 'Utama', 3),
(@d, 'Calf Raise', '4x20', 'Utama', 4),
(@d, 'Wall Sit', '30 detik x3', 'Utama', 5);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg4, 'Jumat', 'FULL BODY', 'Latihan menyeluruh', 45);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Push Up', '4x12', 'Utama', 1),
(@d, 'Squat', '4x15', 'Utama', 2),
(@d, 'Pike Push Up', '3x10', 'Utama', 3),
(@d, 'Burpees', '8x3', 'Utama', 4),
(@d, 'Plank', '1 menit x3', 'Abs', 5);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit) VALUES
(@pkg4, 'Sabtu', 'ACTIVE RECOVERY', 'Cardio ringan dan stretching', 30);
SET @d = LAST_INSERT_ID();
INSERT INTO package_exercises (day_id, nama_latihan, sets_reps, kategori, urutan) VALUES
(@d, 'Jalan Santai / Jogging Ringan', '20-30 menit', 'Cardio', 1),
(@d, 'Stretching Full Body', '10 menit', 'Recovery', 2);

INSERT INTO package_days (package_id, hari, judul, deskripsi, durasi_menit, is_rest) VALUES
(@pkg4, 'Minggu', 'REST DAY 😴', 'Istirahat total.', 0, 1);
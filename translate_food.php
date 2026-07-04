<?php
$pdo = new PDO('mysql:host=localhost;dbname=fitdaily_db', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Translate Food Logs
$pdo->exec("UPDATE food_logs SET nama_makanan = 'Grilled Chicken Breast' WHERE nama_makanan = 'Dada Ayam Panggang'");
$pdo->exec("UPDATE food_logs SET nama_makanan = 'Boiled Egg' WHERE nama_makanan = 'Telur Rebus'");
$pdo->exec("UPDATE food_logs SET nama_makanan = 'Grilled Tempeh' WHERE nama_makanan = 'Tempe Panggang'");
$pdo->exec("UPDATE food_logs SET nama_makanan = 'Grilled Salmon' WHERE nama_makanan = 'Ikan Salmon Panggang'");
$pdo->exec("UPDATE food_logs SET nama_makanan = 'Greek Yogurt' WHERE nama_makanan = 'Greek Yogurt'");
$pdo->exec("UPDATE food_logs SET nama_makanan = 'Lean Beef' WHERE nama_makanan = 'Daging Sapi Tanpa Lemak'");
$pdo->exec("UPDATE food_logs SET nama_makanan = 'Steamed Tofu' WHERE nama_makanan = 'Tahu Kukus'");
$pdo->exec("UPDATE food_logs SET nama_makanan = 'Whey Protein Shake' WHERE nama_makanan = 'Whey Protein Shake'");

echo "Done translating food logs.";

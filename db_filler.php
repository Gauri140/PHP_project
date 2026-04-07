<?php
require_once 'config/db.php';

$brands = ['paypal', 'amazon', 'bankofamerica', 'chase', 'netflix', 'apple', 'microsoft'];
$tlds = ['.xyz', '.info', '.biz', '.top', '.online', '.ru', '.tk'];
$status = ['Phishing', 'Malware', 'Suspicious'];

echo "Starting generation of 1000 records...<br>";

for ($i = 1; $i <= 1000; $i++) {
    $category = $status[array_rand($status)];
    $domain = $brands[array_rand($brands)] . "-security-check-" . $i . $tlds[array_rand($tlds)];
    $score = ($category == 'Phishing' || $category == 'Malware') ? rand(80, 100) : rand(40, 75);
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO urls (domain, category, risk_score, source) VALUES (?, ?, ?, 'System Gen')");
    $stmt->execute([$domain, $category, $score]);
}

echo "Success! 1,000 threat intelligence records inserted into database.";
?>
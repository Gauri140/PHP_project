<?php
require_once 'config/db.php';
require_once 'includes/scanner_logic.php';

if($_POST['url']){
    $url = $_POST['url'];
    $data = analyzeReputation($url, $pdo);

    // Save scan to history
    $log = $pdo->prepare("INSERT INTO scan_logs (scanned_url, result_category, risk_score) VALUES (?, ?, ?)");
    $log->execute([$url, $data['category'], $data['score']]);

    echo json_encode($data);
}
?>
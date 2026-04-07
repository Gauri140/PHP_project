<?php
function analyzeReputation($target, $pdo) {
    $score = 0;
    $reasons = [];
    $parsed = parse_url($target);
    $domain = isset($parsed['host']) ? $parsed['host'] : $target;

    // Rule 1: Match Database
    $stmt = $pdo->prepare("SELECT * FROM urls WHERE domain = ?");
    $stmt->execute([$domain]);
    $known = $stmt->fetch();

    if ($known) {
        return [
            'category' => $known['category'],
            'score'    => $known['risk_score'],
            'engine'   => 'Database Lookup (Intelligence Match)',
            'reasons'  => ['Verified record found in blacklist/whitelist.']
        ];
    }

    // Rule 2: SSL/HTTPS Detection
    if (!str_starts_with($target, 'https')) {
        $score += 35;
        $reasons[] = "Unsecured Protocol (HTTP)";
    }

    // Rule 3: Suspicious Keywords
    $keys = ['login', 'verify', 'update', 'banking', 'secure-gift', 'free', 'account'];
    foreach($keys as $k) {
        if(str_contains(strtolower($target), $k)) {
            $score += 15;
            $reasons[] = "Trigger Keyword: $k";
        }
    }

    // Rule 4: Domain Format (IP Address)
    if(preg_match('/\d{1,3}\.\d{1,3}/', $domain)) {
        $score += 45;
        $reasons[] = "IP-based Identity (Common in malware)";
    }

    // Determine Result
    $category = 'Safe';
    if ($score >= 70) $category = 'Phishing';
    elseif ($score >= 35) $category = 'Suspicious';

    return [
        'category' => $category,
        'score'    => min($score, 100),
        'engine'   => 'Heuristic Analysis Algorithm',
        'reasons'  => count($reasons) > 0 ? $reasons : ['No immediate threat detected.']
    ];
}
?>
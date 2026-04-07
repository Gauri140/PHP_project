<?php 
// Notice the ../ before config. This tells PHP to go up one folder level.
require_once '../config/db.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>CyberShield | Monitoring Dashboard</title>
    <!-- We also need ../ for the CSS to work -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="padding:40px;">

    <div class="container">
        <h1 style="color:var(--neon-blue); border-bottom: 2px solid var(--accent-purple); padding-bottom:10px;">
            <i class="fas fa-terminal"></i> SECURITY MONITORING CONSOLE
        </h1>
        
        <!-- STAT CARDS -->
        <div style="display: flex; gap: 20px; margin-bottom: 30px;">
            <div class="card" style="flex:1; text-align:center;">
                <h2 style="color:var(--neon-blue);"><?php echo $pdo->query("SELECT count(*) FROM urls")->fetchColumn(); ?></h2>
                <p>Website Intel Records</p>
            </div>
            <div class="card" style="flex:1; text-align:center;">
                <h2 style="color:var(--safe);"><?php echo $pdo->query("SELECT count(*) FROM scan_logs")->fetchColumn(); ?></h2>
                <p>Total URL Scans</p>
            </div>
        </div>

        <!-- LOG TABLE -->
        <div class="card">
            <h3>Detailed Scan History</h3>
            <table border="1" width="100%" class="log-table">
                <thead>
                    <tr style="color:var(--neon-blue); background: #161b22;">
                        <th>Scanned URL</th><th>Result</th><th>Score</th><th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $logs = $pdo->query("SELECT * FROM scan_logs ORDER BY id DESC LIMIT 50");
                    foreach($logs as $log) {
                        $color = ($log['result_category'] == 'Safe') ? 'var(--safe)' : 'var(--danger)';
                        echo "<tr>
                            <td>".htmlspecialchars($log['scanned_url'])."</td>
                            <td style='color:$color'>{$log['result_category']}</td>
                            <td>{$log['risk_score']}/100</td>
                            <td><small>{$log['scanned_at']}</small></td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <br>
        <a href="../index.php" class="btn-cyber" style="text-decoration:none;">
             <i class="fas fa-arrow-left"></i> BACK TO SCANNER
        </a>
    </div>

</body>
</html>
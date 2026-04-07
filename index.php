<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CYBER-SHIELD | AI URL Defense</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-user-shield"></i> CYBER<span style="color:#fff;">SHIELD</span>
        </div>
        <div class="nav-links">
            <!-- FIXED LINK: No 'admin/' folder needed -->
            <a href="dashboard.php" class="admin-link"><i class="fas fa-lock"></i> ADMIN ACCESS</a>
        </div>
    </nav>

    <div class="container">
        <!-- MAIN SCANNER BOX -->
        <section class="scanner-box">
            <h1 class="glow-text">ADVANCED URL ANALYSIS ENGINE</h1>
            <p>Scanning 1,000+ threat signatures in real-time using Rule-Based & Heuristic Logic.</p>
            
            <div class="input-group">
                <input type="text" id="urlInput" class="cyber-input" placeholder="Enter website URL (e.g. https://paypal-security-check-10.xyz)...">
                <button id="scanBtn" class="btn-cyber">INITIALIZE SCAN</button>
            </div>

            <!-- ANIMATED LOADING BAR -->
            <div class="progress-container">
                <div class="progress-bar"></div>
            </div>

            <!-- DYNAMIC RESULTS AREA -->
            <div id="resultsArea"></div>
        </section>

        <!-- CYBERSECURITY AWARENESS SECTION -->
        <div class="awareness-grid">
            <div class="card">
                <h3><i class="fas fa-fish" style="color:var(--neon-blue);"></i> Identify Phishing</h3>
                <p>Check the domain spelling carefully. Attackers often use <code>googIe.com</code> (with a capital I) instead of <code>google.com</code>.</p>
            </div>
            <div class="card">
                <h3><i class="fas fa-shield-virus" style="color:var(--danger);"></i> Malware Tactics</h3>
                <p>Avoid URLs that automatically download files or use "shorteners" like bit.ly from unknown email senders.</p>
            </div>
            <div class="card">
                <h3><i class="fas fa-lock" style="color:var(--safe);"></i> Best Practices</h3>
                <p>Always ensure a URL begins with <b>HTTPS</b>. Look for the padlock icon in your address bar before typing passwords.</p>
            </div>
        </div>

        <!-- RECENT ACTIVITY LOGS -->
        <div class="card history-section">
            <h3><i class="fas fa-history"></i> Global Threat Feed (Live Logs)</h3>
            <table width="100%" class="log-table">
                <thead>
                    <tr>
                        <th>Detected Domain</th>
                        <th>Risk Verdict</th>
                        <th>Score</th>
                        <th>Detected At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        // Fetching latest 5 logs from database
                        try {
                            $stmt = $pdo->query("SELECT * FROM scan_logs ORDER BY id DESC LIMIT 5");
                            while ($row = $stmt->fetch()) {
                                $colorClass = $row['result_category'] == 'Safe' ? 'safe' : ($row['result_category'] == 'Suspicious' ? 'warn' : 'danger');
                                echo "<tr>
                                    <td>".htmlspecialchars($row['scanned_url'])."</td>
                                    <td class='$colorClass'>{$row['result_category']}</td>
                                    <td>{$row['risk_score']}/100</td>
                                    <td><small>{$row['scanned_at']}</small></td>
                                </tr>";
                            }
                        } catch(Exception $e) { echo "<tr><td colspan='4'>Logs currently offline.</td></tr>"; }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
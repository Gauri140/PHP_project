CREATE DATABASE IF NOT EXISTS cyber_detect;
USE cyber_detect;

-- Records of known websites (The 1000+ dataset)
CREATE TABLE IF NOT EXISTS urls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    domain VARCHAR(255) UNIQUE NOT NULL,
    category ENUM('Safe', 'Suspicious', 'Phishing', 'Malware') DEFAULT 'Safe',
    risk_score INT DEFAULT 0,
    source VARCHAR(100),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Real-time logs of every user scan
CREATE TABLE IF NOT EXISTS scan_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    scanned_url TEXT NOT NULL,
    result_category VARCHAR(50),
    risk_score INT,
    scanned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert dummy data to start
INSERT INTO urls (domain, category, risk_score, source) VALUES 
('google.com', 'Safe', 0, 'Whitelisted'),
('paypal-login-security.net', 'Phishing', 98, 'Manual Research');
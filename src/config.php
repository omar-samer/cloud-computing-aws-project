<?php
/**
 * Database & S3 Configuration
 * Amazon RDS MySQL (dbz) & Amazon S3 (mybucsyom) in eu-north-1 (Stockholm)
 */

$db_host = getenv('DB_HOST') ?: 'dbz.xxxxxxxxxxxx.eu-north-1.rds.amazonaws.com';
$db_user = getenv('DB_USER') ?: 'admin';
$db_pass = getenv('DB_PASS') ?: 'CHANGE_ME_RDS_PASSWORD';
$db_name = getenv('DB_NAME') ?: 'university_db';

// Amazon S3 Static Asset URL (falls back to local style.css if S3_CSS_URL is not set)
$s3_css_url = getenv('S3_CSS_URL') ?: 'https://mybucsyom.s3.eu-north-1.amazonaws.com/style.css';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("<div class='error'>Database connection failed: " . htmlspecialchars($conn->connect_error) . "</div>");
}

$conn->set_charset("utf8mb4");
?>

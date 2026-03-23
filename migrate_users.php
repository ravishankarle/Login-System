<?php
// migrate_users.php — Run ONCE, then DELETE
include 'db.php';

$queries = [
    "CREATE TABLE IF NOT EXISTS users (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        name        VARCHAR(100) NOT NULL,
        email       VARCHAR(100) NOT NULL UNIQUE,
        password    VARCHAR(255) NOT NULL,
        role        ENUM('admin','user') DEFAULT 'user',
        created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    // Default admin — email: admin@keshri.com | password: Admin@123
    "INSERT IGNORE INTO users (name, email, password, role)
     VALUES ('Admin', 'admin@keshri.com',
             '" . password_hash('Admin@123', PASSWORD_DEFAULT) . "', 'admin')"
];

echo "<h2 style='font-family:Arial'>🔧 Users Table Migration</h2><ul style='font-family:Arial'>";
foreach ($queries as $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "<li style='color:green;margin:8px 0'>✅ " . substr(htmlspecialchars($sql), 0, 80) . "…</li>";
    } else {
        echo "<li style='color:red;margin:8px 0'>❌ " . mysqli_error($conn) . "</li>";
    }
}
echo "</ul>";
echo "<div style='font-family:Arial;margin-top:20px;padding:16px;background:#e8f4fd;border-radius:8px'>";
echo "<b>✅ Done!</b><br><br>";
echo "Default Admin Login:<br>";
echo "📧 Email: <b>admin@keshri.com</b><br>";
echo "🔑 Password: <b>Admin@123</b><br><br>";
echo "<span style='color:red'>⚠️ DELETE this file after running!</span><br><br>";
echo "<a href='login.php' style='background:#0a58ca;color:#fff;padding:10px 20px;border-radius:7px;text-decoration:none;font-weight:bold'>→ Go to Login</a>";
echo "</div>";
?>
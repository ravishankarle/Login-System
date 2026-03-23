<?php
// ============================================
// db.php
// Location: D:\xampp\htdocs\claude\db.php
// ============================================

$host     = "localhost";
$user     = "root";
$password = "";            // XAMPP mein default empty hota hai
$database = "medicine_db"; // Apna database naam

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("
    <div style='font-family:Arial;padding:30px;max-width:600px;margin:40px auto;
                background:#fff0f0;border:2px solid #dc3545;border-radius:12px;'>
        <h2 style='color:#dc3545'>❌ Database Connection Failed</h2>
        <p><b>Error:</b> " . mysqli_connect_error() . "</p>
        <hr>
        <p><b>Fix karo:</b></p>
        <ol>
            <li>XAMPP Control Panel → MySQL <b>Start</b> karo (green hona chahiye)</li>
            <li><a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a> open karo</li>
            <li>New database banao: <b>medicine_db</b></li>
            <li>Ya neeche wala database naam apna sahi naam daalo</li>
        </ol>
    </div>");
}

mysqli_set_charset($conn, "utf8");
?>
<?php
$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->query("CREATE DATABASE IF NOT EXISTS ann_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "Database 'ann_db' created successfully!";
$conn->close();

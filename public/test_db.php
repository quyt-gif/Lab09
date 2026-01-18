<?php
require_once '../app/core/Database.php';

try {
    $db = Database::getInstance();
    $stmt = $db->query("SELECT COUNT(*) AS total FROM students");
    $row = $stmt->fetch();
    echo "Kết nối OK. Tổng SV: " . $row['total'];
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}

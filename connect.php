<?php
$db_host = 'sql309.infinityfree.com';
$db_port = 3306;
$db_user = 'if0_43693432';
$db_pass = 'NguyenTrong2005';
$db_name = 'if0_43693432_bookstore';
$db_charset = 'utf8mb4';

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);

if ($conn->connect_error) {
    http_response_code(500);
    die('Lỗi kết nối cơ sở dữ liệu MySQL: ' . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8'));
}

if (!$conn->set_charset($db_charset)) {
    http_response_code(500);
    die('Lỗi thiết lập charset utf8mb4: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

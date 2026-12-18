<?php
mysqli_report(MYSQLI_REPORT_OFF);
$c = require __DIR__ . '/config.php';
$conn = @mysqli_connect($c['host'], $c['user'], $c['pass'], $c['name']);
if (!$conn) {
    die('Chua ket noi duoc database: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

// Lan dau chay: tu tao bang user va du lieu mau
$check = mysqli_query($conn, "SHOW TABLES LIKE 'user'");
if ($check && mysqli_num_rows($check) == 0) {
    mysqli_multi_query($conn, file_get_contents(__DIR__ . '/db/init.sql'));
    while (mysqli_more_results($conn) && mysqli_next_result($conn)) {
    }
}

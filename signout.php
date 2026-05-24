<?php
session_start();
session_destroy(); //Huy toan bo du lieu phien lam viec
header("Location: signin.php"); // Quay ve trang dang nhap
exit();
?>

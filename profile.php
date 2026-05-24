<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit(); }

// Lấy username từ URL
$target = isset($_GET['owner']) ? $_GET['owner'] : $_SESSION['username'];

// LỖ HỔNG: Nối thẳng biến $target vào câu lệnh
$sql = "SELECT username, fullname, description FROM account WHERE username = '$target'";
$stmt = $pdo->query($sql);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$profile) { die("User not found!"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Profile - <?php echo htmlspecialchars($profile['username']); ?></title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
        <h2>User Profile</h2>
        <div style="background: #f7f8fa; padding: 30px; border-radius: 12px; text-align: center;">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($profile['fullname']); ?>&size=128&background=random&color=fff&rounded=true&length=1" 
                 alt="Avatar" style="width: 120px; border: 4px solid #1877f2; border-radius: 50%; padding: 5px; background: white;">
            
            <h3 style="margin-top: 15px;"><?php echo htmlspecialchars($profile['fullname']); ?></h3>
            <p style="color: #65676b;">@<?php echo htmlspecialchars($profile['username']); ?></p>
            
            <hr style="border: 0; border-top: 1px solid #ddd; margin: 25px 0;">
            
            <div style="text-align: left;">
                <p><strong style="font-size: 1.2em; color: #1c1e21;">About me:</strong></p>
                <div style="font-style: italic; background: white; padding: 20px; border-radius: 6px; border: 1px solid #eee; margin-top: 10px;">
                    <?php echo nl2br($profile['description'] ?: "No description provided."); ?>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>

<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit(); }

$stmt = $pdo->prepare("SELECT fullname FROM account WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$me = $stmt->fetch();

$stmt2 = $pdo->prepare("SELECT username, fullname FROM account WHERE id != ?");
$stmt2->execute([$_SESSION['user_id']]);
$others = $stmt2->fetchAll();

$count_stmt = $pdo->query("SELECT COUNT(*) FROM account");
$total_users = $count_stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Home - SocialNet</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($me['fullname']); ?>!</h1>
        
        <div style="background: #e7f3ff; color: #1877f2; padding: 15px; border-radius: 8px; margin: 20px 0; border: 1px solid #d1e7ff;">
            🌐 <strong>SocialNet</strong> currently has <strong><?php echo $total_users; ?></strong> users!
        </div>

        <hr style="border: 0; border-top: 1px solid #ddd; margin: 20px 0;">
        <h3>Other Users</h3>
        <?php foreach ($others as $user): ?>
            <div class="user-card">
                <div>
                    <strong><?php echo htmlspecialchars($user['fullname']); ?></strong><br>
                    <small>@<?php echo htmlspecialchars($user['username']); ?></small>
                </div>
                <a href="profile.php?owner=<?php echo urlencode($user['username']); ?>" class="btn" style="font-size: 14px;">View Profile</a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>

<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['user_id'])) { header("Location: signin.php"); exit(); }

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE account SET description = ? WHERE id = ?");
    if ($stmt->execute([$_POST['description'], $_SESSION['user_id']])) {
        $msg = "Profile updated successfully!";
    }
}
$stmt = $pdo->prepare("SELECT description FROM account WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Settings - SocialNet</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
        <h2>Edit Profile</h2>
        <?php if($msg) echo "<p style='color: #28a745; font-weight: bold;'>$msg</p>"; ?>
        <form method="POST">
            <label><strong>About me:</strong></label>
            <textarea name="description" rows="5" placeholder="Tell us something about yourself..."><?php echo htmlspecialchars($user['description']); ?></textarea>
            <button type="submit" class="btn">Save Changes</button>
        </form>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>

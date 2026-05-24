<?php
session_start();
require_once '../db.php';
$err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // LỖ HỔNG: Bỏ prepare(), chuyển sang nối chuỗi trực tiếp
    $sql = "SELECT id, username, fullname, password, description FROM account WHERE username = '$username'";
    $stmt = $pdo->query($sql);
    
    if ($stmt) {
        $acc = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($acc && password_verify($password, $acc['password'])) {
            $_SESSION['user_id'] = $acc['id'];
            $_SESSION['username'] = $acc['username'];
            header("Location: index.php"); 
            exit();
        } else { 
            $err = "Invalid username or password!"; 
        }
    } else {
        $err = "SQL Error!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Sign In - SocialNet</title>
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 100px; text-align: center;">
        <h1 style="color: #1877f2; font-size: 3rem; margin-bottom: 10px;">SocialNet</h1>
        <p style="color: #65676b; margin-bottom: 20px;">Connect with friends and the world.</p>
        
        <?php if($err) echo "<p style='color: #f02849; font-weight: bold;'>$err</p>"; ?>
        
        <form method="POST" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn" style="width: 100%; font-size: 1.2rem; font-weight: bold;">Login</button>
            
            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ddd;">
            
            <p style="margin-bottom: 10px;">Don't have an account?</p>
            <a href="../admin/newuser.php" class="btn" style="background-color: #42b72a; width: 80%; text-decoration: none;">Create New Account</a>
        </form>
    </div>
</body>
</html>

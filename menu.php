<?php $current = basename($_SERVER['PHP_SELF']); ?>
<nav>
    <a href="index.php" style="<?php echo $current == 'index.php' ? 'color: white; border-bottom: 2px solid #1877f2;' : ''; ?>">Home</a>
    <a href="setting.php" style="<?php echo $current == 'setting.php' ? 'color: white; border-bottom: 2px solid #1877f2;' : ''; ?>">Settings</a>
    <a href="profile.php" style="<?php echo $current == 'profile.php' ? 'color: white; border-bottom: 2px solid #1877f2;' : ''; ?>">Profile</a>
    <a href="about.php" style="<?php echo $current == 'about.php' ? 'color: white; border-bottom: 2px solid #1877f2;' : ''; ?>">About</a>
    <a href="signout.php" style="color: #ff4d4d; font-weight: bold; margin-left: 15px;">Sign Out</a>
</nav>

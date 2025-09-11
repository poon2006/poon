<?php
// welcome.php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>欢迎</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .welcome { background: #f0f0f0; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="welcome">
        <h1>欢迎, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
        <p>您已成功登录。</p>
        <a href="login.php?logout=1">退出登录</a>
    </div>
</body>
</html>
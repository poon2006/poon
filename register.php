<?php
// register.php
$reg_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 这里添加注册逻辑
    // 暂时重定向回登录页
    header('Location: login.php?reg_success=1');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>注册</title>
    <style>
        /* 使用与 login.php 相同的样式 */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { background-color: white; border-radius: 10px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; text-align: center; }
        .header h2 { color: white; font-weight: 600; margin: 0; }
        .form-container { padding: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #333; }
        .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        .btn { display: block; width: 100%; padding: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>注册</h2>
        </div>
        <div class="form-container">
            <form method="post" action="register.php">
                <div class="form-group">
                    <label>用户名:</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>密码:</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>确认密码:</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn">注册</button>
                <a href="login.php" class="btn" style="background: white; color: #667eea; border: 2px solid #667eea; margin-top: 10px; text-align: center; display: block; text-decoration: none;">返回登录</a>
            </form>
        </div>
    </div>
</body>
</html>
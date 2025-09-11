<?php
// 初始化变量
$error = '';
$reg_error = '';
$reg_success = '';

// 检查是否有注册成功消息传递
if (isset($_GET['reg_success'])) {
    $reg_success = "注册成功，请登录";
}

// 处理登录表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 这里应该连接数据库并验证用户
    // 以下是示例代码，需要根据实际情况修改
    
    /*
    // 示例数据库验证代码
    $conn = new mysqli("localhost", "username", "password", "database");
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    $result = $conn->query("SELECT * FROM users WHERE username = '$username'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // 登录成功
            session_start();
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "密码错误";
        }
    } else {
        $error = "用户不存在";
    }
    */
    
    // 临时演示代码 - 实际使用时请删除
    if ($_POST['username'] === 'admin' && $_POST['password'] === 'admin') {
        session_start();
        $_SESSION['user'] = $_POST['username'];
        header('Location: welcome.php');
        exit();
    } else {
        $error = "用户名或密码错误（演示账号: admin/admin）";
    }
}
?>
<!DOCTYPE html>
<html>
<!-- 其余代码保持不变 -->

<?php

    session_start();
    if (!isset($_COOKIE['login_attempts'])) {
        setcookie('login_attempts', '0', time() + 15);
        $attempts = 0;
    } else {
        $attempts = intval($_COOKIE['login_attempts']);
    }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($attempts >= 3) {
        echo "<!DOCTYPE html>
        <html>
        <head><title>错误次数过多</title></head>
        <body style='text-align:center; padding:100px;'>
            <h1 style='color:red'>❌ 错误次数过多</h1>
            <p>您已连续3次登录失败，请稍后再试。</p>
            <p><a href='marking.html'>返回登录页</a></p>
            <p><small>提示：错误次数将在15s后重置</small></p>
        </body>
        </html>";
        exit;
    }
}
    $conn = mysqli_connect("localhost", "root", "root");
    $select = mysqli_select_db($conn,"marking");
    mysqli_query($conn,"set names 'utf-8'");

    if (!$conn) {
        die("连接数据库失败: " . mysqli_connect_error());
    }
    $username = $_POST['username'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);


    if (mysqli_num_rows($result) > 0) {
        setcookie('login_attempts', '0', time() - 15);
        echo"
        <script>
            alert('✅ 登录成功！欢迎您');
            
            window.location.href = 'menu.html';
        </script>";
    } else {
        $attempts++;
        setcookie('login_attempts', $attempts, time() + 15);

        echo "<h2 style='color:red'>❌ 登录失败</h2>";
        echo "<p>用户名或密码错误。</p>";

        if ($attempts >= 3) {
            echo "<p style='color:red; font-weight:bold;'>⚠️ 您已连续3次登录失败，请15s后再试。</p>";
        } else {
            echo "<p>这是第 $attempts 次失败，3次失败后将锁定15s。</p>";
        }
        echo "<a href='marking.html'>重新登录</a>";
    }
    mysqli_close($conn);
?>
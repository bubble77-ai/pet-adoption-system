<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        // Redirect based on role
        if ($row['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: main.php");
        }
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial;
    background:linear-gradient(135deg,#ff9a9e,#fad0c4);
}

.login-box{
    background:white;
    width:360px;
    padding:40px;
    border-radius:18px;
    box-shadow:0 25px 50px rgba(0,0,0,0.25);
    text-align:center;
}

.login-box h2{
    color:#ff6f61;
}

.login-box input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #ccc;
}

.login-box button{
    width:100%;
    padding:12px;
    background:#ff6f61;
    border:none;
    color:white;
    border-radius:10px;
    cursor:pointer;
}

.login-box button:hover{
    background:#e85b50;
}

.login-box a{
    color:#ff6f61;
    text-decoration:none;
    font-weight:bold;
}

.error{
    color:red;
    margin-top:15px;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>Login 🐶</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <!-- REGISTER LINK (ADDED) -->
    <p style="margin-top:20px;">
        Don’t have an account?
        <a href="register.php">Register</a>
    </p>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
</div>

</body> 
</html>

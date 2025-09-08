<?php
session_start();
include('includes/config.php'); // DB connection

if (isset($_POST['login'])) {
    $uname = $_POST['username'];
    $password = md5($_POST['password']); // hashing password

    $sql = mysqli_query($con, "SELECT AdminUserName,AdminEmailId,AdminPassword,userType 
                               FROM tbladmin 
                               WHERE (AdminUserName='$uname' && AdminPassword='$password')");
    $num = mysqli_fetch_array($sql);

    if ($num > 0) {
        $_SESSION['login'] = $_POST['username'];
        $_SESSION['utype'] = $num['userType'];
        echo "<script type='text/javascript'> document.location = 'dashboard'; </script>";
    } else {
        echo "<script>alert('Invalid Username or Password!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Page</title>
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
<style>
    /* General Reset & Fonts */
    body, html {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
        background-color: #e9eff9;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Container Grid */
    .login-container {
        display: grid;
        grid-template-columns: 1fr; /* single column by default */
        max-width: 900px;
        width: 100%;
        background-color: #fff;
        border-radius: 24px;
        box-shadow: 0 0 40px 10px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    @media(min-width: 768px) {
        .login-container {
            grid-template-columns: 1fr 1fr; /* two columns on medium+ screens */
        }
    }

    /* Left side */
    .login-left {
        padding: 40px;
    }

    .login-left h1 {
        font-size: 2rem;
        font-weight: 800;
        color: #111111;
        margin-bottom: 4px;
    }

    .login-left p {
        font-size: 0.875rem;
        color: #4a4a4a;
        margin-bottom: 40px;
    }

    /* Form */
    .login-form {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .input-group {
        display: flex;
        align-items: center;
        background-color: #fff;
        border-radius: 9999px;
        padding: 12px 20px;
        box-shadow: 0 10px 20px rgba(99,66,255,0.2);
        gap: 16px;
    }

    .input-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(to top right, #6a3fff, #3a3aff);
        color: #fff;
        box-shadow: 0 10px 20px rgba(99,66,255,0.5);
    }

    .input-group input {
        border: none;
        outline: none;
        background: transparent;
        flex: 1;
        color: #6a3fff;
        font-size: 0.875rem;
    }

    .input-group input::placeholder {
        color: #6a3fff;
    }

    /* Remember/Forgot */
    .options {
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        color: #6a3fff;
    }

    .options label {
        display: flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
    }

    .options input[type="checkbox"] {
        width: 12px;
        height: 12px;
        border: 1px solid #6a3fff;
        accent-color: #6a3fff;
    }

    .options a {
        color: #6a3fff;
        text-decoration: none;
    }

    .options a:hover {
        text-decoration: underline;
    }

    /* Submit Button */
    .btn-login {
        width: 100%;
        padding: 12px 0;
        border-radius: 9999px;
        background: linear-gradient(to right, #6a3fff, #3a3aff);
        color: #fff;
        font-weight: 800;
        font-size: 1rem;
        text-transform: uppercase;
        border: none;
        cursor: pointer;
        box-shadow: 0 10px 20px rgba(99,66,255,0.7);
        transition: filter 0.3s;
    }

    .btn-login:hover {
        filter: brightness(1.1);
    }

    /* Bottom link */
    .signup-text {
        margin-top: 32px;
        text-align: center;
        font-size: 0.75rem;
        color: #6a3fff;
    }

    .signup-text a {
        font-weight: 600;
        color: #6a3fff;
        text-decoration: none;
    }

    .signup-text a:hover {
        text-decoration: underline;
    }

    /* Right side */
    .login-right {
        display: none;
        background: linear-gradient(to top right, #6a3fff, #d06fff, #2a3aff);
        color: #fff;
        text-align: center;
        padding: 40px 20px;
        align-items: center;
        justify-content: center;
    }

    @media(min-width: 768px) {
        .login-right {
            display: flex;
        }
    }

    .login-right h2 {
        font-size: 1.25rem;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .login-right p {
        font-size: 1rem;
        line-height: 1.5;
    }

</style>
</head>
<body>
<div class="login-container">

    <!-- Left side -->
    <div class="login-left">
        <h1>Hello!</h1>
        <p>Sign in to your account</p>

        <form class="login-form" method="post">
            <div class="input-group">
                <div class="input-icon"><i class="fas fa-user"></i></div>
                <input type="text" name="username" placeholder="Username" required autocomplete="off">
            </div>
            <div class="input-group">
                <div class="input-icon"><i class="fas fa-lock"></i></div>
                <input type="password" name="password" placeholder="Password" required autocomplete="off">
            </div>

         
            <button type="submit" name="login" class="btn-login">Sign In</button>
        </form>

        <p class="signup-text">
            Back to  <a href="../index">Website</a>
        </p>
    </div>

<!-- Right side -->
<div class="login-right">
    <div class="login-right-content">
        <img src="./assets/images/MindRaga-Logo.png">
        <h2>Welcome to Mind Raga Admin Panel</h2>
        <p>This admin panel helps you manage content and oversee operations securely.</p>
        <p>Login with your credentials to continue.</p>
    </div>
</div>


</div>
</body>
</html>

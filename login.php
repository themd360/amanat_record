<?php
include "includes/db.php";
session_start();

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username'");
    $admin = mysqli_fetch_assoc($query);

    if($admin){

        if(password_verify($password, $admin['password'])){

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['fullname'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid password!";
        }

    } else {
        $error = "User not found!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#DDEFE5;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .login-box{
            background:white;
            width:380px;
            padding:35px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
            text-align:center;
            animation:fadeIn 0.8s ease;
        }

        .logo{
            width:80px;
            height:80px;
            margin-bottom:15px;
        }

        h2{
            color:#2f5d50;
            margin-bottom:5px;
        }

        p{
            color:#777;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
            transition:0.3s;
        }

        input:focus{
            border-color:#2f5d50;
        }

        button{
            width:100%;
            padding:12px;
            background:#2f5d50;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
            margin-top:10px;
            transition:0.3s;
        }

        button:hover{
            background:#244d42;
        }

        .error{
            background:#ffdddd;
            color:red;
            padding:10px;
            border-radius:8px;
            margin-bottom:10px;
            font-size:14px;
        }

        .footer{
            margin-top:15px;
            font-size:12px;
            color:#777;
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(-20px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

    </style>
</head>

<body>

<div class="login-box">

    <!-- LOGO -->
    <img src="assets/images/logo.png" class="logo">

    <h2>ADMIN LOGIN</h2>
    <p>AL-AMANAT ASSOCIATION</p>

    <?php if($error != ""){ ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button name="login">
            LOGIN
        </button>

    </form>

    <div class="footer">
        Secure Admin Access System
    </div>

</div>

</body>
</html>
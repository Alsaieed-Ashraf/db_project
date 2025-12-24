<?php 
session_start();
include 'db.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: 'segoe ui', sans-serif; background: #f0f2f5; margin: 0; }
        .nav { background: #1a1a1a; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: white; text-transform: uppercase; text-decoration: none; }
        .links a { color: #ddd; text-decoration: none; margin-left: 20px; font-size: 15px; }
        .links a:hover { color: #fff; }

        .box { background: white; padding: 40px; border-radius: 8px; width: 350px; text-align: center; box-shadow: 0 2px 10px #0000001a; margin: 80px auto; }
        .input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; box-sizing: border-box; border-radius: 4px; }
        .btn { width: 100%; padding: 12px; background: #007bff; color: white; border: none; cursor: pointer; border-radius: 4px; font-size: 16px; }
        h2 { margin-bottom: 20px; color: #333; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="index.php" class="logo">MACDRIVE</a>
        <div class="links">
            <a href="index.php">Home</a>
            <a href="register.php">Sign Up</a>
        </div>
    </div>

    <div class="box">
        <h2>system login</h2>
        <?php
        if (isset($_POST['log'])) {
            $email_user = $_POST['email']; 
            $pw = $_POST['pass'];

            $res_admin = $conn->query("SELECT * FROM Admin WHERE username='$email_user' AND password='$pw'");
            
            if ($res_admin->num_rows > 0) {
                $_SESSION['role'] = 'admin';
                $_SESSION['name'] = 'Administrator';
                $_SESSION['uid'] = 0;
                header("Location: admin.php");
                exit();
            } else {
                $res_cust = $conn->query("SELECT * FROM Customer WHERE email='$email_user' AND password_hash='$pw'");
                
                if ($res_cust->num_rows > 0) {
                    $row = $res_cust->fetch_assoc();
                    $_SESSION['uid'] = $row['customer_id'];
                    $_SESSION['name'] = $row['first_name'];
                    $_SESSION['role'] = 'customer';
                    header("Location: index.php");
                    exit();
                } else {
                    echo "<p style='color:red; margin-bottom:10px'>Wrong email or password</p>";
                }
            }
        }
        ?>
        <form method="post">
            <input type="text" name="email" class="input" placeholder="Email or Username" required>
            <input type="password" name="pass" class="input" placeholder="Password" required>
            <button type="submit" name="log" class="btn">Login</button>
        </form>
        <p style="margin-top:15px">New user? <a href="register.php">create account</a></p>
    </div>
</body>
</html>
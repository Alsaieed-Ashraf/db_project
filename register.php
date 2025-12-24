<?php 
session_start();
include 'db.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>register</title>
    <style>
        body { font-family: 'segoe ui', sans-serif; background: #f0f2f5; margin: 0; }
        .nav { background: #1a1a1a; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: white; text-transform: uppercase; text-decoration: none; }
        .links a { color: #ddd; text-decoration: none; margin-left: 20px; font-size: 15px; }
        .links a:hover { color: #fff; }
        .box { background: white; padding: 40px; border-radius: 8px; width: 400px; text-align: center; box-shadow: 0 2px 10px #0000001a; margin: 50px auto; }
        .input { width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #ccc; box-sizing: border-box; border-radius: 4px; }
        .btn { width: 100%; padding: 12px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; font-size: 16px; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="index.php" class="logo">MACDRIVE</a>
        <div class="links">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
        </div>
    </div>

    <div class="box">
        <h2>create account</h2>
        <?php
        if (isset($_POST['reg'])) {
            $fn=$_POST['fname']; $ln=$_POST['lname']; $em=$_POST['email']; 
            $pw=$_POST['pass']; $ph=$_POST['phone']; $li=$_POST['license'];
            $check_email = $conn->query("SELECT * FROM Customer WHERE email='$em'");
            $check_license = $conn->query("SELECT * FROM Customer WHERE license_number='$li'");

            if ($check_email->num_rows > 0) {
                echo "<p style='color:orange'>Email exists!</p>";
            } elseif ($check_license->num_rows > 0) {
                echo "<p style='color:orange'>License number already registered!</p>";
            } else {
                $sql = "INSERT INTO Customer (first_name, last_name, email, password_hash, phone, license_number) 
                        VALUES ('$fn', '$ln', '$em', '$pw', '$ph', '$li')";
                
                try {
                    if ($conn->query($sql)) {
                        echo "<script>alert('Account created successfully! Please login.'); window.location.href='login.php';</script>";
                    } else {
                        echo "<p style='color:red'>Error registering customer</p>";
                    }
                } catch (mysqli_sql_exception $e) {
                    echo "<p style='color:red'>Database Error: " . $e->getMessage() . "</p>";
                }
            }
        }
        ?>
        <form method="post">
            <input type="text" name="fname" class="input" placeholder="First Name" required>
            <input type="text" name="lname" class="input" placeholder="Last Name" required>
            <input type="email" name="email" class="input" placeholder="Email" required>
            <input type="password" name="pass" class="input" placeholder="Password" required>
            <input type="text" name="phone" class="input" placeholder="Phone" required>
            <input type="text" name="license" class="input" placeholder="License ID" required>
            
            <button type="submit" name="reg" class="btn">register</button>
        </form>
        <p style="margin-top:15px"><a href="login.php">back to login</a></p>
    </div>
</body>
</html>
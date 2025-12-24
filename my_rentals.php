<?php
session_start();
include 'db.php';

if (!isset($_SESSION['uid']) || $_SESSION['role'] != 'customer') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['uid'];
$msg = "";

if (isset($_POST['return_car'])) {
    $rid = $_POST['reservation_id'];
    $cid = $_POST['car_id'];
    $conn->query("UPDATE Reservation SET status='Returned', return_date=NOW() WHERE reservation_id='$rid'");
    $conn->query("UPDATE Car SET current_status='Active' WHERE car_id='$cid'");
    $msg = "Car returned successfully! Thank you.";
}

if (isset($_POST['extend_rent'])) {
    $rid = $_POST['reservation_id'];
    $days = (int)$_POST['extra_days'];
    $rate = $_POST['daily_rate'];
    $current_return_date = $_POST['current_rdate'];

    if ($days > 0) {
        $new_date = date('Y-m-d', strtotime($current_return_date . " + $days days"));
        $conn->query("UPDATE Reservation SET return_date='$new_date', status='Extended' WHERE reservation_id='$rid'");
        $extra_cost = $days * $rate;
        $today = date('Y-m-d');
        $conn->query("INSERT INTO Payment (reservation_id, amount, payment_date) VALUES ('$rid', '$extra_cost', '$today')");
        $msg = "Rental extended by $days days. Extra cost ($$extra_cost) added.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>my rentals</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        
        .nav { background: #1a1a1a; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: white; text-transform: uppercase; text-decoration: none; }
        .links a { color: #ddd; text-decoration: none; margin-left: 20px; font-size: 15px; }
        .links a:hover { color: #fff; }
        .container { max-width: 900px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px #0000001a; }
        .card { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; background: #fff; }
        .info { flex: 2; }
        .actions { flex: 1; text-align: right; display: flex; flex-direction: column; gap: 10px; }
        .btn { padding: 8px 15px; border: none; border-radius: 5px; color: white; cursor: pointer; text-decoration: none; text-align: center;}
        .red { background: #e74c3c; } 
        .green { background: #27ae60; }
        input[type="number"] { padding: 5px; width: 60px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>

<div class="nav">
    <a href="index.php" class="logo">MACDRIVE</a>
    <div class="links">
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
        <a href="logout.php" style="color:#ff6b6b">Logout</a>
    </div>
</div>

<div class="container">
    <h1>my active rentals</h1>

    <?php if($msg) echo "<p style='padding:10px; background:#d4edda; color:#155724; border-radius:5px'>$msg</p>"; ?>

    <?php
    $sql = "SELECT r.*, c.model, c.plate_id, c.daily_rate, c.car_image 
            FROM Reservation r 
            JOIN Car c ON r.car_id = c.car_id 
            WHERE r.customer_id = '$uid' AND r.status != 'Returned'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0):
        while ($row = $res->fetch_assoc()):
            $img = "uploads/" . $row['car_image'];
    ?>
        <div class="card">
            <img src="<?php echo $img; ?>" style="width:100px; height:70px; object-fit:cover; border-radius:5px; margin-right:15px">
            <div class="info">
                <h3><?php echo $row['model']; ?> <small style="color:#777">(<?php echo $row['plate_id']; ?>)</small></h3>
                <p>
                    <b>Pickup:</b> <?php echo $row['pickup_date']; ?><br>
                    <b>Return:</b> <?php echo $row['return_date']; ?><br>
                    <b>Status:</b> <span style="color:green"><?php echo $row['status']; ?></span>
                </p>
            </div>
            
            <div class="actions">
                <form method="post" onsubmit="return confirm('Return this car?');">
                    <input type="hidden" name="reservation_id" value="<?php echo $row['reservation_id']; ?>">
                    <input type="hidden" name="car_id" value="<?php echo $row['car_id']; ?>">
                    <button type="submit" name="return_car" class="btn red" style="width:100%">Return Car</button>
                </form>

                <form method="post" style="display:flex; gap:5px; align-items:center; background:#f9f9f9; padding:5px; border-radius:5px">
                    <input type="hidden" name="reservation_id" value="<?php echo $row['reservation_id']; ?>">
                    <input type="hidden" name="daily_rate" value="<?php echo $row['daily_rate']; ?>">
                    <input type="hidden" name="current_rdate" value="<?php echo $row['return_date']; ?>">
                    
                    <input type="number" name="extra_days" min="1" value="1" required>
                    <button type="submit" name="extend_rent" class="btn green">Extend</button>
                </form>
            </div>
        </div>
    <?php 
        endwhile;
    else: 
    ?>
        <p style="text-align:center; color:#777; margin-top:50px">You have no active car rentals.</p>
    <?php endif; ?>

</div>
</body>
</html>
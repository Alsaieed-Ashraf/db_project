<?php 
session_start();
include 'db.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_car'])) {
    $p=$_POST['plate']; $m=$_POST['model']; $y=$_POST['year']; $r=$_POST['rate']; 
    $off=$_POST['office_id'];
    $img = $_FILES['img']['name'];
    $target = "uploads/" . basename($img);
    if (!is_dir("uploads/")) mkdir("uploads/", 0777, true);
    move_uploaded_file($_FILES['img']['tmp_name'], $target);
    
    $conn->query("INSERT INTO Car (plate_id, model, manufacture_year, daily_rate, car_image, office_id) 
                  VALUES ('$p', '$m', $y, $r, '$img', '$off')");
    echo "<script>alert('Car added successfully');</script>";
}

if (isset($_POST['update_status'])) {
    $cid = $_POST['car_id'];
    $st = $_POST['status'];
    $conn->query("UPDATE Car SET current_status='$st' WHERE car_id='$cid'");
    echo "<script>alert('Status updated');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; margin: 0; }
        .nav { background: #1a1a1a; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: white; text-transform: uppercase; text-decoration: none; }
        .links a { color: #ddd; text-decoration: none; margin-left: 20px; font-size: 15px; }
        .links a:hover { color: #fff; }
        .container { max-width: 1000px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2, h3 { border-bottom: 2px solid #333; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #333; color: white; }
        .form-row { display: flex; gap: 10px; margin-bottom: 15px; }
        .input { padding: 8px; border: 1px solid #ddd; flex: 1; }
        .btn { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
        .section { margin-bottom: 50px; padding: 20px; background: #f9f9f9; border: 1px solid #ddd; }
        .status-active { color: green; font-weight: bold; }
        .status-rented { color: orange; font-weight: bold; }
        .status-out { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="index.php" class="logo">MACDRIVE</a>
        <div class="links">
            <span style="color:white; margin-right:15px">Admin Panel</span>
            <a href="index.php">View Site</a>
            <a href="logout.php" style="color:#ff6b6b">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>dashboard overview</h1>

        <div class="section">
            <h3>add new car</h3>
            <form method="post" enctype="multipart/form-data">
                <div class="form-row">
                    <input type="text" name="plate" class="input" placeholder="Plate ID" required>
                    <input type="text" name="model" class="input" placeholder="Model" required>
                    <input type="number" name="year" class="input" placeholder="Year" required>
                </div>
                <div class="form-row">
                    <input type="number" name="rate" class="input" placeholder="Daily Rate ($)" required>
                    <select name="office_id" class="input" required>
                        <option value="">select office</option>
                        <?php 
                        $offs = $conn->query("SELECT * FROM Office");
                        while($o = $offs->fetch_assoc()) echo "<option value='{$o['office_id']}'>{$o['city']} - {$o['address']}</option>";
                        ?>
                    </select>
                    <input type="file" name="img" class="input" required>
                </div>
                <button type="submit" name="add_car" class="btn">Add Car</button>
            </form>

            <h3>Update Car Status</h3>
            <table>
                <thead><tr><th>plate</th><th>model</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php
                    $cars = $conn->query("SELECT * FROM Car");
                    while($c = $cars->fetch_assoc()){
                        echo "<tr>
                            <td>{$c['plate_id']}</td>
                            <td>{$c['model']}</td>
                            <td class='status-".($c['current_status']=='Active'?'active':($c['current_status']=='Rented'?'rented':'out'))."'>{$c['current_status']}</td>
                            <td>
                                <form method='post' style='display:flex; gap:5px'>
                                    <input type='hidden' name='car_id' value='{$c['car_id']}'>
                                    <select name='status' style='padding:5px'>
                                        <option value='Active'>Active</option>
                                        <option value='Out of Service'>Out of Service</option>
                                        <option value='Rented'>Rented</option>
                                    </select>
                                    <button type='submit' name='update_status' style='background:#333; color:white; border:none; padding:5px'>Update</button>
                                </form>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h3>system reports</h3>
            
            <h4>1. reservations within period</h4>
            <form method="get">
                From: <input type="date" name="start" required> To: <input type="date" name="end" required>
                <button name="rep1" class="btn" style="padding:5px 10px">View</button>
            </form>
            <?php if(isset($_GET['rep1'])): ?>
                <table>
                    <thead><tr><th>ID</th><th>Customer</th><th>Email</th><th>Car</th><th>Plate</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php
                    $s=$conn->real_escape_string($_GET['start']); $e=$conn->real_escape_string($_GET['end']);
                    $q = $conn->query("SELECT r.*, c.first_name, c.last_name, c.email, car.model, car.plate_id 
                                      FROM Reservation r 
                                      JOIN Customer c ON r.customer_id=c.customer_id 
                                      JOIN Car car ON r.car_id=car.car_id 
                                      WHERE r.pickup_date >= '$s' AND r.pickup_date <= '$e'");
                    while($row=$q->fetch_assoc()) echo "<tr><td>{$row['reservation_id']}</td><td>{$row['first_name']} {$row['last_name']}</td><td>{$row['email']}</td><td>{$row['model']}</td><td>{$row['plate_id']}</td><td>{$row['pickup_date']}</td></tr>";
                    ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <hr>

            <h4>2. car status on specific day</h4>
            <form method="get" style="margin-bottom:10px">
                Select Day: <input type="date" name="status_date" value="<?php echo $_GET['status_date'] ?? date('Y-m-d'); ?>" required>
                <button name="rep2" class="btn" style="padding:5px 10px; background:#333">Check Status</button>
            </form>
            <table>
                <thead><tr><th>Plate</th><th>Model</th><th>Office</th><th>Status on Date</th></tr></thead>
                <tbody>
                <?php
                $date = $conn->real_escape_string($_GET['status_date'] ?? date('Y-m-d'));
                $q2 = $conn->query("SELECT c.*, o.city FROM Car c JOIN Office o ON c.office_id=o.office_id");
                while($row=$q2->fetch_assoc()) {
                    $cid = $row['car_id'];
                    $check = $conn->query("SELECT * FROM Reservation WHERE car_id='$cid' AND '$date' BETWEEN pickup_date AND return_date AND status != 'Returned'");
                    $status = ($check->num_rows > 0) ? "Rented" : $row['current_status'];
                    echo "<tr><td>{$row['plate_id']}</td><td>{$row['model']}</td><td>{$row['city']}</td><td>$status</td></tr>";
                }
                ?>
                </tbody>
            </table>

            <hr>

            <h4>3. customer reservations history</h4>
            <form method="get">
                <input type="text" name="cust_email" placeholder="Enter Customer Email" required>
                <button name="rep3" class="btn" style="padding:5px 10px">Search</button>
            </form>
            <?php if(isset($_GET['rep3'])): ?>
                <table>
                    <thead><tr><th>name</th><th>car model</th><th>plate ID</th><th>date</th></tr></thead>
                    <tbody>
                    <?php
                    $em = $_GET['cust_email'];
                    $q3 = $conn->query("SELECT c.first_name, c.last_name, car.model, car.plate_id, r.pickup_date 
                                       FROM Reservation r 
                                       JOIN Customer c ON r.customer_id=c.customer_id 
                                       JOIN Car car ON r.car_id=car.car_id 
                                       WHERE c.email='$em'");
                    while($row=$q3->fetch_assoc()) echo "<tr><td>{$row['first_name']} {$row['last_name']}</td><td>{$row['model']}</td><td>{$row['plate_id']}</td><td>{$row['pickup_date']}</td></tr>";
                    ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <hr>

            <h4>4. daily payments report</h4>
            <form method="get">
                From: <input type="date" name="p_start" required> To: <input type="date" name="p_end" required>
                <button name="rep4" class="btn" style="padding:5px 10px">view</button>
            </form>
            <?php if(isset($_GET['rep4'])): ?>
                <table>
                    <thead><tr><th>ID</th><th>reservation ID</th><th>date</th><th>amount</th></tr></thead>
                    <tbody>
                    <?php
                    $ps=$_GET['p_start']; $pe=$_GET['p_end'];
                    $q4 = $conn->query("SELECT * FROM Payment WHERE payment_date BETWEEN '$ps' AND '$pe'");
                    $total = 0;
                    while($row=$q4->fetch_assoc()) {
                        echo "<tr><td>{$row['payment_id']}</td><td>{$row['reservation_id']}</td><td>{$row['payment_date']}</td><td>$ {$row['amount']}</td></tr>";
                        $total += $row['amount'];
                    }
                    echo "<tr><td colspan='3' style='text-align:right; font-weight:bold'>TOTAL:</td><td>$ $total</td></tr>";
                    ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
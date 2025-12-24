<?php
session_start();
include 'db.php'; 
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$msg = "";

if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['uid'])) { header("Location: login.php"); exit(); }
    $_SESSION['cart'][] = [
        'id' => $_POST['car_id'], 'model' => $_POST['model'],
        'price' => $_POST['price'], 'image' => $_POST['image'],
        'pdate' => $_POST['pdate'], 'rdate' => $_POST['rdate']
    ];
    $msg = "Added to cart!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>car rental</title>
    <style>
       body { font-family: 'segoe ui', sans-serif; margin: 0; background: #f4f7f6; }
.nav { background: #1a1a1a; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
.logo { font-size: 24px; font-weight: bold; color: white; text-transform: uppercase; text-decoration: none; }
.links a { color: #ddd; text-decoration: none; margin-left: 20px; }
.banner { 
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/toyota.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    
    height: 300px; 
    display: flex; 
    flex-direction: column; 
    justify-content: center; 
    align-items: center; 
    color: white; 
}
.container { max-width: 1100px; margin: -50px auto 50px; padding: 0 20px; }
.search-box { background: white; padding: 20px; border-radius: 8px; display: flex; gap: 10px; margin-bottom: 40px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }
.card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.05); }
.card img { width: 100%; height: 200px; object-fit: cover; }
.card-body { padding: 20px; }
.btn-cart { width: 100%; padding: 10px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

<div class="nav">
    <a href="index.php" class="logo">MACDRIVE</a>
    <div class="links">
        <?php if(isset($_SESSION['role'])): ?>
            <?php if($_SESSION['role'] == 'customer'): ?>
                <a href="my_rentals.php">my rentals</a>
                <a href="cart.php">Cart (<?php echo count($_SESSION['cart']); ?>)</a>
            <?php else: ?>
                <a href="admin.php">Dashboard</a>
            <?php endif; ?>
            <a href="logout.php" style="color:#ff6b6b">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Sign Up</a>
        <?php endif; ?>
    </div>
</div>

<div class="banner">
    <h1>Find Your Perfect Drive</h1>
    <p>Premium cars at best rates</p>
</div>

<div class="container">
    <?php if ($msg) echo "<p style='text-align:center; color:green'>$msg</p>"; ?>

    <form method="post" class="search-box">
        <input type="text" name="search" style="flex:1; padding:10px" placeholder="Search by model, year, or plate..." value="<?php echo $_POST['search'] ?? ''; ?>">
        <select name="city" style="padding:10px">
            <option value="">All Cities</option>
            <?php
            $oq = $conn->query("SELECT * FROM Office");
            while($o = $oq->fetch_assoc()) echo "<option value='{$o['office_id']}'>{$o['city']}</option>";
            ?>
        </select>
        <button style="padding:10px 30px; background:#333; color:white; border:none; cursor:pointer">Search</button>
    </form>

    <div class="grid">
        <?php
        $sql = "SELECT * FROM Car WHERE current_status='Active'";
        if (!empty($_POST['search'])) {
            $s = $conn->real_escape_string($_POST['search']);
            $sql .= " AND (model LIKE '%$s%' OR plate_id LIKE '%$s%' OR manufacture_year LIKE '%$s%')";
        }
        if (!empty($_POST['city'])) $sql .= " AND office_id = '{$_POST['city']}'";
        
        $res = $conn->query($sql);
        while($row = $res->fetch_assoc()) {
            $img = $row['car_image'] ? "uploads/".$row['car_image'] : "https://via.placeholder.com/300";
            echo "
            <div class='card'>
                <img src='$img'>
                <div class='card-body'>
                    <h3>{$row['model']} <span style='float:right; font-size:16px; color:#f39c12'>$ {$row['daily_rate']}</span></h3>
                    <p style='color:#777'>Year: {$row['manufacture_year']}</p>";
            
            if(!isset($_SESSION['role']) || $_SESSION['role'] == 'customer') {
                echo "<form method='post'>
                        <input type='hidden' name='car_id' value='{$row['car_id']}'>
                        <input type='hidden' name='model' value='{$row['model']}'>
                        <input type='hidden' name='price' value='{$row['daily_rate']}'>
                        <input type='hidden' name='image' value='$img'>
                        <div style='display:flex; gap:5px'>
                            <input type='date' name='pdate' required style='flex:1; padding:5px'>
                            <input type='date' name='rdate' required style='flex:1; padding:5px'>
                        </div>
                        <button type='submit' name='add_to_cart' class='btn-cart'>Book Now</button>
                    </form>";
            }
            echo "</div></div>";
        }
        ?>
    </div>
</div>
</body>
</html>
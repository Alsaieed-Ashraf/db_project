<?php
session_start();
include 'db.php';

if (isset($_GET['remove'])) {
    foreach ($_SESSION['cart'] as $k => $v) {
        if ($v['id'] == $_GET['remove']) {
            unset($_SESSION['cart'][$k]);
            break;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>my cart</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; }
        .nav { background: #1a1a1a; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: white; text-transform: uppercase; text-decoration: none; }
        .links a { color: #ddd; text-decoration: none; margin-left: 20px; font-size: 15px; }
        .links a:hover { color: #fff; }

        .container { max-width: 900px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px #0000001a; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 5px; color: white; display: inline-block; }
        .red { background: #e74c3c; } .green { background: #27ae60; float: right; } .dark { background: #333; }
        img { width: 80px; height: 50px; object-fit: cover; border-radius: 5px; }
        .total-row { font-weight: bold; font-size: 18px; background: #f9f9f9; }
    </style>
</head>
<body>

<div class="nav">
    <a href="index.php" class="logo">MACDRIVE</a>
    <div class="links">
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'customer'): ?>
            <a href="index.php">Home</a>
            <a href="my_rentals.php">my rentals</a>
            <a href="logout.php" style="color:#ff6b6b">Logout</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <h1>your shopping cart</h1>
    <?php if (!empty($_SESSION['cart'])): ?>
        <table>
            <thead><tr><th>Img</th><th>Model</th><th>Dates & Duration</th><th>Daily Rate</th><th>Total</th><th>Action</th></tr></thead>
            <tbody>
                <?php 
                $grand_total = 0;
                foreach ($_SESSION['cart'] as $item): 
                    $d1 = date_create($item['pdate']);
                    $d2 = date_create($item['rdate']);
                    $diff = date_diff($d1, $d2);
                    $days = $diff->format("%a");
                    if($days == 0) $days = 1;
                    
                    $subtotal = $days * $item['price'];
                    $grand_total += $subtotal;
                ?>
                <tr>
                    <td><img src="<?php echo $item['image']; ?>"></td>
                    <td><?php echo $item['model']; ?></td>
                    <td>
                        <small>From: <?php echo $item['pdate']; ?></small><br>
                        <small>To: <?php echo $item['rdate']; ?></small><br>
                        <strong style="color:blue">(<?php echo $days; ?> Days)</strong>
                    </td>
                    <td>$<?php echo $item['price']; ?></td>
                    <td><strong>$<?php echo $subtotal; ?></strong></td>
                    <td><a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn red">remove</a></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="4" style="text-align:right">Grand Total:</td>
                    <td colspan="2" style="color:green">$<?php echo $grand_total; ?></td>
                </tr>
            </tbody>
        </table>
        <div style="margin-top:20px">
            <a href="index.php" class="btn dark">continue shopping</a>
            <a href="checkout.php" class="btn green">checkout ($<?php echo $grand_total; ?>)</a>
        </div>
    <?php else: ?>
        <p style="text-align:center; margin:40px">your cart is empty.</p>
        <div style="text-align:center"><a href="index.php" class="btn dark">browse cars</a></div>
    <?php endif; ?>
</div>
</body>
</html>
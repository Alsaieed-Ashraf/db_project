<?php
session_start();
include 'db.php';

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$cid = $_SESSION['uid'];
$today = date('Y-m-d');

foreach ($_SESSION['cart'] as $item) {
    $car = $item['id'];
    $pd = $item['pdate'];
    $rd = $item['rdate'];
    $rate = $item['price'];

    $d1 = date_create($pd);
    $d2 = date_create($rd);
    $diff = date_diff($d1, $d2);
    $days = $diff->format("%a");
    if ($days == 0) $days = 1;

    $amt = $days * $rate;

    $conn->query("INSERT INTO Reservation (customer_id, car_id, pickup_date, return_date) VALUES ('$cid', '$car', '$pd', '$rd')");
    $rid = $conn->insert_id;
    $conn->query("INSERT INTO Payment (reservation_id, amount, payment_date) VALUES ('$rid', '$amt', '$today')");
}

unset($_SESSION['cart']);
echo "<script>alert('Booked!'); window.location.href='index.php';</script>";
?>
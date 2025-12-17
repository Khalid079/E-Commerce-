<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$conn = new mysqli('localhost', 'root', '', 'agfms');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM users WHERE user_id='$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$orders = [];
$reviews = [];

if ($role == 'farmer') {

    $order_sql = "SELECT orders.order_id, orders.buyer_id, orders.product_id, orders.quantity, 
                  orders.order_date, orders.delivery_address, orders.phone_number, marketplace.product_name 
                  FROM orders 
                  JOIN marketplace ON orders.product_id = marketplace.product_id 
                  WHERE marketplace.farmer_id = '$user_id'";
    $order_result = $conn->query($order_sql);
    while ($row = $order_result->fetch_assoc()) {
        $orders[] = $row;
    }

    $review_sql = "SELECT reviews.rating, reviews.comment, reviews.review_date, marketplace.product_name 
                   FROM reviews 
                   JOIN marketplace ON reviews.product_id = marketplace.product_id 
                   WHERE marketplace.farmer_id = '$user_id'";
    $review_result = $conn->query($review_sql);
    while ($row = $review_result->fetch_assoc()) {
        $reviews[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home - Agro Marketplace</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: #f0f7f0;
    }

    /* NAVBAR */
    nav {
        background: #2e7d32;
        padding: 15px 40px;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 30px;
    }

    nav ul li a {
        text-decoration: none;
        color: white;
        font-weight: 500;
        transition: 0.2s;
    }

    nav ul li a:hover {
        color: #c5ffd0;
    }

    .logo {
        font-size: 24px;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .logo img {
        width: 45px;
        margin-right: 10px;
    }

    /* MAIN CONTENT */
    .container {
        max-width: 1100px;
        margin: 50px auto;
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        animation: fadeIn 0.4s;
    }

    h2 {
        color: #2e7d32;
    }

    .user-box {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 20px;
        background: #e6f4e7;
        border-radius: 10px;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table th, table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    table th {
        background: #eaf5ea;
        font-weight: 600;
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin-top: 30px;
        color: #2e7d32;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px);}
        to { opacity: 1; transform: translateY(0);}
    }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div class="logo">
        <img src="https://cdn-icons-png.flaticon.com/512/7665/7665441.png">
        Agro Market
    </div>
    <ul>
        <li><a href="home.php">HOME</a></li>
        <?php if ($role == 'farmer') { ?>
            <li><a href="manage_farm.php">MANAGE FARM</a></li>
        <?php } ?>
        <li><a href="marketplace.php">MARKETPLACE</a></li>
        <li><a href="cart.php">MY CART</a></li>
        <li><a href="main.php?logout=true">LOG OUT</a></li>
    </ul>
</nav>


<!-- MAIN CONTENT -->
<div class="container">

    <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?> 👋</h2>

    <div class="user-box">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" width="70">
        <div>
            <p><strong>Role:</strong> <?php echo ucfirst($user['role']); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        </div>
    </div>

    <?php if ($role == 'farmer') { ?>

        <div class="section-title">Your Orders</div>
        <?php if (count($orders) > 0) { ?>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Buyer ID</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Date</th>
                    <th>Address</th>
                    <th>Phone</th>
                </tr>
                <?php foreach ($orders as $o) { ?>
                    <tr>
                        <td><?= $o['order_id']; ?></td>
                        <td><?= $o['buyer_id']; ?></td>
                        <td><?= htmlspecialchars($o['product_name']); ?></td>
                        <td><?= $o['quantity']; ?></td>
                        <td><?= $o['order_date']; ?></td>
                        <td><?= htmlspecialchars($o['delivery_address']); ?></td>
                        <td><?= htmlspecialchars($o['phone_number']); ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { echo "<p>No orders found.</p>"; } ?>

        <div class="section-title">Product Reviews</div>
        <?php if (count($reviews) > 0) { ?>
            <table>
                <tr>
                    <th>Product</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                </tr>
                <?php foreach ($reviews as $r) { ?>
                    <tr>
                        <td><?= htmlspecialchars($r['product_name']); ?></td>
                        <td><?= $r['rating']; ?>/5</td>
                        <td><?= htmlspecialchars($r['comment']); ?></td>
                        <td><?= $r['review_date']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { echo "<p>No reviews yet.</p>"; } ?>

    <?php } ?>

</div>

</body>
</html>

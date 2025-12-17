<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'agfms');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

/* -------------------- HANDLE ORDER SUBMISSION -------------------- */
if (isset($_POST['confirm_order'])) {

    $delivery_address = $_POST['delivery_address'];
    $phone_number = $_POST['phone_number'];
    $payment_method = $_POST['payment_method'];
    $trx_id = $_POST['trx_id'];

    if (!preg_match("/^[0-9]{11}$/", $phone_number)) {
        echo "<p style='color: red;'>Invalid phone number format. Enter 11-digit number.</p>";
    } elseif (empty($trx_id)) {
        echo "<p style='color: red;'>Transaction ID is required.</p>";
    } elseif (isset($_POST['product_ids']) && is_array($_POST['product_ids'])) {

        foreach ($_POST['product_ids'] as $product_id) {
            $quantity = $_POST['quantity'][$product_id];

            $sql = "INSERT INTO orders (buyer_id, product_id, quantity, delivery_address, phone_number, payment_method, trx_id) 
                    VALUES ('$user_id', '$product_id', '$quantity', '$delivery_address', '$phone_number', '$payment_method', '$trx_id')";
            
            if ($conn->query($sql) === TRUE) {
                $delete_sql = "DELETE FROM cart WHERE buyer_id='$user_id' AND product_id='$product_id'";
                $conn->query($delete_sql);
            } else {
                echo "Database Error: " . $conn->error;
            }
        }

        echo "<p style='color: green;'>Order placed successfully!</p>";

    } else {
        echo "<p style='color: red;'>No products found in your cart.</p>";
    }
}

/* -------------------- HANDLE REVIEWS -------------------- */
if (isset($_POST['submit_review'])) {
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $sql = "INSERT INTO reviews (user_id, product_id, rating, comment) 
            VALUES ('$user_id', '$product_id', '$rating', '$comment')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>Review submitted!</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}

/* -------------------- FETCH CART ITEMS -------------------- */
$sql = "SELECT cart.product_id, cart.quantity, marketplace.product_name, 
        marketplace.price, marketplace.product_image 
        FROM cart 
        JOIN marketplace ON cart.product_id = marketplace.product_id 
        WHERE cart.buyer_id='$user_id'";
$result = $conn->query($sql);

$cart_items = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
    }
}

/* -------------------- FETCH ORDERED ITEMS FOR REVIEW -------------------- */
$sql = "SELECT orders.product_id, marketplace.product_name 
        FROM orders 
        JOIN marketplace ON orders.product_id = marketplace.product_id 
        WHERE orders.buyer_id='$user_id'";
$order_result = $conn->query($sql);

$ordered_items = [];
if ($order_result->num_rows > 0) {
    while ($row = $order_result->fetch_assoc()) {
        $ordered_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart - Agro Farm Management For Local Farmer</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        .tabs { display: flex; justify-content: space-around; }
        .tab-content { display: none; }
        .tab-button.active + .tab-content { display: block; }
        .tab-button { cursor: pointer; background-color:rgb(182, 194, 10); padding: 10px; border: none; }
        .tab-button.active { background-color: #ddd; }
        .cart-item, .review-item { border: 1px solid #ccc; padding: 10px; margin: 10px; }
        #payment-box { background:#fff; padding:10px; border-radius:8px; display:none; }
    </style>
</head>
<body>
<header>
    <h1>Agro Farm Management For Local Farmer</h1>
    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="marketplace.php">Marketplace</a></li>
            <li><a href="cart.php">My Cart</a></li>
            <li><a href="main.php?logout=true">Logout</a></li>
        </ul>
    </nav>
</header>

<main>
<h2>My Cart</h2>

<div class="tabs">
    <button class="tab-button" onclick="openTab('cart')">Cart</button>
    <button class="tab-button" onclick="openTab('reviews')">Reviews</button>
</div>

<!-- ---------------- CART TAB ---------------- -->
<div id="cart" class="tab-content">

    <form method="post" action="">
        <div class="cart-items">
        <?php 
        if (count($cart_items) > 0) {
            foreach ($cart_items as $item) {
                echo "<div class='cart-item'>
                        <img src='uploads/{$item['product_image']}' class='product-image'>
                        <h3>{$item['product_name']}</h3>
                        <p>Price: ৳{$item['price']}</p>
                        <p>Quantity: 
                            <input type='number' name='quantity[{$item['product_id']}]' value='{$item['quantity']}' min='1'>
                        </p>
                        <input type='hidden' name='product_ids[]' value='{$item['product_id']}'>
                      </div>";
            }
        } else {
            echo "<p>Your cart is empty.</p>";
        }
        ?>
        </div>

        <?php if (count($cart_items) > 0) { ?>
            <button type="button" onclick="showAddressForm()">Checkout</button>
        <?php } ?>
    </form>

    <!-- ---------------- CHECKOUT FORM ---------------- -->
    <form method="post" action="" id="address-form" style="display:none;">

        <h3>Enter Delivery Address</h3>
        <textarea name="delivery_address" required></textarea>

        <h3>Enter Phone Number</h3>
        <input type="tel" name="phone_number" pattern="[0-9]{11}" required placeholder="11-digit number">

        <!-- PAYMENT SECTION -->
        <h3>Select Payment Method</h3>

        <label><input type="radio" name="payment_method" value="bkash" required> bKash</label><br>
        <label><input type="radio" name="payment_method" value="nagad" required> Nagad</label><br>
        <label><input type="radio" name="payment_method" value="rocket" required> Rocket</label><br>

        <div id="payment-box">
            <p><b>Send Money To:</b></p>
            <p id="pnumber"></p>

            <label>Transaction ID:</label>
            <input type="text" name="trx_id" required>
        </div>

        <?php
        foreach ($cart_items as $item) {
            echo "<input type='hidden' name='product_ids[]' value='{$item['product_id']}'>";
            echo "<input type='hidden' name='quantity[{$item['product_id']}]' value='{$item['quantity']}'>";
        }
        ?>

        <br>
        <button type="submit" name="confirm_order">Confirm Order</button>
    </form>
</div>

<!-- ---------------- REVIEWS TAB ---------------- -->
<div id="reviews" class="tab-content">
    <h3>Write a Review</h3>

    <form method="post" action="">
        <select name="product_id" required>
            <option value="">Select Product</option>
            <?php 
            foreach ($ordered_items as $item) {
                echo "<option value='{$item['product_id']}'>{$item['product_name']}</option>";
            }
            ?>
        </select>

        <label>Rating:</label>
        <select name="rating" required>
            <option value="1">1</option><option value="2">2</option>
            <option value="3">3</option><option value="4">4</option>
            <option value="5">5</option>
        </select>

        <label>Comment:</label>
        <textarea name="comment" required></textarea>

        <button type="submit" name="submit_review">Submit Review</button>
    </form>
</div>

</main>

<script>
function openTab(id) {
    document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
    document.getElementById(id).style.display = 'block';
}

document.addEventListener('DOMContentLoaded', () => openTab('cart'));

function showAddressForm() {
    document.getElementById('address-form').style.display = 'block';
}

document.querySelectorAll("input[name='payment_method']").forEach(r => {
    r.addEventListener("change", function() {
        document.getElementById("payment-box").style.display = "block";

        if (this.value === "bkash") {
            document.getElementById("pnumber").innerText = "bKash Number: 01745985077 (Send Money)";
        }
        if (this.value === "nagad") {
            document.getElementById("pnumber").innerText = "Nagad Number: 01313731493 (Send Money)";
        }
        if (this.value === "rocket") {
            document.getElementById("pnumber").innerText = "Rocket Number: 01745985077 (Send Money)";
        }
    });
});
</script>

</body>
</html>


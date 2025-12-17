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
$role = $_SESSION['role'];


if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = 1; 

    $sql = "INSERT INTO cart (buyer_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')";
    if ($conn->query($sql) === TRUE) {
        echo "Product added to cart!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


$sql = "SELECT * FROM marketplace";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Marketplace - Agro Marketplace For Local Farmer</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Agro Marketplace For Local Farmer</h1>
        <nav>
            <ul>
                <li><a href="home.php"><img src="icons/home.png" alt="Home" class="icon"> Home</a></li>
                <?php if ($role == 'farmer') { ?>
                    <li><a href="manage_farm.php"><img src="icons/manage_farm.png" alt="Manage Farm" class="icon"> Manage Farm</a></li>
                <?php } ?>
                <li><a href="marketplace.php"><img src="icons/marketplace.png" alt="Marketplace" class="icon"> Marketplace</a></li>
                <li><a href="cart.php"><img src="icons/cart.png" alt="My Cart" class="icon"> My Cart</a></li>
                <li><a href="main.php?logout=true"><img src="icons/exit.png" alt="Log Out" class="icon"> Log Out</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Marketplace</h2>
        <div class="product-list">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='product-item'>";
                    echo "<img src='uploads/" . $row['product_image'] . "' alt='" . $row['product_name'] . "' class='product-image'>";
                    echo "<h3>" . $row['product_name'] . "</h3>";
                    echo "<p>Price: ৳" . $row['price'] . "</p>";
                    echo "<p>Available: " . $row['stock'] . "</p>";
                    echo "<form method='post' action=''>";
                    echo "<input type='hidden' name='product_id' value='" . $row['product_id'] . "'>";
                    echo "<button type='submit' name='add_to_cart'>Add to Cart</button>";
                    echo "</form>";
                    echo "</div>";
                }
            } else {
                echo "<p>No products available.</p>";
            }
            ?>
        </div>
    </main>
</body>
</html>

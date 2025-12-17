<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'farmer') {
    header("Location: index.php");
    exit;
}

$host = "localhost";
$username = "root";
$password = ""; // Empty string since no password was set
$database = "agfms";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission for farm management and product selling
if (isset($_POST['add_farm_data'])) {
    $farmer_id = $_SESSION['user_id'];
    $farm_name = $_POST['farm_name'];
    $location = $_POST['location'];
    $irrigation_schedule = $_POST['irrigation_schedule'];
    $farming_details = $_POST['farming_details'];

    $sql = "INSERT INTO farm_management (farmer_id, farm_name, location, irrigation_schedule, farming_details)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $farmer_id, $farm_name, $location, $irrigation_schedule, $farming_details);

    if ($stmt->execute()) {
        echo "Farm data added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $stmt->error;
    }
    $stmt->close();
}

if (isset($_POST['add_product'])) {
    $farmer_id = $_SESSION['user_id'];
    $product_name = $_POST['product_name'];
    $product_description = $_POST['product_description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $product_image = $_FILES['product_image']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($product_image);

    // Check if uploads directory exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    // Check if file is uploaded successfully
    if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
        $sql = "INSERT INTO marketplace (farmer_id, product_name, product_description, price, stock, product_image)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssis", $farmer_id, $product_name, $product_description, $price, $stock, $product_image);

        if ($stmt->execute()) {
            echo "Product added to marketplace successfully!";
        } else {
            echo "Error: " . $sql . "<br>" . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error uploading file.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Farm - Agro Farm Management For Local Farmer</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .side-by-side {
            display: flex;
            gap: 20px;
        }
        .form-container {
            flex: 1;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
        }
        .form-container h3 {
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <header>
        <h1>Agro Farm Management For Local Farmer</h1>
        <nav>
            <ul>
                <li><a href="home.php"><img src="icons/home.png" alt="Home" class="icon"> Home</a></li>
                <li><a href="manage_farm.php"><img src="icons/manage_farm.png" alt="Manage Farm" class="icon"> Manage Farm</a></li>
                <li><a href="marketplace.php"><img src="icons/marketplace.png" alt="Marketplace" class="icon"> Marketplace</a></li>
                <li><a href="cart.php"><img src="icons/cart.png" alt="My Cart" class="icon"> My Cart</a></li>
                <li><a href="main.php?logout=true"><img src="icons/exit.png" alt="Log Out" class="icon"> Log Out</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h2>Manage Farm</h2>
        <div class="tabs">
            <button class="tab-button" onclick="openTab('enterData')">Enter Data</button>
            <button class="tab-button" onclick="openTab('seeDetails')">See Details</button>
        </div>
        <div id="enterData" class="tab-content">
            <div class="side-by-side">
                <div class="form-container">
                    <h3>Enter Farm Data</h3>
                    <form method="post" action="" enctype="multipart/form-data">
                        <label for="farm_name">Farm Name:</label>
                        <input type="text" id="farm_name" name="farm_name" required>
                        <label for="location">Location:</label>
                        <input type="text" id="location" name="location" required>
                        <label for="irrigation_schedule">Irrigation Schedule:</label>
                        <textarea id="irrigation_schedule" name="irrigation_schedule" required></textarea>
                        <label for="farming_details">Farming Details:</label>
                        <textarea id="farming_details" name="farming_details" required></textarea>
                        <button type="submit" name="add_farm_data">Add Farm Data</button>
                    </form>
                </div>
                <div class="form-container">
                    <h3>Sell Product</h3>
                    <form method="post" action="" enctype="multipart/form-data">
                        <label for="product_name">Product Name:</label>
                        <input type="text" id="product_name" name="product_name" required>
                        <label for="product_description">Product Description:</label>
                        <textarea id="product_description" name="product_description" required></textarea>
                        <label for="price">Price:</label>
                        <input type="number" id="price" name="price" required>
                        <label for="stock">Stock:</label>
                        <input type="number" id="stock" name="stock" required>
                        <label for="product_image">Product Image:</label>
                        <input type="file" id="product_image" name="product_image" required>
                        <button type="submit" name="add_product">Add Product</button>
                    </form>
                </div>
            </div>
        </div>
        <div id="seeDetails" class="tab-content" style="display: none;">
            <h3>Farm Details</h3>
            <?php
            $farmer_id = $_SESSION['user_id'];
            $sql = "SELECT farm_name, location, irrigation_schedule, farming_details FROM farm_management WHERE farmer_id = '$farmer_id'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo '<table>';
                echo '<tr><th>Farm Name</th><th>Location</th><th>Irrigation Schedule</th><th>Farming Details</th></tr>';
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['farm_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['location']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['irrigation_schedule']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['farming_details']) . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<p>No farm details found.</p>';
            }
            ?>
        </div>
    </main>
    <script>
        function openTab(tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab-button");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            event.currentTarget.className += " active";
        }
    </script>
</body>
</[_{{{CITATION{{{_1{](https://github.com/MeteK7/PMS/tree/0be9c6bd40df087f147194dddefd475e3fda8124/PresentationLayer%2FScripts%2Fabout-page.js)[_{{{CITATION{{{_2{](https://github.com/linaoll/MagentoBootcamp/tree/df84bdbd947fd2fbf3286378c91720e25df0141f/code%2FOmniPro%2FLinaoll%2Fview%2Ffrontend%2Fweb%2Fjs%2Flogin.js)[_{{{CITATION{{{_3{](https://github.com/simonblnt/FinancePlanner/tree/ec9e4ab7b9e786026c8ad214327236526cb58dff/FinancePlanner%2Fwwwroot%2Fjs%2Fsite.js)[_{{{CITATION{{{_4{](https://github.com/codarel/codarel.github.io/tree/7f48d4c333cc983c6d5a2867d6049535ccbc3f5d/js%2Fscript.js)[_{{{CITATION{{{_5{](https://github.com/agenciadorio/agenciadorio.github.io/tree/2a67f6859928a28e6aed8293a93b47fa6dceffa2/btpc%2Fwp-content%2Fplugins%2Fwoo-moip-official%2Fassets%2Fjavascripts%2Ffront%2Fapp%2Fcheckout-transparent.js)
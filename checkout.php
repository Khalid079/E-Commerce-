<?php
// ----------------------------
// CONFIGURATION
// ----------------------------
$store_id      = "aamarpaytest";      // Aamarpay Sandbox ID
$signature_key = "your_signature_key"; // Aamarpay Sandbox Signature Key
$payment_url   = "https://sandbox.aamarpay.com/index.php";

// ----------------------------
// DATABASE CONNECTION
// ----------------------------
$conn = mysqli_connect("localhost", "root", "", "agfms");
if(!$conn){ die("DB Connection Failed"); }

// ----------------------------
// STEP 1: SHOW PAYMENT FORM
// ----------------------------
if(!isset($_POST['pay_now']) && !isset($_GET['action'])) {
?>
    <h2>Checkout</h2>
    <form method="POST">
        Amount: <input type="text" name="amount" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Phone: <input type="text" name="phone" required><br><br>
        Address: <input type="text" name="address" required><br><br>
        Product ID: <input type="number" name="product_id" required><br><br>
        Buyer ID: <input type="number" name="buyer_id" required><br><br>
        Quantity: <input type="number" name="qty" required><br><br>

        <button type="submit" name="pay_now">Pay with bKash / Rocket / Nagad</button>
    </form>

<?php
exit;
}

// ----------------------------
// STEP 2: PROCESS PAYMENT
// ----------------------------
if(isset($_POST['pay_now'])) {

    // Save order in database
    $buyer_id   = $_POST['buyer_id'];
    $product_id = $_POST['product_id'];
    $qty        = $_POST['qty'];
    $phone      = $_POST['phone'];
    $address    = $_POST['address'];

    mysqli_query($conn, "
        INSERT INTO orders (buyer_id, product_id, quantity, status, delivery_address, phone_number)
        VALUES ('$buyer_id', '$product_id', '$qty', 'pending', '$address', '$phone')
    ");

    $order_id = mysqli_insert_id($conn); // last inserted order id

    // Prepare payment request
    $data = array(
        "store_id" => $store_id,
        "amount" => $_POST['amount'],
        "payment_type" => "VISA",
        "currency" => "BDT",
        "tran_id" => $order_id,  
        "cus_name" => $_POST['name'],
        "cus_email" => $_POST['email'],
        "cus_add1" => $address,
        "cus_phone" => $phone,
        "success_url" => "http://localhost/agro/payment.php?action=success&order_id=$order_id",
        "fail_url"    => "http://localhost/agro/payment.php?action=fail",
        "cancel_url"  => "http://localhost/agro/payment.php?action=cancel",
        "signature_key" => $signature_key
    );

    // Send user to Aamarpay
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $payment_url);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($curl);
    curl_close($curl);

    echo $result; 
    exit;
}


// ----------------------------
// STEP 3: SUCCESS PAGE
// ----------------------------
if(isset($_GET['action']) && $_GET['action'] == "success") {
    $order_id = $_GET['order_id'];

    mysqli_query($conn, "UPDATE orders SET status='completed' WHERE order_id='$order_id'");

    echo "<h2>✅ Payment Successful</h2>";
    echo "<p>Your Order ID: <b>$order_id</b></p>";
    exit;
}

// ----------------------------
// STEP 4: FAIL PAGE
// ----------------------------
if(isset($_GET['action']) && $_GET['action'] == "fail") {
    echo "<h2>❌ Payment Failed</h2>";
    exit;
}

// ----------------------------
// STEP 5: CANCEL PAGE
// ----------------------------
if(isset($_GET['action']) && $_GET['action'] == "cancel") {
    echo "<h2>⚠️ Payment Canceled</h2>";
    exit;
}

?>
<?php
// ----------------------------
// CONFIGURATION
// ----------------------------
$store_id      = "aamarpaytest";      // Aamarpay Sandbox ID
$signature_key = "your_signature_key"; // Aamarpay Sandbox Signature Key
$payment_url   = "https://sandbox.aamarpay.com/index.php";

// ----------------------------
// DATABASE CONNECTION
// ----------------------------
$conn = mysqli_connect("localhost", "root", "", "agfms");
if(!$conn){ die("DB Connection Failed"); }

// ----------------------------
// STEP 1: SHOW PAYMENT FORM
// ----------------------------
if(!isset($_POST['pay_now']) && !isset($_GET['action'])) {
?>
    <h2>Checkout</h2>
    <form method="POST">
        Amount: <input type="text" name="amount" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Phone: <input type="text" name="phone" required><br><br>
        Address: <input type="text" name="address" required><br><br>
        Product ID: <input type="number" name="product_id" required><br><br>
        Buyer ID: <input type="number" name="buyer_id" required><br><br>
        Quantity: <input type="number" name="qty" required><br><br>

        <button type="submit" name="pay_now">Pay with bKash / Rocket / Nagad</button>
    </form>

<?php
exit;
}

// ----------------------------
// STEP 2: PROCESS PAYMENT
// ----------------------------
if(isset($_POST['pay_now'])) {

    // Save order in database
    $buyer_id   = $_POST['buyer_id'];
    $product_id = $_POST['product_id'];
    $qty        = $_POST['qty'];
    $phone      = $_POST['phone'];
    $address    = $_POST['address'];

    mysqli_query($conn, "
        INSERT INTO orders (buyer_id, product_id, quantity, status, delivery_address, phone_number)
        VALUES ('$buyer_id', '$product_id', '$qty', 'pending', '$address', '$phone')
    ");

    $order_id = mysqli_insert_id($conn); // last inserted order id

    // Prepare payment request
    $data = array(
        "store_id" => $store_id,
        "amount" => $_POST['amount'],
        "payment_type" => "VISA",
        "currency" => "BDT",
        "tran_id" => $order_id,  
        "cus_name" => $_POST['name'],
        "cus_email" => $_POST['email'],
        "cus_add1" => $address,
        "cus_phone" => $phone,
        "success_url" => "http://localhost/agro/payment.php?action=success&order_id=$order_id",
        "fail_url"    => "http://localhost/agro/payment.php?action=fail",
        "cancel_url"  => "http://localhost/agro/payment.php?action=cancel",
        "signature_key" => $signature_key
    );

    // Send user to Aamarpay
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $payment_url);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($curl);
    curl_close($curl);

    echo $result; 
    exit;
}


// ----------------------------
// STEP 3: SUCCESS PAGE
// ----------------------------
if(isset($_GET['action']) && $_GET['action'] == "success") {
    $order_id = $_GET['order_id'];

    mysqli_query($conn, "UPDATE orders SET status='completed' WHERE order_id='$order_id'");

    echo "<h2>✅ Payment Successful</h2>";
    echo "<p>Your Order ID: <b>$order_id</b></p>";
    exit;
}

// ----------------------------
// STEP 4: FAIL PAGE
// ----------------------------
if(isset($_GET['action']) && $_GET['action'] == "fail") {
    echo "<h2>❌ Payment Failed</h2>";
    exit;
}

// ----------------------------
// STEP 5: CANCEL PAGE
// ----------------------------
if(isset($_GET['action']) && $_GET['action'] == "cancel") {
    echo "<h2>⚠️ Payment Canceled</h2>";
    exit;
}

?>

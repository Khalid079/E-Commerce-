<?php 
session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "agfms");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// USER REGISTRATION
if (isset($_POST["register"])) {
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $role = $_POST["role"];

    // Check if username already exists
    $check_sql = "SELECT * FROM users WHERE username='$username'";
    $check_result = $conn->query($check_sql);
    if ($check_result->num_rows > 0) {
        echo "<script>alert('Username already exists! Please choose another.');</script>";
    } else {
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registration Successful! Your username is: $username');</script>";
        } else {
            echo "<script>alert('Error: Could not register user.');</script>";
        }
    }
}

// USER LOGIN
if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["role"] = $user["role"];
            header("Location: main.php");
            exit;
        } else {
            echo "<script>alert('Invalid Password!');</script>";
        }
    } else {
        echo "<script>alert('User Not Found!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Agro Marketplace</title>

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
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav .logo {
            display: flex;
            align-items: center;
            font-size: 26px;
            font-weight: 700;
        }

        nav .logo img {
            width: 55px;
            margin-right: 10px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 35px;
            font-size: 17px;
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

        /* HERO SECTION */
        .hero {
            width: 100%;
            background: url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6') center/cover;
            padding: 140px 50px;
            color: white;
            text-shadow: 1px 1px 10px #000;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 700;
            max-width: 650px;
        }

        .hero p {
            font-size: 22px;
            max-width: 500px;
            margin-top: 10px;
        }

        /* FORMS */
        .container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 60px auto;
            max-width: 1000px;
        }

        .box {
            background: white;
            width: 45%;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            animation: fadeIn 0.5s ease;
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            font-size: 24px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 18px;
            background: #2e7d32;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.25s;
        }

        button:hover {
            background: #256428;
            transform: scale(1.03);
        }

        /* FOOTER */
        footer {
            margin-top: 70px;
            background: #2e7d32;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 16px;
            letter-spacing: .5px;
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px);} 
            to { opacity: 1; transform: translateY(0);} 
        }

        @media(max-width: 768px) {
            .container { flex-direction: column; width: 90%; }
            .box { width: 100%; }
            nav ul { display: none; }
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
            <li><a href="#">HOME</a></li>
            <li><a href="#">ABOUT US</a></li>
            <li><a href="#">PRODUCE</a></li>
            <li><a href="#">REPORTS</a></li>
        </ul>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <h1>Connecting Farmers & Buyers in a Modern Digital Marketplace</h1>
        <p>Buy fresh, local, and organic produce directly from trusted farmers across Bangladesh.</p>
    </section>

    <!-- FORMS -->
    <div class="container">
        
        <!-- REGISTER -->
        <div class="box">
            <h2>Create Account</h2>
            <form method="post">
                <input type="text" name="username" placeholder="Enter Username" required>
                <input type="password" name="password" placeholder="Create Password" required>
                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="farmer">Farmer - I want to sell my product</option>
                    <option value="buyer">Buyer - I want to buy fresh product</option>
                </select>
                <button type="submit" name="register">Register</button>
            </form>
        </div>

        <!-- LOGIN -->
        <div class="box">
            <h2>Login</h2>
            <form method="post">
                <input type="text" name="username" placeholder="Your Username" required>
                <input type="password" name="password" placeholder="Your Password" required>
                <button type="submit" name="login">Login</button>
            </form>
        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        © 2025 Agro Farm Marketplace • Green University of Bangladesh
    </footer>

</body>
</html>


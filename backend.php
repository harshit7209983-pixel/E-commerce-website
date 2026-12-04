<?php
// Database Connection & Request Handler (PHP + MySQL)
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "shopease_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "register") {
        $name = $conn->real_escape_string($_POST["full_name"]);
        $email = $conn->real_escape_string($_POST["email"]);
        $phone = $conn->real_escape_string($_POST["phone"]);
        $password = password_hash($_POST["password"], PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (full_name, email, phone, password_hash) VALUES ('$name', '$email', '$phone', '$password')";
        if ($conn->query($sql)) {
            echo "<script>alert('Registration successful!'); window.location='login.html';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } elseif ($action === "login") {
        $email = $conn->real_escape_string($_POST["email"]);
        $password = $_POST["password"];
        $res = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($res && $row = $res->fetch_assoc()) {
            if (password_verify($password, $row["password_hash"])) {
                echo "<script>alert('Login successful!'); window.location='index.html';</script>";
            } else {
                echo "<script>alert('Invalid password'); window.location='login.html';</script>";
            }
        } else {
            echo "<script>alert('User not found'); window.location='login.html';</script>";
        }
    } elseif ($action === "checkout") {
        echo "<script>alert('Order placed successfully! Thank you for shopping with ShopEase.'); window.location='index.html';</script>";
    }
}
$conn->close();
?>

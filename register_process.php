<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); // Show any PHP errors

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $contact = $_POST['contact'];
    $city = $_POST['city'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashed password
    $gender = $_POST['gender'];

    // Check if username exists
    $check = $conn->prepare("SELECT id FROM customers WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Username already exists! Please choose another.'); window.location.href='login.php';</script>";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO customers (fullname, username, contact, city, email, password, gender) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $fullname, $username, $contact, $city, $email, $password, $gender);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful! You can now login.'); window.location.href='login.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $check->close();
    $stmt->close();
    $conn->close();
}
?>

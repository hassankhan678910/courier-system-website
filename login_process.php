<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM customers WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            header("Location: index.html"); // redirect after login
            exit();
        } else {
            echo "<script>alert('Incorrect Password!'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Username does not exist!'); window.location.href='login.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

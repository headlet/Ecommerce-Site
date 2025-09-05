<?php
session_start(); 
include("../partials/connect.php");

if(isset($_POST['signin'])){
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format";
        header("Location: ../customerlogin.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT id, name, email, password, status FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])) {
            if ($row['status'] !== 'active') {
                $_SESSION['error'] = "Your account is not active. Please contact support.";
                header("Location: ../customerlogin.php");
                exit();
            }

            // Success → set login session
            $_SESSION['customer_id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['name'] = $row['name'];

            header("Location: ../index.php");
            exit();
        } else {
            $_SESSION['error'] = "Incorrect password.";
            header("Location: ../customerlogin.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Email not found.";
        header("Location: ../customerlogin.php");
        exit();
    }
}

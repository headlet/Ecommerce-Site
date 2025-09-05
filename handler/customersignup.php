<?php
session_start();
include("../partials/connect.php");

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to validate email
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate password strength
function is_valid_password($password) {
    // At least 8 characters, 1 uppercase, 1 lowercase, 1 number
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[a-z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize input
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate input
    $errors = [];
    $field_errors = [];

    if (empty($name)) {
        $errors[] = "Please enter your name.";
        $field_errors['name'] = "Please enter your name.";
    }

    if (empty($email)) {
        $errors[] = "Please enter your email address.";
        $field_errors['email'] = "Please enter your email address.";
    } elseif (!is_valid_email($email)) {
        $errors[] = "Please enter a valid email address (e.g. user@example.com).";
        $field_errors['email'] = "Please enter a valid email address (e.g. user@example.com).";
    }

    if (empty($password)) {
        $errors[] = "Please enter a password.";
        $field_errors['password'] = "Please enter a password.";
    } elseif (!is_valid_password($password)) {
        $errors[] = "Password must be at least 8 characters and include uppercase, lowercase, and a number.";
        $field_errors['password'] = "Password must be at least 8 characters and include uppercase, lowercase, and a number.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
        $field_errors['confirm_password'] = "Passwords do not match.";
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $errors[] = "An account with this email already exists. Please use a different email or log in.";
        $field_errors['email'] = "An account with this email already exists.";
    }
    $stmt->close();

    // If errors, store in session and redirect back
    if (!empty($errors)) {
        $_SESSION['signup_errors'] = $errors;
        $_SESSION['signup_field_errors'] = $field_errors;
        $_SESSION['signup_old'] = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address
        ];
        $redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : (isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : 'index.php');
        header('Location: ../customersignup.php?redirect=' . urlencode($redirect_url));
        exit();
    }

    // Success: register user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO customers (name, email, phone, address, password, status) VALUES (?, ?, ?, ?, ?, 'active')");
    $stmt->bind_param("sssss", $name, $email, $phone, $address, $hashed_password);
    if ($stmt->execute()) {
        $customer_id = $conn->insert_id;
        $_SESSION['customer_id'] = $customer_id;
        $_SESSION['email'] = $email;
        $_SESSION['name'] = $name;
        $redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : (isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : 'index.php');
        unset($_SESSION['redirect_after_login']);
        unset($_SESSION['signup_errors'], $_SESSION['signup_field_errors'], $_SESSION['signup_old']);
        header('Location: ../' . $redirect_url);
        exit();
    } else {
        $_SESSION['signup_errors'] = ["Registration failed. Please try again later."];
        $_SESSION['signup_old'] = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address
        ];
        $redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : (isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : 'index.php');
        header('Location: ../customersignup.php?redirect=' . urlencode($redirect_url));
        exit();
    }
}
$conn->close();
?>
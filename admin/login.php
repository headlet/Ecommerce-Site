<?php
session_start();
include("../partials/connect.php");

if(isset($_POST['adminlogin'])){
    $username = $_POST['email'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM admins WHERE username='$username'";
    $results = $conn->query($sql);

    if (!$results) {
        $error = "Database query failed: " . $conn->error;
    } else {
        $final = $results->fetch_assoc();
        if ($final && $password === $final['password']) {
            $_SESSION['admin_id'] = $final['id'];
            $_SESSION['admin_username'] = $final['username'];
            header('location: index.php');
            exit();
        } else {
            $error = "Invalid credentials";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Urban Wearables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header img {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
        }
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
        }
        .btn-login {
            background: #717fe0;
            border: none;
            padding: 0.75rem;
            border-radius: 8px;
            width: 100%;
            font-weight: 600;
            margin-top: 1rem;
        }
        .btn-login:hover {
            background: #5a67d8;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="../images/icons/logo-01.png" alt="Urban Wearables Logo">
            <h2>Admin Login</h2>
            <p class="text-muted">Enter your credentials to access the admin panel</p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Username or Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <button type="submit" name="adminlogin" class="btn btn-primary btn-login">Login</button>
        </form>
        
        <div class="text-center mt-3">
            <a href="../index.php" class="text-decoration-none">Return to Store</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
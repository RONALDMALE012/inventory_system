<?php
session_start();
include 'config.php';

$error = "";

if (isset($_POST['login'])) {

    // Get form data safely
    $email = trim($_POST['Email']);
    $password = $_POST['Password'];

    // ✅ Use prepared statement (secure)
    $stmt = $conn->prepare("SELECT * FROM users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // ✅ Verify hashed password
        if (password_verify($password, $user['Password'])) {

            // ✅ Store session
            $_SESSION['ID'] = $user['ID'];
            $_SESSION['Email'] = $user['Email'];
            $_SESSION['Role'] = $user['role'];

            // ✅ Redirect based on role
            if ($user['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } elseif ($user['role'] == 'staff') {
                header("Location: staff_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit();

        } else {
            $error = "❌ Wrong password!";
        }

    } else {
        $error = "❌ User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login System</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(to right, #1e3c72, #2a5298);
    height: 100vh;
}

.login-card {
    border-radius: 15px;
}

.logo {
    font-weight: bold;
    color: #2a5298;
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card login-card shadow p-4" style="width: 400px;">
    
    <h3 class="text-center mb-3 logo">Inventory System</h3>
    <p class="text-center text-muted">Login to continue</p>

    <!-- Error Message -->
    <?php if ($error != "") { ?>
        <div class="alert alert-danger text-center">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <!-- Login Form -->
    <form method="POST">

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="Email" class="form-control" placeholder="Enter email" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="Password" class="form-control" placeholder="Enter password" required>
        </div>

        <button name="login" class="btn btn-primary w-100 mt-5">
            Login
        </button>

    </form>
    Don't have Account?<a href="index.php" class="btn btn-outline-secondary btn-custom mt-5s">
        <i class="bi bi-house"></i> Signup
    </a>

    <div class="text-center mt-3">
        <small class="text-muted">Inventory Management System</small>
    </div>

</div>

</body>
</html>
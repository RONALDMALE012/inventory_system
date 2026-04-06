<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging Out</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            font-family: Arial, sans-serif;
        }

        .logout-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .logout-icon {
            font-size: 50px;
            color: #e74c3c;
        }

        .btn-custom {
            width: 100%;
            margin-top: 15px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="logout-box">

    <div class="logout-icon">
        <i class="bi bi-box-arrow-right"></i>
    </div>

    <h3 class="mt-3">You have been logged out</h3>
    <p class="text-muted">Thank you for using Civil Aviation Authority System</p>

    <a href="login.php" class="btn btn-primary btn-custom">
        <i class="bi bi-box-arrow-in-right"></i> Login Again
    </a>

    Don't have Account?<a href="index.php" class="btn btn-outline-secondary btn-custom">
        <i class="bi bi-house"></i> Signup
    </a>

</div>

<!-- Auto redirect after 5 seconds -->
<script>
    setTimeout(function() {
        window.location.href = "login.php";
    }, 5000);
</script>

</body>
</html>
<?php
session_start();
//if (!isset($_SESSION['user_id'])) {
   // header("Location: login.php");
//}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styling -->
    <style>
        body {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: white;
        }

        .sidebar {
            height: 100vh;
            background: #0d1b2a;
            padding-top: 20px;
        }

        .sidebar a {
            color: #ccc;
            display: block;
            padding: 10px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #1b263b;
            color: white;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .topbar {
            background: #0d1b2a;
            padding: 10px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4 class="text-center">Admin</h4>
            <a href="department.php">Departments</a>
            <a href="staff.php">Staff</a>
            <a href="supplier.php">Suppliers</a>
            <a href="item.php">Items</a>
            <a href="order.php">Orders</a>
            <a href="sales.php">Sales</a>
            <a href="logout.php">Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">

            <!-- Topbar -->
            <div class="topbar d-flex justify-content-between align-items-center">
                <h3>Inventory System</h3>
                <span>Welcome Admin</span>
            </div>

            <!-- Cards -->
            <div class="row mt-4">

                <div class="col-md-3">
                    <div class="card bg-primary text-white p-3">
                        <h5>Total Staff</h5>
                        <h2></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-success text-white p-3">
                        <h5>Total Items</h5>
                        <h2></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-warning text-dark p-3">
                        <h5>Orders</h5>
                        <h2></h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-danger text-white p-3">
                        <h5>Suppliers</h5>
                        <h2></h2>
                    </div>
                </div>

            </div>

            <!-- Table Section -->
            <div class="card mt-4 p-3 bg-light text-dark">
                <h4>Recent Orders</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>

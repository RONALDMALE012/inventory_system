<?php
session_start();
include 'config.php';

// ADD ORDER
if (isset($_POST['order'])) {
    $orderdate = $_POST['orderdate'];
    $deliverydate = $_POST['deliverydate'];
    $modeofshipment = $_POST['modeofshipment'];

    $conn->query("INSERT INTO orders (Order_Date, Delivery_Date, Mode_of_Shipment)
    VALUES ('$orderdate', '$deliverydate', '$modeofshipment')");
}

// DELETE ORDER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM orders WHERE OrderID=$id");
}

// UPDATE ORDER
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $orderdate = $_POST['orderdate'];
    $deliverydate = $_POST['deliverydate'];
    $modeofshipment = $_POST['modeofshipment'];

    $conn->query("UPDATE orders SET 
        Order_Date='$orderdate',
        Delivery_Date='$deliverydate',
        Mode_of_Shipment='$modeofshipment'
        WHERE OrderID=$id
    ");
}

$result = $conn->query("SELECT * FROM orders");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(to right, #141e30, #243b55);
    color: white;
}

.sidebar {
    height: 100vh;
    background: #0d1b2a;
    padding-top: 20px;
    position: fixed;
    width: 220px;
}

.sidebar a {
    color: #ccc;
    display: block;
    padding: 12px 15px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #1b263b;
    color: white;
}

.main {
    margin-left: 230px;
    padding: 20px;
}

.container-box {
    background: white;
    color: black;
    padding: 20px;
    border-radius: 15px;
    margin-top: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.btn-custom {
    border-radius: 20px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center text-white">Admin</h4>
    <a href="department.php">Departments</a>
    <a href="staff.php">Staff</a>
    <a href="supplier.php">Suppliers</a>
    <a href="item.php">Items</a>
    <a href="order.php">Orders</a>
    <a href="sales.php">Sales</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2 class="text-center">Order Management</h2>

<div class="container-box">

<!-- ADD FORM -->
<form method="POST" class="row g-3">

    <div class="col-md-4">
        <label>Order Date</label>
        <input type="date" name="orderdate" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Delivery Date</label>
        <input type="date" name="deliverydate" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>Mode of Shipment</label>
        <input type="text" name="modeofshipment" class="form-control" required>
    </div>

    <div class="col-md-12">
        <button name="order" class="btn btn-primary btn-custom mt-2">
            +Add Order
        </button>
    </div>

</form>

<hr>
<div>
    <h3>All Order Details</h3>
</div>

<!-- TABLE -->
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Order Date</th>
    <th>Delivery Date</th>
    <th>Shipment</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['OrderID']; ?></td>
    <td><?php echo $row['Order_Date']; ?></td>
    <td><?php echo $row['Delivery_Date']; ?></td>
    <td><?php echo $row['Mode_of_Shipment']; ?></td>

    <td>
        <!-- UPDATE BUTTON -->
        <button class="btn btn-success btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#edit<?php echo $row['OrderID']; ?>">
            Update
        </button>

        <!-- DELETE -->
        <a href="?delete=<?php echo $row['OrderID']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this order?')">
           Delete
        </a>
    </td>
</tr>

<!-- MODAL -->
<div class="modal fade" id="edit<?php echo $row['OrderID']; ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

    <form method="POST">

        <div class="modal-header">
            <h5 class="modal-title">Update Order</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <input type="hidden" name="id" value="<?php echo $row['OrderID']; ?>">

            <div class="mb-3">
                <label>Order Date</label>
                <input type="date" name="orderdate"
                       value="<?php echo $row['Order_Date']; ?>"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Delivery Date</label>
                <input type="date" name="deliverydate"
                       value="<?php echo $row['Delivery_Date']; ?>"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Mode of Shipment</label>
                <input type="text" name="modeofshipment"
                       value="<?php echo $row['Mode_of_Shipment']; ?>"
                       class="form-control">
            </div>

        </div>

        <div class="modal-footer">
            <button type="submit" name="update" class="btn btn-primary">
                Save Changes
            </button>
        </div>

    </form>

    </div>
  </div>
</div>

<?php } ?>

</tbody>
</table>

</div>
</div>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
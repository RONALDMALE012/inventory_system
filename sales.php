<?php
session_start();
include 'config.php';

// ADD SALE
if (isset($_POST['add'])) {

    $stmt = $conn->prepare("INSERT INTO sales 
    (Sale_Date, Quantity_Sold, Purchase_Price, Delivery_Date) 
    VALUES (?, ?, ?, ?)");

    $stmt->bind_param(
        "siss",
        $_POST['saledate'],
        $_POST['quantity'],
        $_POST['purchprice'],
        $_POST['deldate']
    );

    $stmt->execute();
}

// DELETE SALE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM sales WHERE SaleID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// UPDATE SALE
if (isset($_POST['update'])) {

    $stmt = $conn->prepare("UPDATE sales SET 
        Sale_Date=?,
        Quantity_Sold=?,
        Purchase_Price=?,
        Delivery_Date=?
        WHERE SaleID=?");

    $stmt->bind_param(
        "sissi",
        $_POST['saledate'],
        $_POST['quantity'],
        $_POST['purchprice'],
        $_POST['deldate'],
        $_POST['id']
    );

    $stmt->execute();
}

// FETCH SALES
$sales = $conn->query("SELECT * FROM sales");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sale Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
body {
    background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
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
    padding: 12px;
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

.box {
    background: white;
    color: black;
    padding: 20px;
    border-radius: 15px;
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

<h2 class="text-center">Sale Management</h2>

<div class="box">

<!-- ADD FORM -->
<form method="POST" class="row g-2">

    <div class="col-md-3">
        <input type="date" name="saledate" class="form-control" required>
    </div>

    <div class="col-md-3">
        <input type="number" name="quantity" class="form-control" placeholder="Quantity Sold" required>
    </div>

    <div class="col-md-3">
        <input type="number" name="purchprice" class="form-control" placeholder="Purchase Price" required>
    </div>

    <div class="col-md-3">
        <input type="date" name="deldate" class="form-control" required>
    </div>

    <div class="col-md-12 mt-2">
        <button name="add" class="btn btn-primary btn-custom">+Add Sale</button>
    </div>

</form>

<hr>
<div>
    <h3>All Company Sales </h3>
</div>

<!-- TABLE -->
<table class="table table-bordered text-center align-middle">

<thead class="table-dark">
<tr>
    <th>SaleID</th>
    <th>Sale Date</th>
    <th>Quantity</th>
    <th>Purchase Price</th>
    <th>Delivery Date</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row = $sales->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['SaleID']; ?></td>
    <td><?php echo $row['Sale_Date']; ?></td>
    <td><?php echo $row['Quantity_Sold']; ?></td>
    <td><?php echo $row['Purchase_Price']; ?></td>
    <td><?php echo $row['Delivery_Date']; ?></td>

    <td>
        <button class="btn btn-success btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#edit<?php echo $row['SaleID']; ?>">
            Update
        </button>

        <a href="?delete=<?php echo $row['SaleID']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this sale?')">
           Delete
        </a>
    </td>
</tr>

<!-- MODAL -->
<div class="modal fade" id="edit<?php echo $row['SaleID']; ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

    <form method="POST">

      <div class="modal-header">
        <h5 class="modal-title">Edit Sale</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-2">

        <input type="hidden" name="id" value="<?php echo $row['SaleID']; ?>">

        <div class="col-md-6">
            <input type="date" name="saledate" class="form-control"
                value="<?php echo $row['Sale_Date']; ?>">
        </div>

        <div class="col-md-6">
            <input type="number" name="quantity" class="form-control"
                value="<?php echo $row['Quantity_Sold']; ?>">
        </div>

        <div class="col-md-6">
            <input type="number" name="purchprice" class="form-control"
                value="<?php echo $row['Purchase_Price']; ?>">
        </div>

        <div class="col-md-6">
            <input type="date" name="deldate" class="form-control"
                value="<?php echo $row['Delivery_Date']; ?>">
        </div>

      </div>

      <div class="modal-footer">
        <button name="update" class="btn btn-success">Save Changes</button>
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

</body>
</html>
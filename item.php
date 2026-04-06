<?php
session_start();
include 'config.php';

/* ================= ADD ITEM ================= */
if (isset($_POST['additem'])) {
    $stmt = $conn->prepare("
        INSERT INTO item 
        (ItemName, Category, Year_of_Stock, Country_of_Origin, Cost_Price, Sale_Price, Quantity_in_Stock)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssddi",
        $_POST['name'],
        $_POST['category'],
        $_POST['year'],
        $_POST['country'],
        $_POST['costprice'],
        $_POST['saleprice'],
        $_POST['quantity']
    );

    $stmt->execute();
}

/* ================= DELETE ITEM ================= */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM item WHERE ItemCode=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
}

/* ================= UPDATE ITEM ================= */
if (isset($_POST['update'])) {
    $stmt = $conn->prepare("
        UPDATE item SET 
        ItemName=?,
        Category=?,
        Year_of_Stock=?,
        Country_of_Origin=?,
        Cost_Price=?,
        Sale_Price=?,
        Quantity_in_Stock=?
        WHERE ItemCode=?
    ");

    $stmt->bind_param(
        "sssssddi",
        $_POST['name'],
        $_POST['category'],
        $_POST['year'],
        $_POST['country'],
        $_POST['costprice'],
        $_POST['saleprice'],
        $_POST['quantity'],
        $_POST['id']
    );

    $stmt->execute();
}

/* ================= FETCH ITEMS ================= */
$result = $conn->query("SELECT * FROM item");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Item Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(to right, #141e30, #243b55);
    color: white;
}

.sidebar {
    height: 100vh;
    width: 220px;
    position: fixed;
    background: #0d1b2a;
    padding: 20px;
}

.sidebar a {
    display: block;
    color: #ccc;
    padding: 10px;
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

<h2 class="text-center">Item Management</h2>

<div class="container-box">

<!-- ADD ITEM -->
<form method="POST" class="row g-2 mb-3">

<div class="col-md-3">
<input type="text" name="name" class="form-control" placeholder="Item Name" required>
</div>

<div class="col-md-3">
<input type="text" name="category" class="form-control" placeholder="Category" required>
</div>

<div class="col-md-3">
<input type="text" name="year" class="form-control" placeholder="Year" required>
</div>

<div class="col-md-3">
<input type="text" name="country" class="form-control" placeholder="Country" required>
</div>

<div class="col-md-3">
<input type="text" name="costprice" class="form-control" placeholder="Cost Price" required>
</div>

<div class="col-md-3">
<input type="text" name="saleprice" class="form-control" placeholder="Sale Price" required>
</div>

<div class="col-md-3">
<input type="text" name="quantity" class="form-control" placeholder="Quantity" required>
</div>

<div class="col-md-12">
<button name="additem" class="btn btn-primary bt-custom">+Add Item</button>
</div>
<div>
    <h3>All Items</h3>
</div>

</form>

<hr>

<!-- TABLE -->
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Year</th>
<th>Country</th>
<th>Cost</th>
<th>Sale</th>
<th>Qty</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>

<td><?php echo $row['ItemCode']; ?></td>
<td><?php echo $row['ItemName']; ?></td>
<td><?php echo $row['Category']; ?></td>
<td><?php echo $row['Year_of_Stock']; ?></td>
<td><?php echo $row['Country_of_Origin']; ?></td>
<td><?php echo $row['Cost_Price']; ?></td>
<td><?php echo $row['Sale_Price']; ?></td>
<td><?php echo $row['Quantity_in_Stock']; ?></td>

<td>

<!-- UPDATE BUTTON -->
<button class="btn btn-success btn-sm"
data-bs-toggle="modal"
data-bs-target="#editModal"
onclick="openModal(
'<?php echo $row['ItemCode']; ?>',
'<?php echo $row['ItemName']; ?>',
'<?php echo $row['Category']; ?>',
'<?php echo $row['Year_of_Stock']; ?>',
'<?php echo $row['Country_of_Origin']; ?>',
'<?php echo $row['Cost_Price']; ?>',
'<?php echo $row['Sale_Price']; ?>',
'<?php echo $row['Quantity_in_Stock']; ?>'
)">
Update
</button>

<a href="?delete=<?php echo $row['ItemCode']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete item?')">
Delete
</a>

</td>

</tr>
<?php } ?>

</tbody>
</table>

</div>
</div>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="editModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Update Item</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form method="POST">

<input type="hidden" name="id" id="id">

<input type="text" name="name" id="name" class="form-control mb-2" placeholder="Item Name">
<input type="text" name="category" id="category" class="form-control mb-2">
<input type="text" name="year" id="year" class="form-control mb-2">
<input type="text" name="country" id="country" class="form-control mb-2">
<input type="text" name="costprice" id="costprice" class="form-control mb-2">
<input type="text" name="saleprice" id="saleprice" class="form-control mb-2">
<input type="text" name="quantity" id="quantity" class="form-control mb-2">

<button name="update" class="btn btn-primary w-100">Save Changes</button>

</form>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openModal(id, name, category, year, country, cost, sale, qty) {
    document.getElementById("id").value = id;
    document.getElementById("name").value = name;
    document.getElementById("category").value = category;
    document.getElementById("year").value = year;
    document.getElementById("country").value = country;
    document.getElementById("costprice").value = cost;
    document.getElementById("saleprice").value = sale;
    document.getElementById("quantity").value = qty;
}
</script>

</body>
</html>
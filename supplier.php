<?php
session_start();
include 'config.php';

/* ================= ADD SUPPLIER ================= */
if (isset($_POST['addsupplier'])) {
    $stmt = $conn->prepare("INSERT INTO supplier (Name, Address, Contact_Person) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['name'], $_POST['address'], $_POST['Contact_Person']);
    $stmt->execute();
}

/* ================= DELETE SUPPLIER ================= */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM supplier WHERE SupplierID=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
}

/* ================= UPDATE SUPPLIER ================= */
if (isset($_POST['update'])) {
    $stmt = $conn->prepare("
        UPDATE supplier 
        SET Name=?, Address=?, Contact_Person=? 
        WHERE SupplierID=?
    ");
    $stmt->bind_param(
        "sssi",
        $_POST['name'],
        $_POST['address'],
        $_POST['Contact_Person'],
        $_POST['id']
    );
    $stmt->execute();
}

/* ================= FETCH DATA ================= */
$result = $conn->query("SELECT * FROM supplier");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Supplier Management</title>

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

<h2 class="text-center">Supplier Management</h2>

<div class="container-box">

<!-- ADD SUPPLIER -->
<form method="POST" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="name" class="form-control" placeholder="Supplier Name" required>
    </div>

    <div class="col-md-4">
        <input type="text" name="address" class="form-control" placeholder="Address" required>
    </div>

    <div class="col-md-4">
        <input type="text" name="Contact_Person" class="form-control" placeholder="Contact Person" required>
    </div>

    <div class="col-md-12">
        <button name="addsupplier" class="btn btn-primary mt-2 btn-custom">+Add Supplier</button>
    </div>
</form>

<hr>
<div>
    <h3>All Suppliers</h3>
</div>

<!-- TABLE -->
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Address</th>
    <th>Contact Person</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>

<td><?php echo $row['SupplierID']; ?></td>
<td><?php echo $row['Name']; ?></td>
<td><?php echo $row['Address']; ?></td>
<td><?php echo $row['Contact_Person']; ?></td>

<td>

<!-- UPDATE BUTTON -->
<button class="btn btn-success btn-sm"
data-bs-toggle="modal"
data-bs-target="#editModal"
onclick="openEditModal(
    '<?php echo $row['SupplierID']; ?>',
    '<?php echo $row['Name']; ?>',
    '<?php echo $row['Address']; ?>',
    '<?php echo $row['Contact_Person']; ?>'
)">
Update
</button>

<!-- DELETE -->
<a href="?delete=<?php echo $row['SupplierID']; ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete supplier?')">
Delete
</a>

</td>

</tr>
<?php } ?>

</tbody>
</table>

</div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="editModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Update Supplier</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form method="POST">

<input type="hidden" name="id" id="edit-id">

<div class="mb-2">
<label>Name</label>
<input type="text" name="name" id="edit-name" class="form-control">
</div>

<div class="mb-2">
<label>Address</label>
<input type="text" name="address" id="edit-address" class="form-control">
</div>

<div class="mb-2">
<label>Contact Person</label>
<input type="text" name="Contact_Person" id="edit-contact" class="form-control">
</div>

<button name="update" class="btn btn-primary w-100">
Save Changes
</button>

</form>

</div>

</div>
</div>
</div>

<!-- ================= SCRIPT ================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openEditModal(id, name, address, contact) {
    document.getElementById("edit-id").value = id;
    document.getElementById("edit-name").value = name;
    document.getElementById("edit-address").value = address;
    document.getElementById("edit-contact").value = contact;
}
</script>

</body>
</html>
<?php
session_start();
include 'config.php';

// ADD
if (isset($_POST['add'])) {
    $name = $_POST['name'];

    $stmt = $conn->prepare("INSERT INTO department (Department_Name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM department WHERE Department_ID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];

    $stmt = $conn->prepare("UPDATE department SET Department_Name=? WHERE Department_ID=?");
    $stmt->bind_param("si", $name, $id);
    $stmt->execute();
}

$result = $conn->query("SELECT * FROM department");
?>

<!DOCTYPE html>
<html>
<head>
<title>Department Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
body {
    background: linear-gradient(to right, #141e30, #243b55);
    color: white;
}

/* SIDEBAR */
.sidebar {
    height: 100vh;
    width: 220px;
    position: fixed;
    background: #0d1b2a;
    padding-top: 20px;
}

.sidebar h4 {
    color: white;
    text-align: center;
    margin-bottom: 20px;
}

.sidebar a {
    display: block;
    color: #ccc;
    padding: 12px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #1b263b;
    color: white;
}

/* MAIN CONTENT */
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
    <h4>Admin</h4>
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

<h2 class="text-center">Department Management</h2>

<div class="container-box">

<!-- ADD -->
<form method="POST" class="row mb-3">
    <div class="col-md-8">
        <input type="text" name="name" class="form-control" placeholder="Department Name" required>
    </div>
    <div class="col-md-4">
        <button name="add" class="btn btn-primary w-100">Add</button>
    </div>
</form>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Department Name</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['Department_ID']; ?></td>
    <td><?php echo $row['Department_Name']; ?></td>
    <td>

        <!-- UPDATE BUTTON -->
        <button class="btn btn-success btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#editModal<?php echo $row['Department_ID']; ?>">
            Update
        </button>

        <!-- DELETE -->
        <a href="?delete=<?php echo $row['Department_ID']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this department?')">
           Delete
        </a>

    </td>
</tr>

<!-- MODAL -->
<div class="modal fade" id="editModal<?php echo $row['Department_ID']; ?>">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST">

      <div class="modal-header">
        <h5 class="modal-title">Edit Department</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="id" value="<?php echo $row['Department_ID']; ?>">

        <input type="text" name="name"
               value="<?php echo $row['Department_Name']; ?>"
               class="form-control" required>
      </div>

      <div class="modal-footer">
        <button name="update" class="btn btn-success">Save Changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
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
</div>

</body>
</html>
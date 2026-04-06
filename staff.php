<?php
session_start();
include 'config.php';

// ADD STAFF
if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO staff 
    (StaffName, Sex, DOB, Marital_Status, Next_Of_Kin, Salary_Scale, Department_ID) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssi",
        $_POST['name'],
        $_POST['sex'],
        $_POST['dob'],
        $_POST['marital_status'],
        $_POST['nextofkin'],
        $_POST['salary'],
        $_POST['department_ID']
    );

    $stmt->execute();
}

// DELETE STAFF (SECURE)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM staff WHERE StaffID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// UPDATE STAFF
if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE staff SET 
        StaffName=?, Sex=?, DOB=?, Marital_Status=?, 
        Next_Of_Kin=?, Salary_Scale=?, Department_ID=? 
        WHERE StaffID=?");

    $stmt->bind_param("ssssssii",
        $_POST['name'],
        $_POST['sex'],
        $_POST['dob'],
        $_POST['marital_status'],
        $_POST['nextofkin'],
        $_POST['salary'],
        $_POST['department_ID'],
        $_POST['id']
    );

    $stmt->execute();
}

// FETCH STAFF
$staff = $conn->query("
SELECT staff.*, department.Department_Name 
FROM staff 
LEFT JOIN department 
ON staff.Department_ID = department.Department_ID
");

// FETCH DEPARTMENTS
$departments = $conn->query("SELECT * FROM department");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Management</title>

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

<h2 class="text-center">Staff Management</h2>

<div class="box">

<!-- ADD FORM -->
<form method="POST" class="row g-2">

    <div class="col-md-3">
        <input type="text" name="name" class="form-control" placeholder="Name" required>
    </div>

    <div class="col-md-2">
        <select name="sex" class="form-control" required>
            <option value="">Gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>
    </div>

    <div class="col-md-2">
        <input type="date" name="dob" class="form-control" required>
    </div>

    <div class="col-md-2">
        <input type="text" name="marital_status" class="form-control" placeholder="Marital">
    </div>

    <div class="col-md-3">
        <input type="text" name="nextofkin" class="form-control" placeholder="Next of Kin">
    </div>

    <div class="col-md-2">
        <input type="text" name="salary" class="form-control" placeholder="Salary">
    </div>

    <div class="col-md-3">
        <select name="department_ID" class="form-control" required>
            <option value="">Department</option>
            <?php while($d = $departments->fetch_assoc()) { ?>
                <option value="<?php echo $d['Department_ID']; ?>">
                    <?php echo $d['Department_Name']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-2">
        <button name="add" class="btn btn-primary btn-custom mt-5">+Add Staff</button>
    </div>

</form>

<hr>

<h3>All Staff Members</h3>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-bordered text-center align-middle">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Sex</th>
    <th>DOB</th>
    <th>Marital</th>
    <th>Next of Kin</th>
    <th>Salary</th>
    <th>Department</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php while($row = $staff->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['StaffID']; ?></td>
<td><?php echo $row['StaffName']; ?></td>
<td><?php echo $row['Sex']; ?></td>
<td><?php echo $row['DOB']; ?></td>
<td><?php echo $row['Marital_Status']; ?></td>
<td><?php echo $row['Next_Of_Kin']; ?></td>
<td><?php echo $row['Salary_Scale']; ?></td>
<td><?php echo $row['Department_Name']; ?></td>

<td>

<!-- UPDATE BUTTON -->
<button class="btn btn-success btn-sm"
    data-bs-toggle="modal"
    data-bs-target="#editModal<?php echo $row['StaffID']; ?>">
    Update
</button>

<!-- DELETE -->
<a href="?delete=<?php echo $row['StaffID']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this staff?')">
   Delete
</a>

</td>
</tr>

<!-- MODAL -->
<div class="modal fade" id="editModal<?php echo $row['StaffID']; ?>">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <form method="POST">

      <div class="modal-header">
        <h5 class="modal-title">Edit Staff</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-2">

        <input type="hidden" name="id" value="<?php echo $row['StaffID']; ?>">

        <div class="col-md-6">
            <input type="text" name="name" class="form-control"
                value="<?php echo $row['StaffName']; ?>" required>
        </div>

        <div class="col-md-6">
            <select name="sex" class="form-control" required>
                <option <?php if($row['Sex']=="Male") echo "selected"; ?>>Male</option>
                <option <?php if($row['Sex']=="Female") echo "selected"; ?>>Female</option>
            </select>
        </div>

        <div class="col-md-6">
            <input type="date" name="dob" class="form-control"
                value="<?php echo $row['DOB']; ?>" required>
        </div>

        <div class="col-md-6">
            <input type="text" name="marital_status" class="form-control"
                value="<?php echo $row['Marital_Status']; ?>">
        </div>

        <div class="col-md-6">
            <input type="text" name="nextofkin" class="form-control"
                value="<?php echo $row['Next_Of_Kin']; ?>">
        </div>

        <div class="col-md-6">
            <input type="text" name="salary" class="form-control"
                value="<?php echo $row['Salary_Scale']; ?>">
        </div>

        <div class="col-md-12">
            <select name="department_ID" class="form-control" required>

                <?php 
                $dept2 = $conn->query("SELECT * FROM department");
                while($d = $dept2->fetch_assoc()) { 
                ?>

                <option value="<?php echo $d['Department_ID']; ?>"
                    <?php if($d['Department_ID'] == $row['Department_ID']) echo "selected"; ?>>
                    <?php echo $d['Department_Name']; ?>
                </option>

                <?php } ?>

            </select>
        </div>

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
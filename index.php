<?php
session_start();
include 'config.php';
// ADD USER (FIXED ERROR HERE)
if (isset($_POST['add_user'])) {
    $email = $_POST['Email'];
    $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);
    $role = $_POST['Role'];

    mysqli_query($conn, "INSERT INTO users (email, password, role)
    VALUES ('$email', '$password', '$role')");
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE ID='$id'");
}

// FETCH USERS
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY ID DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    min-height: 100vh;
}

.page-title {
    color: white;
    margin: 20px 0;
}

.box {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.user-card {
    border-radius: 15px;
    padding: 20px;
    background: #f8fafc;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.user-card:hover {
    transform: translateY(-5px);
}

.icon {
    font-size: 40px;
    color: #2a5298;
}
</style>
</head>

<body>

<div class="container mt-4">

    <div class="page-title">
        <h2>👤 User Management</h2>
        <p>Manage system users and roles</p>
    </div>

    <div class="box">

        <!-- ADD USER FORM -->
        <form method="POST">
            <div class="row">

                <div class="col-md-4">
                    <label>Email</label>
                    <input type="email" name="Email" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Password</label>
                    <input type="password" name="Password" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Role</label>
                    <select name="Role" class="form-control">
                        <option value="admin">Admin</option>
                        <option value="pilot">Pilot</option>
                        <option value="inspector">Inspector</option>
                        <option value="operator">Operator</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" name="add_user" class="btn btn-primary w-100">
                        <i class="bi bi-person-plus"></i> Add
                    </button>
                </div>

            </div>
        </form>

        <hr>

        <!-- TOGGLE BUTTONS -->
        <div class="mb-3">
            <button class="btn btn-dark btn-sm" onclick="showTable()">Table View</button>
            <button class="btn btn-secondary btn-sm" onclick="showGrid()">Grid View</button>
        </div>

        <!-- TABLE VIEW -->
        <div id="tableView">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php mysqli_data_seek($result, 0); while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['ID']; ?></td>
                        <td><?php echo $row['Email']; ?></td>
                        <td>
                            <span class="badge bg-info text-dark">
                                <?php echo ucfirst($row['Role']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="?delete=<?php echo $row['ID']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this user?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- GRID VIEW -->
        <div id="gridView" style="display:none;">
            <div class="row">
                <?php mysqli_data_seek($result, 0); while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-4 mb-3">
                    <div class="user-card text-center">

                        <i class="bi bi-person-circle icon"></i>

                        <h5 class="mt-2"><?php echo $row['Email']; ?></h5>

                        <span class="badge bg-primary">
                            <?php echo ucfirst($row['Role']); ?>
                        </span>

                        <div class="mt-3">
                            <a href="?delete=<?php echo $row['ID']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this user?')">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </div>

                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

    </div>
</div>

<script>
function showGrid() {
    document.getElementById("gridView").style.display = "block";
    document.getElementById("tableView").style.display = "none";
}

function showTable() {
    document.getElementById("gridView").style.display = "none";
    document.getElementById("tableView").style.display = "block";
}
</script>

</body>
</html>
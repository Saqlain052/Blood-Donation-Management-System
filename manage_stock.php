<?php
include 'db.php';

// Insert stock logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units_available'];

    // Prevent duplicate blood group
    $check = "SELECT * FROM blood_stock WHERE blood_group = '$blood_group'";
    $exists = $conn->query($check);
    if ($exists->num_rows > 0) {
        $msg = "This blood group already exists.";
    } else {
        $insert = "INSERT INTO blood_stock (blood_group, units_available) VALUES ('$blood_group', '$units')";
        if ($conn->query($insert) === TRUE) {
            $msg = "Stock added successfully.";
        } else {
            $msg = "Error: " . $conn->error;
        }
    }
}

// Fetch updated stock
$sql = "SELECT * FROM blood_stock ORDER BY blood_group ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Blood Stock</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
</head>
<body>
 <nav>
        <div class="logo">
        <a><img src="health-care.ico" height="60px" width="60px" alt="logo" >Admin Panel</a>
        </div>
        <ul class="navbar-menu">
           
            <li><a href="read_requestBlood.php"><i class="fa-solid fa-hand-holding-droplet"></i> Pending Requests </a></li>
            <li><a href="request_completed.php"><i class="fa-solid fa-award"></i>Request History</a></li>
            <li><a href="manage_stock.php"><i class="fa-solid fa-truck-droplet"></i> Manage Stock </a></li>
            <li><a href="read_donors.php"><i class="fa-solid fa-award"></i> Donor Details </a></li>
            <li><a href="home.html"><i class="fa-solid fa-truck-droplet"></i> Logout </a></li>
          </ul>
        </nav>
           
<div class="container mt-5">
    <h3 class="text-center mb-4 text-danger">Blood Stock Availability</h3>

    <?php if (isset($msg)): ?>
        <div class="alert alert-info text-center"><?= $msg ?></div>
    <?php endif; ?>

    <!-- Insert Form -->
    <form method="POST" class="row g-3 mb-4 bg-light p-3 rounded">
        <div class="col-md-5">
            <label class="form-label">Blood Group</label>
            <select class="form-select" name="blood_group" required>
                <option value="" disabled selected>Select</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>
        </div>

        <div class="col-md-5">
            <label class="form-label">Units Available</label>
            <input type="number" name="units_available" class="form-control" min="0" required>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-danger w-100">Add Stock</button>
        </div>
    </form>

    <!-- Stock Table -->
    <table class="table table-bordered table-striped text-center">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Blood Group</th>
                <th>Units Available</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['blood_group'] ?></td>
            <td><?= $row['units_available'] ?></td>
            <td>
                <a href="update_stock.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Update</a>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="4">No stock data found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>

<?php $conn->close(); ?>


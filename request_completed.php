<?php
include 'db.php';

$sql = "SELECT * FROM blood_requests WHERE status = 'done'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Done Requests</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
</head>
<body >
<nav>
<div class="logo">
        <a><img src="health-care.ico" height="60px" width="60px" alt="logo" >Admin Panel</a>
        </div>
        <ul class="navbar-menu">
            <li><a href="read_requestBlood.php"><i class="fa-solid fa-bell"></i> Pending Requests </a></li>
            <li><a href="request_completed.php"><i class="fa-solid fa-clock-rotate-left"></i> Request History</a></li>
            <li><a href="manage_stock.php"><i class="fa-solid fa-truck-droplet"></i> Manage Stock </a></li>
             <li><a href="read_donors.php"><i class="fa-solid fa-users"></i> Donor List </a></li>
            <li><a href="home.html"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout </a></li>
            </ul>
        </nav>


    <h2 class="text-center my-3">Done Blood Requests</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Blood Type</th>
                <th>Phone</th>
                <th>Time</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['blood_type'] ?></td>
                <td><?= $row['phone_No'] ?></td>
                <td><?= $row['request_date'] ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>

<?php $conn->close(); ?>

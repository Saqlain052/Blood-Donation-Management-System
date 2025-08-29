<?php
include 'db.php';

$sql = "SELECT id, name, blood_group, phone, last_donation_date, created_at FROM donors ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Records</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<!-- Navigation Bar -->
<nav>
    <div class="logo">
        <a><img src="health-care.ico" height="60px" width="60px" alt="logo">Admin Panel</a>
    </div>
    <ul class="navbar-menu">
        <li><a href="read_requestBlood.php"><i class="fa-solid fa-bell"></i> Pending Requests </a></li>
         <li><a href="request_completed.php"><i class="fa-solid fa-clock-rotate-left"></i> Request History</a></li>
        <li><a href="read_donors.php"><i class="fa-solid fa-users"></i> Donor List</a></li>
        <li><a href="manage_stock.php"><i class="fa-solid fa-truck-droplet"></i> Manage Stock </a></li>
        <li><a href="home.html"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
    </ul>
</nav>

<div class="container mt-5">
    <h3 class="text-center mb-4">Donor Records</h3>

    <table class="table table-bordered table-striped">
        <tr class="bg-danger text-white">
            <th>ID</th>
            <th>Name</th>
            <th>Blood Group</th>
            <th>Phone</th>
            <th>Last Donation Date</th>
            <th>Eligibility</th>
            <th>Registered On</th>
            <th>Action</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Eligibility check: 90 days = eligible
                $eligible = "Not Eligible";
                if ($row['last_donation_date']) {
                    $days = (strtotime(date("Y-m-d")) - strtotime($row['last_donation_date'])) / (60 * 60 * 24);
                    if ($days >= 90) {
                        $eligible = "Eligible";
                    }
                } else {
                    $eligible = "Eligible";
                }

                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["blood_group"] . "</td>";
                echo "<td>" . $row["phone"] . "</td>";
                echo "<td>" . $row["last_donation_date"] . "</td>";
                echo "<td>" . $eligible . "</td>";
                echo "<td>" . $row["created_at"] . "</td>";
                echo "<td>
                    <a href='edit_donor.php?id=" . $row["id"] . "' class='btn btn-warning btn-sm me-1'><i class='fa-solid fa-pen-to-square'></i></a>
                    <a href='delete_donor.php?id=" . $row["id"] . "' class='btn btn-danger btn-sm'><i class='fa-solid fa-trash'></i></a>
                </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8' class='text-center'>No donor records found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>

<?php
$conn->close();
?>

<?php include 'db.php';

$sql = "SELECT id, name, phone_No, blood_type, request_date FROM blood_requests ORDER BY request_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Requests</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
</head>
<body>

<!-- Navigation Bar -->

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

<div class="container mt-5">
<h3 class="text-center mb-4">Blood Requests</h3>

<table class="table table-bordered table-striped">
<tr class="bg-danger text-white">
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Blood Type</th>
<th>Request Date</th>
<th>Action </th>
</tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["phone_No"] . "</td>";
        echo "<td>" . $row["blood_type"] . "</td>";
        echo "<td>" . $row["request_date"] . "</td>";
        echo "<td>
        <a href='done_request.php?id=".$row["id"]."' class='btn btn-success btn-sm me-1' id='done' onclick ='textChanged()' >Done</a>
        <a href='delete_request.php?id=".$row["id"]."' class='btn btn-danger btn-sm'>Delete</a>
           </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No requests found</td></tr>";
        }
        ?>
    </table>
</div>
<script src="function.js"></script>
</body>
</html>

<?php
$conn->close();
?>
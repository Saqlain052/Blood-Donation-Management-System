<?php include 'db.php';
$id = $_GET['id'];

$sql = "UPDATE blood_requests SET status = 'Done' WHERE id= '$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: request_completed.php");
    exit;
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
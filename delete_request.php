<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM blood_requests WHERE id = '$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: read_requestBlood.php");
    exit;
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
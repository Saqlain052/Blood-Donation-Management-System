<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $blood_type = $_POST['blood_type'];
    $phone = $_POST['phone_No'];

    $sql = "INSERT INTO blood_requests (name, blood_type, phone_No) VALUES ('$name', '$blood_type', '$phone')";

    if ($conn->query($sql) === TRUE) {
     echo "Form Submitted Successfully";
        
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>

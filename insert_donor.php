<?php
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $last_donation = $_POST['last_donation']; 

    $sql = "INSERT INTO donors (name, blood_group, phone, last_donation_date) 
            VALUES ('$name', '$blood_group', '$phone', '$last_donation')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Donor added successfully!');
          window.location.href = 'thankyou.html';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>

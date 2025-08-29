<?php
include 'db.php';

$id = $_GET['id'];

// Fetch donor record
$sql = "SELECT * FROM donors WHERE id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
} else {
    echo "Donor not found!";
    exit;
}

// Update logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $last_donation = $_POST['last_donation_date'];

    $update = "UPDATE donors SET name='$name', blood_group='$blood_group', phone='$phone', last_donation_date='$last_donation' WHERE id='$id'";

    if ($conn->query($update) === TRUE) {
        header("Location: read_donors.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Donor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2 class="text-center mb-4 text-danger">Edit Donor Details</h2>
    <form method="POST" class="bg-light p-4 rounded" style="max-width:600px; margin:auto;">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="name" value="<?= $row['name'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Blood Group</label>
            <select class="form-select" name="blood_group" required>
                <option value="">Select Blood Group</option>
                <?php
                $groups = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];
                foreach ($groups as $group) {
                    $selected = ($group == $row['blood_group']) ? "selected" : "";
                    echo "<option value='$group' $selected>$group</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="tel" class="form-control" name="phone" value="<?= $row['phone'] ?>" pattern="03[0-9]{2}-[0-9]{7}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Last Donation Date</label>
            <input type="date" class="form-control" name="last_donation_date" value="<?= $row['last_donation_date'] ?>">
        </div>

        <button type="submit" class="btn btn-primary">Update Donor</button>
        <a href="read_donorDetails.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</body>
</html>

<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM blood_stock WHERE id='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $units = $_POST['units_available'];
    $update = "UPDATE blood_stock SET units_available='$units' WHERE id='$id'";
    if ($conn->query($update) === TRUE) {
        header("Location: manage_stock.php");
        exit;
    } else {
        echo "Error updating stock: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2 class="text-center text-danger mb-4">Update Blood Stock</h2>
    <form method="POST" class="bg-light p-4 rounded" style="max-width:500px; margin:auto;">
        <div class="mb-3">
            <label class="form-label">Blood Group</label>
            <input type="text" class="form-control" value="<?= $row['blood_group'] ?>" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Units Available</label>
            <input type="number" class="form-control" name="units_available" value="<?= $row['units_available'] ?>" required min="0">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="manage_stock.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</body>
</html>

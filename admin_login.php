<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

   
    if ($username === "admin" && $password === "admin123") {
        
        header("Location: admin_panel.html");
        exit();
    } else {
        echo "<script>alert('Incorrect username or password'); window.location.href='admin_login.html';</script>";
    }
}
?>

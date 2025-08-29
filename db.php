<?php
$servername= "localhost";
$username="root";
$password = "";
$database = "blood";

$conn = new mysqli("localhost","root","","blood",3307);

if($conn->connect_error){
    die("Connection Failed" .$conn->connect_error);
}
?>
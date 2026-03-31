<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "sipsab";

//create connection
$conn = mysqli_connect($servername, $username, $password, $database);

//check connection
if ($conn->connect_error) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
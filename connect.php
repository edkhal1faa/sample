<?php
$host = "localhost";
$username = "myapp_piscos@localhost";
$password = "user1234";
$database = "myapp_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Error in connection" . mysqli_connect_error());
}
else{
    // echo "Connection successfull";
}

?>
<?php 

$servername = "Localhost";
$username = "root";
$password = "";
$database = "student_db";

$conn = new mysqli($servername,$username,$password,$database);

if($conn->connect_error){
    die("Connection Failed :" . $conn->connect_error);
}
else {
    echo "Database Conencted Successfully!!!";
}

?>
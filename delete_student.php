<?php 
include 'db_connect.php';

if (isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM students WHERE id=$id";

    if($conn->query($sql) === TRUE){
        echo "<p style='color: red;'>Student deleted successfully!</p>";
        echo "<a href='view_students.php'>Go Back</a>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $conn->close();
    }
?>
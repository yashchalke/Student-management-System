<?php 

include "db_connect.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $course = $_POST["course"];

    $sql = "Insert into students (name,email,course) values ('$name','$email','$course')";

    if($conn->query($sql) == TRUE){
        echo "Student Added Successfully !!";
    }
    else {
        echo "<p style='color: red;'> Error : " . $sql . "</br>" . $conn->error . "</p>";
    }

    $conn->close();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h2>Add Student Details</h2>
    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" required><br><br>

        <button type="submit">Add Student</button>
    </form>
</body>
</html>
<?php 

include "db_connect.php";

$sql = "SELECT * FROM students";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
    <head>
        <title> View Students </title>
</head>
    <body>
        <h2> Students Table </h2>
        <table border="1" cellpadding="8">
            <tr>
                <th>id</th>
                <th>name</th>
                <th>email</th>
                <th>course</th>
                <th>action</th>
            </tr>
            <?php 
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                     echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['email']."</td>
                        <td>".$row['course']."</td>
                        <td>
                           <a href='edit_student.php?id=".$row['id']."'>Edit</a> | <a href='delete_student.php?id=".$row['id']."' 
                           onclick=\return confirm('Are you sure?');\>Delete</a>
                        </td>
                      </tr>";
                };

                $conn->close();
            }
            ?>
        <table>
</body>
</html>
    
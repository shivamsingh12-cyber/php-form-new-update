<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>show data </title>
</head>
<?php
$con=mysqli_connect('localhost','root','','crud');
$sql="select * from user";
$result=mysqli_query($con,$sql);
?>
<body>
    <table border="1">
        <caption>show data <a href='form.php'>Add</a></caption>
        <tbody>
            <tr>
                <th>Name</th>
                <th>age</th>
                <th>course</th>
                <th>gender</th>
                <th>city</th>
                <th>filename</th>
                <th>Action</th>
            </tr>
      
        <?php
while ($row=mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>".$row['fname']."</td>";
    echo "<td>".$row['age']."</td>";
    echo "<td>".$row['course']."</td>";
    echo "<td>".$row['gender']."</td>";
    echo "<td>".$row['city']."</td>";
    echo "<td> <img src='images/".$row['filename']."' width='100' height='100'></td>";
    echo "<td> <a href='update.php?id=".$row['id']."'>Edit</a> <a href='delete.php?id=".$row['id']."'>Delete</a></td></tr>";

}
        ?>
        
        </tbody>
    </table>
    <?php

    ?>
</body>
</html>
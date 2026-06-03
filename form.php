<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>form saving</title>
</head>
<body>
  <table>
    <tbody>
      <form  method="post" enctype="multipart/form-data">
        <tr>
          <th>Name</th>
          <td><input type="text" name="name" placeholder="Enter Name"></td>
        </tr>
        <tr>
          <th>Age</th>
          <td><input type="number" name="age" placeholder="Enter Age"></td>
        </tr>
        <tr>
          <th>Course</th>
          <td>
            <select name="course" >
            <option value="mca">MCA</option>
            <option value="bsc">BSC</option>
            <option value="btech">Btech</option>
          </select>
          </td>
        </tr>
        <tr>
          <th>Gender</th>
          <td>
           Male <input type="radio" name="gen" value="male">
           Female <input type="radio" name="gen" value="female">
        </td>
        </tr>
        <tr>
          <th>Image</th>
          <td><input type="file" name="image"></td>
        </tr>
        <tr>
          <th>City</th>
          <td>
            Mysuru<input type="checkbox" name="city" value="mysuru">
            Banglore<input type="checkbox" name="city" value="banglore">
            Mumbai<input type="checkbox" name="city" value="mumbai">
          </td>
        </tr>
        <tr>
          <td>
            <input type="submit" value="submit" name="submit">
          </td>
        </tr>
      </form>
    </tbody>
  </table>

  <?php
if(isset($_POST['submit'])){
  if(isset($_FILES['image'])){
    $tmpname=$_FILES['image']['tmp_name'];
    $filename=$_FILES['image']['name'];
    move_uploaded_file($tmpname,"images/".$filename);
    $name=$_POST['name'];
    $age=$_POST['age'];
    $course=$_POST['course'];
    $gen=$_POST['gen'];
    $city=$_POST['city'];
    $con=mysqli_connect('localhost','root','','crud');
    if(!$con){
      die("It isn't connected");
    }
    $sql="insert into user values('null','$name','$age','$course','$gen','$city','$filename')";
    $result=mysqli_query($con,$sql);
    if($result){
     header('location:showdata.php');
    }
    else
      echo "your data not saved";
  }
}
  ?>
</body>
</html>
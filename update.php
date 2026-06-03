    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form saving</title>
    </head>
    <body>
        <?php
            $con=mysqli_connect('localhost','root','','crud');
        if(!$con){
        die("It isn't connected");
        }
        $getid=$_GET['id'];
    if(isset($_GET['id'])){

        $sql="select * from user where id=".$getid."";
        $result=mysqli_query($con,$sql);
        while ($row=mysqli_fetch_assoc($result)) {
            echo ' <table>
        <tbody>
        <form  method="post" enctype="multipart/form-data">
            <tr>
            <th>Name</th>
            <td><input type="text" name="name" value='.$row['fname'].' placeholder="Enter Name"></td>
            </tr>
            <tr>
            <th>Age</th>
            <td><input type="number" name="age" value='.$row['age'].' placeholder="Enter Age"></td>
            </tr>
            <tr>
            <th>Course</th>
            <td>
                <select name="course" >
                <option value="mca"'.(($row['course']=="mca")?"selected":"").'>MCA</option>
                <option value="bsc" '.(($row['course']=="bsc")?"selected":"").'>BSC</option>
                <option value="btech" '.(($row['course']=="btech")?"selected":"").'>Btech</option>
            </select>
            </td>
            </tr>
            <tr>
            <th>Gender</th>
            <td>
            Male <input type="radio" name="gen" value="male" '.(($row['gender']=="male")?"checked":"").'>
            Female <input type="radio" name="gen" value="female" '.(($row['gender']=="female")?"checked":"").'>
            </td>
            </tr>
            <tr>
            <th>Image</th>
            <td><input type="file" name="image"></td>
            </tr>
            <tr>
            <th>City</th>
            <td>
                Mysuru<input type="checkbox" name="city" value="mysuru" '.(($row['city']=="mysuru")?"checked":"").'>
                Banglore<input type="checkbox" name="city" value="banglore" '.(($row['city']=="banglore")?"checked":"").'>
                Mumbai<input type="checkbox" name="city" value="mumbai" '.(($row['city']=="mumbai")?"checked":"").'>
            </td>
            </tr>
            <tr>
            <td>
                <input type="submit" value="submit" name="submit">
            </td>
            </tr>
        </form>
        </tbody>
    </table>';
        }
    
    }
    ?>
    


    </body>
    <?php
    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $age=$_POST['age']; 
        $course=$_POST['course'];
        $city=$_POST['city'];
        $gen=$_POST['gen'];

        $filename = $_FILES['image']['name'];
        $tmpname  = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmpname, "images/".$filename);
        
        $sql="update user set fname='$name',age='$age',course='$course',gender='$gen',city='$city',filename='$filename'  where id='$getid'";
        $res=mysqli_query($con,$sql);
        if($res){
            header('location:showdata.php');
        }
        else echo "not updqated";
    }
    ?>
    </html>
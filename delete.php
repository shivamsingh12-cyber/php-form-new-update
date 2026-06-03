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

        $sql="delete from user where id=".$getid."";
        $result=mysqli_query($con,$sql);
        if($result){
            header('location:showdata.php');
        }
        else{
            echo "alert('your record has not been deleted')";
            }  
   
    
    }
    ?>
    


    </body>
   
    </html>
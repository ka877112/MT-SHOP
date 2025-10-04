<?php
include 'db.php';
if(isset($_POST['submit']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    
 
    $sql="insert into usersignup(name,email,password)values('$name','$email','$password')";
if(mysqli_query($con,$sql))
{
    echo "<script>alert('you've signed in succesfully!')</script>";
    echo"<script>window.open('index.html','_self')</script>";
}
else
{
    echo"error:"($con);
}
mysqli_close($con);
}
?>
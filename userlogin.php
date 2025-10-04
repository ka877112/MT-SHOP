<?php
include 'db.php';
if(isset($_POST['submit']))
{
    $text=$_POST['text'];
    $email=$_POST['email'];
    
    $sql1="insert into userlogin(text,email)values('$text','$email')";
if(mysqli_query($con,$sql))
{
    echo"<script>alert('you've loged in succesfully!')</script>";
    echo"<script>window.open('index.html','_self')</script>";
}
else
{
    echo"error:"($con);
}
mysqli_close($con);
}
?>
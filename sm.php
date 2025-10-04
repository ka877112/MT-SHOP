<?php
include 'db.php';
if(isset($_POST['submit']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $subject=$_POST['subject'];
    $message=$_POST['message'];
 
    $sql="insert into sendmail(name,email,subject,message)values('$name','$email','$subject','$message')";
if(mysqli_query($con,$sql))
{
    echo "<script>alert('your record inserted succesfully!')</script>";
    echo"<script>window.open('contact-us.html','_self')</script>";
}
else
{
    echo"error:"($con);
}
mysqli_close($con);
}
?>
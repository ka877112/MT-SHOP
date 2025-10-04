<?php
$servername="localhost";
$username="root";
$password="";
$database="mt shop";
$con=mysqli_connect($servername,$username,$password,$database);
if(!$con)
{
    die("error detected"($con));
}
?>
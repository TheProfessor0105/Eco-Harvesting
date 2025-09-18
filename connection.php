























<?php
$server="localhost:3307";
$user="root";
$pass="";
$database="ecoharvest";
$conn=mysqli_connect($server,$user,$pass,$database);
if(!$conn)
{
    echo "not successful connection <br>";
}
?>
<?php 
$host='localhost';
$user='root';  //use your database username here default is root for xampp
$pass='';    //use your database password here default is empty for xampp
$db='company';

$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error){
    die("connection failed: ".$conn->connect_error);
}
?>
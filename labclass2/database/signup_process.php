<?php
include 'dbconnection.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fullname = $_POST['fullname'];
$email=$_POST['email'];
$username=$_POST['username'];
$imagename=$_FILES['profilepicture']['name'];
try{
    
    $insert_sql="INSERT INTO user(fullname,email,username,password,profpicId,created_date)VALUES(:name,:email,:username,:password,:profpicId,:created_date)";
    $stmt = $dbconnection->prepare($insert_sql);
    $stmt->bindParam(':name',$fullname);
    $stmt->bindParam(':email',$email);  
}
 
}
?>
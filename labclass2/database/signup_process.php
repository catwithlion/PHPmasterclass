<?php
include 'dbconnection.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fullname = $_POST['fullname'];
$email=$_POST['email'];
$username=$_POST['username'];
$imagename=$_FILES['profilepicture']['name'];
$created_date = date('Y-m-d H:i:s');
try{
    
    $insert_sql="INSERT INTO user(fullname,email,username,password,profpicId,created_date)VALUES(:name,:email,:username,:password,:profpicId,:created_date)";
    $stmt = $dbconnection->prepare($insert_sql);
    $stmt->bindParam(':name',$fullname);
    $stmt->bindParam(':email',$email);  
    $stmt->bindParam(':username',$username);
    $stmt->bindParam(':profpicId',$imagename);
    $stmt->bindParam(':created_date', $created_date);
    echo "user registration successful";
} 
catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}
 
}
?>
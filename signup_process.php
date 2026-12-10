<?php
include 'dbconnection.php';
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullname = $_POST['fullname'];
$email=$_POST['email'];
$username=$_POST['username'];
$imagename=$_FILES['profilepicture']['name'];
$created_date = date('Y-m-d H:i:s');
$password=$_POST['password'];
 echo "the sign up started ";
try{
   
    $insertSQL="INSERT INTO usertable(fullname,email,username,password,profpicId,created_date)
    VALUES(:name,:email,:username,:password,:profpicId,:created_date)";
    $stmt = $dbconnection->prepare($insertSQL);
    $stmt->bindParam(':name',$fullname);
    $stmt->bindParam(':email',$email);  
    $stmt->bindParam(':username',$username);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt->bindParam(':profpicId',$imagename);
    $stmt->bindParam(':created_date', $created_date);
    $stmt->execute();
    $_SESSION['message']="user registration successful";
    header("Location: signup.php");

} 
    
catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}
 
}else{
    echo"Error request method";
}
?>
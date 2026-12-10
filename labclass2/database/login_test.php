<?php
include 'dbconnection.php';
session_start();
if($_SERVER['REQUEST_METHOD']==="POST"){
    $username=$_POST['username'];
    $password=$_POST['password'];
    try{
        $selectSQL="SELECT* FROM usertable WHERE username=:name AND password=:password";
        $stmt=$dbconnection->prepare($selectSQL);
        $stmt->bindParam(':name',$username);
        $stmt->bindParam(':password',$password);
        $stmt->execute();
        if($stmt->rowCount()>0){
         header("locatio:index.php");
echo"succesfully login";
exit();
        }

else{
    $_SESSION['error']="wrong password or user name ,TRY Again!";
    header("Location:login.php");
echo "wrong user name or password";
    }

}
catch (PDOException $error){
echo "Error" .$error ->getMessage();
}
}
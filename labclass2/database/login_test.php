<?php
include 'dbconnection.php';
if($_SERVER['REQUEST_METHOD']==="POST"){
    $username=$_POST['username'];
    $password=$_POST['password'];
    try{
        $selectSQL="SELLECT* FROM usertable WHERE username=:name AND password=:password";
        $stmt=$dbconnection->prepare($selectSQL);
        $stmt->bindParam(':name',$username);
        $stmt->bindParam(':password',$password);
        $stmt->execute();
        if($stmt->rowCount()>0){
echo"succesfully login";
        }
else{
echo "wrong user name or password";
    }

}
catch (PDOException $error){
echo "Error" .$error ->getMessage();
}
}
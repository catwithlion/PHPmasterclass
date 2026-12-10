<?php
$host ="localhost";
$username="root";
$password="";
$dbname="myfristdbxampp";
try{
    $dbconnection=new PDO("mysql:host:$host;dbname: $dbname",$username,$password);
 $insert_sql="INSERT INTO person(name,id)VALUES(?,?)";
$statement =$dbconnection->prepare($insert_sql);
 $statement->bindValue(1,"Bacha");
  $statement->bindValue(2,"09389uh");

$statement->execute();
if($statement->rowCount()>0){
echo"persons info has been succesfully saved";
}
else{
    echo"persons info has not been succesfully saved";
}
}
catch(PDOException $error){
echo"db didn't created succesfully". $error->getMessage();
echo"<br>db didn't created succesfully". $error->getFile();
echo"<br>db didn't created succesfully". $error->getLine();
}
<?php
$host ="localhost";
$username="root";
$password=" ";
$dbname="myfristdbxampp";
try{
    $dbconnection=new PDO("mysql:host:$host;dbname: $dbname",$username,$password);
echo("database is succe...");
}
catch(PDOException $error){
echo"db didn't created succesfully". $error->getMessage();
echo"<br>db didn't created succesfully". $error->getFile();
echo"<br>db didn't created succesfully". $error->getLine();
}
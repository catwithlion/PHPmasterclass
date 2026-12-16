<?php
include 'header.php';
include 'dbconnection.php';
$sql = "SELECT * FROM usertable";
$stmt = $dbconnection->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
 
<h1>this is user manegement page</h1>
<table class="table">
  <tr>
    <td>id</td>
    <td>fullname</td>
    <td>email</td>
    <td>username</td>
    <td>password</td>
    <td>actions</td>
  </tr>
</table>

<?php
foreach ($users as $row) {
    echo "<tr>
    <td>".$row['id']."</td>
    <td>".$row['fullname']."</td>
    <td>".$row['email']."</td>
    <td>".$row['username']."</td>
    <td>
    <a href='useredit.php?id=".$row['email']."' class='btn btn-info'>Edit</a></td>
    <a href='' class='btn btn-danger'>Delete</a>
    </td>
 </tr";
}
include 'footer.php';?>


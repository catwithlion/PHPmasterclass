<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class ="alert alert-info">
        <p>
        <?php
        session_start();
        if (isset($_SESSION['message'])){
            echo $_SESSION['message'];
        }
       
?> </p>
<div class="alert alert-danger">
    <p>
        <?php
        if(isset($_SESSION['error'])){
            echo $_SESSION['error'];
        }
  unset($_SESSION['error']);
  unset($_SESSION['message']);
  ?>
  </p>

</div>
    </div>
    <form action="signup_process.php" method="post" enctype="multipart/form-data" >

<label for="">Full name</label>
<input type="text" name="fullname">
<label for="">Email</label>
<input type="email" name="email">   
<label for="">Username</label>
<input type="text" name="username">
<label for="">Profile Picture</label>
<input type="file" name="profilepicture">
<label for="password">password</label>
<input type="password" name="password"id="password">


<button type="signup">sign up</button>
    </form>

</body>
</html>
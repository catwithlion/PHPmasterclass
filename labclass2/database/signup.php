<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="./database/signup_process.php" method="post" enctype="multipart/form-data" >
<label for="">Full name</label>
<input type="text" name="fullname">
<label for="">Email</label>
<input type="email" name="email">   
<label for="">Username</label>
<input type="text" name="username">
<label for="">Profile Picture</label>
<input type="file" name="profilepicture">


<button type="submit">Submit</button>
    </form>

</body>
</html>
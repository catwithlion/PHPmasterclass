<?php
session_start();

// Read flash messages once, then clear them
$message = $_SESSION['message'] ?? null;
$error   = $_SESSION['error'] ?? null;
unset($_SESSION['message'], $_SESSION['error']);

// Small helper for safe output
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
</head>
<body>

    <?php if ($message): ?>
        <div class="alert alert-info">
            <p><?= e($message) ?></p>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <p><?= e($error) ?></p>
        </div>
    <?php endif; ?>

    <form action="signup_process.php" method="post" enctype="multipart/form-data">

        <label for="fullname">Full name</label>
        <input type="text" id="fullname" name="fullname" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="profilepicture">Profile picture</label>
        <input type="file" id="profilepicture" name="profilepicture" accept="image/*">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" minlength="8" required>

        <button type="submit">Sign up</button>
    </form>

</body>
</html>
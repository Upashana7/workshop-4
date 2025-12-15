<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>User Registration</h2>
    
    <?php
    if (isset($_GET['error'])) {
        echo '<div class="message error">' . htmlspecialchars($_GET['error']) . '</div>';
    }
    if (isset($_GET['success'])) {
        echo '<div class="message success">' . htmlspecialchars($_GET['success']) . '</div>';
    }
    ?>

    <form action="register.php" method="POST">
        Name:<br>
        <input type="text" name="name" value="<?= htmlspecialchars($_GET['name'] ?? '') ?>"><br>

        Email:<br>
        <input type="text" name="email" value="<?= htmlspecialchars($_GET['email'] ?? '') ?>"><br>

        Password:<br>
        <input type="password" name="password"><br>

        Confirm Password:<br>
        <input type="password" name="confirm"><br>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>

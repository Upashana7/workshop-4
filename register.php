<?php
$file = "users.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        header("Location: registration.php?error=All+fields+are+required.&name=" . urlencode($name) . "&email=" . urlencode($email));
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: registration.php?error=Invalid+email+format.&name=" . urlencode($name));
        exit;
    }

    if ($password !== $confirm) {
        header("Location: registration.php?error=Passwords+do+not+match.&name=" . urlencode($name) . "&email=" . urlencode($email));
        exit;
    }

    $users = json_decode(file_get_contents($file), true);

    foreach ($users as $user) {
        if ($user['email'] === $email) {
            header("Location: registration.php?error=Email+already+registered.&name=" . urlencode($name));
            exit;
        }
    }

    $users[] = [
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ];

    file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

    header("Location: registration.php?success=Registration+successful!");
    exit;
}
?>

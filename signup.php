<?php
// Simple sign-up form for the demo app.
// Saves users to users.json in the same folder (no database needed).

$errors = [];
$success = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    $file  = __DIR__ . '/users.json';
    $users = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    if (!is_array($users)) {
        $users = [];
    }

    foreach ($users as $u) {
        if (strcasecmp($u['email'], $email) === 0) {
            $errors[] = 'This email is already registered.';
            break;
        }
    }

    if (!$errors) {
        $users[] = [
            'name'       => $name,
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
        $success = 'Sign-up successful! Welcome, ' . $name . '.';
        $name = $email = '';
    }
}

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f4f8; display: flex; justify-content: center; padding-top: 60px; }
        .box { background: #fff; padding: 30px; border-radius: 8px; width: 320px; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        h2 { margin-top: 0; }
        label { display: block; margin-top: 12px; font-size: 14px; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 18px; width: 100%; padding: 10px; background: #2563eb; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .error { color: #b91c1c; font-size: 14px; }
        .success { color: #15803d; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Sign Up</h2>

    <?php foreach ($errors as $err): ?>
        <p class="error"><?= e($err) ?></p>
    <?php endforeach; ?>
    <?php if ($success): ?>
        <p class="success"><?= e($success) ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Name
            <input type="text" name="name" value="<?= e($name) ?>" required>
        </label>
        <label>Email
            <input type="email" name="email" value="<?= e($email) ?>" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <label>Confirm Password
            <input type="password" name="confirm" required>
        </label>
        <button type="submit">Sign Up</button>
    </form>
</div>
</body>
</html>

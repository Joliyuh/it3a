
<?php
require 'config/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header(
        'Location: ' . BASE_URL . '/app/' .
        $_SESSION['user_role'] . '/index.php'
    );
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {

        $error = 'Please enter your username/email and password.';

        logActivity(
            $pdo,
            null,
            $login,
            'login',
            'failed'
        );

    } else {

        $result = loginUser($pdo, $login, $password);

        if ($result === true) {

            logActivity(
                $pdo,
                $_SESSION['user_id'],
                $_SESSION['user_email'],
                'login',
                'success'
            );

            header(
                'Location: ' . BASE_URL . '/app/' .
                $_SESSION['user_role'] . '/index.php'
            );
            exit;

        } elseif ($result === 'active_session') {

            $error = 'This account is already logged in on another device.';

        } else {

            $error = 'Invalid login credentials.';

            logActivity(
                $pdo,
                null,
                $login,
                'login',
                'failed'
            );
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bulak ni Mama | Login</title>
</head>

<body>

    <h1>Bulak ni Mama</h1>
    <p>Welcome! Find the perfect flowers for every occasion.</p>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <h2>Account Login</h2>

    <form method="POST">

        <label>Username or Email</label>
        <input
            type="text"
            name="login"
            required
        >

        <br><br>

        <label>Password</label>
        <input
            type="password"
            name="password"
            required
        >

        <br><br>

        <button type="submit">Sign In</button>

    </form>

</body>
</html>

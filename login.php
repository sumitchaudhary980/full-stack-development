<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/session_config.php';
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    //find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if($user && password_verify($_POST['password'] ?? '', $user['password'])){
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];

        header('Location: index.php');

        exit;
    }else{
        $error = 'Invalid username or password';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Learning Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-layout">

    <header>
        <h1>Learning Management System</h1>
        <p>Your place to learn, grow and explore new things.</p>
    </header>

    <main class="auth-container">
        <section class="auth-card">

            <div class="auth-heading">
                <div class="auth-icon">✦</div>
                <h2>Welcome Back</h2>
                <p>Login to continue your learning journey.</p>
            </div>

            <form method="POST" class="auth-form">
                 <?php if ($error): ?>
                <div class="auth-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="auth-button">
                    Login
                </button>

            </form>

            <p class="auth-switch">
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

            <a href="index.php" class="back-home">← Back to Home</a>

        </section>
    </main>

    <footer>
        <p>&copy; 2026 Learning Management System. All rights reserved.</p>
        <p>Email: lms@example.com</p>
    </footer>

</body>
</html>
```
<?php
require '../db.php';
require '../session.php';

const DUMMY_HASH = '$2y$10$s5zkiPuysht1HRTcaCLI/uMoEWRfkwugggI0znB2KeeUX1z9hkM.G';

if (isset($_SESSION['id'])) {
    header("Location: /app");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($secure && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403); 
        exit('Invalid CSRF token.'); 
    }

    $pdo = get_db();

    if ($secure) {
        $username = trim($_POST['username']) ?? '';
        $password = $_POST['password'] ?? '';

        $statement = $pdo->prepare("SELECT `id`, `username`, `password` FROM `users` WHERE `username` = ?");
        $statement->execute([$username]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);
    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $sql = "SELECT `id`, `username`, `password` FROM `users` WHERE `username` = '$username'";
        $row = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    $hash = $row['password'] ?? DUMMY_HASH;
    $valid = password_verify($password, $hash);

    if ($row && $valid) {
        session_regenerate_id(true);
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        header("Location: /app");
    } else {
        $_SESSION['errors']['general'] = "Invalid username or password.";
        header("Location: /auth/login.php");
    }

} else if ($_SERVER['REQUEST_METHOD'] === 'GET'){
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Cross-Site Quizzing</title>
    <link rel="stylesheet" href="/app.css">
  </head>
  <body>
    <?php include('../nav.php') ?>
    <section class="section">
        <div class="container">
            <h1 class="title">
                Login
            </h1>
            <p class="subtitle">
                Ready to test your knowledge?
            </p>
            <form method="post">
                <input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['csrf'], ENT_QUOTES) ?>">
                <div class="field">
                    <label class="label">Username</label>
                    <div class="control">
                        <input class="input" type="text" name="username" placeholder="your username...">
                        <?php if (isset($errors['username'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($errors['username']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="field">
                    <label class="label">Password</label>
                    <div class="control">
                        <input class="input" type="password" name="password">
                        <?php if (isset($errors['password'])): ?>
                            <p class="help is-danger"><?= htmlspecialchars($errors['password']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="control">
                    <button class="button is-primary">Login</button>
                </div>
                <?php if (isset($errors['general'])): ?>
                    <p class="help is-danger"><?= htmlspecialchars($errors['general']) ?></p>
                <?php endif; ?>
            </form>
        </div>
    </section>
  </body>
</html>
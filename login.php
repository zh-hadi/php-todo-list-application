<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: todolist.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: todolist.php');
        exit;
    }
    $error = 'Invalid email or password.';
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-wrap">
    <section class="panel auth-panel">
        <h1>Welcome back</h1>
        <p class="muted">Login to see your todo list.</p>
        <?php if (isset($_GET['registered'])): ?><div class="alert success">Registration successful. You can now login.</div><?php endif; ?>
        <?php if (isset($_GET['logged_out'])): ?><div class="alert success">You have been logged out.</div><?php endif; ?>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" required value="<?= e($email) ?>">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            <button class="button full" type="submit">Login</button>
        </form>
        <p class="below">New here? <a href="register.php">Create an account</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

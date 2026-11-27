<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: todolist.php');
    exit;
}

$errors = [];
$name = $email = $address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $address = trim((string)($_POST['address'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Name is required (maximum 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Enter a valid email address.';
    if ($address === '' || mb_strlen($address) > 255) $errors[] = 'Address is required (maximum 255 characters).';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);
        if ($check->fetch()) {
            $errors[] = 'This email is already registered.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO users (name, email, address, password) VALUES (:name, :email, :address, :password)'
            );
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'address' => $address,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-wrap">
    <section class="panel auth-panel">
        <h1>Create account</h1>
        <p class="muted">Register to manage your personal tasks.</p>
        <?php if ($errors): ?>
            <div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="post" action="register.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label for="name">Name</label>
            <input id="name" name="name" maxlength="100" required value="<?= e($name) ?>">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" maxlength="190" required value="<?= e($email) ?>">
            <label for="address">Address</label>
            <textarea id="address" name="address" maxlength="255" rows="2" required><?= e($address) ?></textarea>
            <label for="password">Password (minimum 8 characters)</label>
            <input id="password" type="password" name="password" minlength="8" required>
            <label for="confirm_password">Confirm password</label>
            <input id="confirm_password" type="password" name="confirm_password" minlength="8" required>
            <button class="button full" type="submit">Register</button>
        </form>
        <p class="below">Already have an account? <a href="login.php">Login</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

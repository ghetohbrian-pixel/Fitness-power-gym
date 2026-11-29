<?php
require_once 'db.php';
if (!empty($_SESSION['member_id'])) {
    header('Location: dashboard.php');
    exit;
}
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash, role FROM members WHERE email = ?');
    $stmt->execute([$email]);
    $member = $stmt->fetch();

    if ($member && password_verify($password, $member['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['member_id'] = (int)$member['id'];
        $_SESSION['member_name'] = $member['full_name'];
        $_SESSION['member_role'] = $member['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | FITNESS POWER GYM</title><link rel="stylesheet" href="style.css"></head>
<body class="account-page">
<header class="site-header"><a class="brand" href="index.php">FITNESS <span>POWER</span> GYM</a><a class="text-link" href="index.php">← Home</a></header>
<main class="account-wrap"><form method="post" class="form-card account-card">
    <p class="eyebrow">WELCOME BACK</p><h1>Member login</h1>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="button full-button" type="submit">Log in</button>
    <p class="form-foot">Not a member? <a href="register.php">Register here</a></p>
</form></main>
</body></html>

<?php
require_once 'db.php';
if (!empty($_SESSION['member_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$fullName = '';
$email = '';
$phone = '';
$plan = $_GET['plan'] ?? 'monthly';
$allowedPlans = ['monthly', 'quarterly', 'yearly'];
if (!in_array($plan, $allowedPlans, true)) $plan = 'monthly';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fullName = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $plan = $_POST['plan'] ?? 'monthly';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($fullName) < 2 || strlen($fullName) > 100) $errors[] = 'Enter your full name (2 to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($phone === '' || strlen($phone) > 30) $errors[] = 'Enter a valid phone number.';
    if (!in_array($plan, $allowedPlans, true)) $errors[] = 'Choose a valid membership plan.';
    if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'The passwords do not match.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM members WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'That email address is already registered. Please log in.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO members (full_name, email, phone, password_hash, plan) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([$fullName, $email, $phone, $hash, $plan]);
            session_regenerate_id(true);
            $_SESSION['member_id'] = (int)$pdo->lastInsertId();
            $_SESSION['member_name'] = $fullName;
            $_SESSION['member_role'] = 'member';
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Register | FITNESS POWER GYM</title><link rel="stylesheet" href="style.css"></head>
<body class="account-page">
<header class="site-header"><a class="brand" href="index.php">FITNESS <span>POWER</span> GYM</a><a class="text-link" href="index.php">← Home</a></header>
<main class="account-wrap"><form method="post" class="form-card account-card">
    <p class="eyebrow">BECOME A MEMBER</p><h1>Create your account</h1>
    <?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Full name<input type="text" name="full_name" value="<?= e($fullName) ?>" required maxlength="100"></label>
    <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required maxlength="150"></label>
    <label>Phone number<input type="tel" name="phone" value="<?= e($phone) ?>" required maxlength="30" placeholder="e.g. 07XX XXX XXX"></label>
    <label>Membership plan<select name="plan"><option value="monthly" <?= $plan === 'monthly' ? 'selected' : '' ?>>Monthly - KSh 2,000</option><option value="quarterly" <?= $plan === 'quarterly' ? 'selected' : '' ?>>Quarterly - KSh 5,000</option><option value="yearly" <?= $plan === 'yearly' ? 'selected' : '' ?>>Yearly - KSh 18,000</option></select></label>
    <label>Password<input type="password" name="password" required minlength="8"></label>
    <label>Confirm password<input type="password" name="confirm_password" required minlength="8"></label>
    <button class="button full-button" type="submit">Register</button>
    <p class="form-foot">Already registered? <a href="login.php">Log in</a></p>
</form></main>
</body></html>

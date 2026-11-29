<?php
require_once 'db.php';
require_login();
$stmt = $pdo->prepare('SELECT full_name, email, phone, plan, role, created_at FROM members WHERE id = ?');
$stmt->execute([$_SESSION['member_id']]);
$member = $stmt->fetch();
if (!$member) {
    session_destroy();
    header('Location: login.php');
    exit;
}
$prices = ['monthly' => 'KSh 2,000', 'quarterly' => 'KSh 5,000', 'yearly' => 'KSh 18,000'];
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Account | FITNESS POWER GYM</title><link rel="stylesheet" href="style.css"></head>
<body class="account-page">
<header class="site-header"><a class="brand" href="index.php">FITNESS <span>POWER</span> GYM</a><nav><a href="index.php">Home</a><a href="logout.php">Logout</a></nav></header>
<main class="section dashboard-wrap">
    <p class="eyebrow">MEMBER AREA</p><h1>Welcome, <span><?= e($member['full_name']) ?></span>!</h1>
    <p>This is your member dashboard.</p>
    <div class="profile-grid">
        <div class="profile-card"><small>Full name</small><strong><?= e($member['full_name']) ?></strong></div>
        <div class="profile-card"><small>Email</small><strong><?= e($member['email']) ?></strong></div>
        <div class="profile-card"><small>Phone</small><strong><?= e($member['phone']) ?></strong></div>
        <div class="profile-card"><small>Membership plan</small><strong><?= e(ucfirst($member['plan'])) ?></strong></div>
        <div class="profile-card"><small>Sample plan price</small><strong><?= e($prices[$member['plan']] ?? 'Not set') ?></strong></div>
        <div class="profile-card"><small>Registered</small><strong><?= e($member['created_at']) ?></strong></div>
    </div>
    <p class="notice">Payment processing is not connected yet. Your selected plan is a registration choice, not proof of payment.</p>
    <?php if ($member['role'] === 'admin'): ?><a class="button" href="admin/dashboard.php">Open admin dashboard</a><?php endif; ?>
</main>
</body></html>

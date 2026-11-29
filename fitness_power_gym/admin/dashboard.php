<?php
require_once __DIR__ . '/../db.php';
require_login();
if (($_SESSION['member_role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Access denied. This page is for gym administrators only.');
}
$members = $pdo->query('SELECT id, full_name, email, phone, plan, role, created_at FROM members ORDER BY created_at DESC')->fetchAll();
$messages = $pdo->query('SELECT full_name, email, message, created_at FROM contact_messages ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Dashboard | FITNESS POWER GYM</title><link rel="stylesheet" href="../style.css"></head>
<body class="account-page">
<header class="site-header"><a class="brand" href="../index.php">FITNESS <span>POWER</span> GYM</a><nav><a href="../dashboard.php">My account</a><a href="../logout.php">Logout</a></nav></header>
<main class="section admin-wrap">
    <p class="eyebrow">GYM MANAGEMENT</p><h1>Administrator <span>Dashboard</span></h1>
    <h2>Registered members (<?= count($members) ?>)</h2>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Plan</th><th>Role</th><th>Joined</th></tr></thead><tbody>
    <?php foreach ($members as $m): ?><tr><td><?= e($m['full_name']) ?></td><td><?= e($m['email']) ?></td><td><?= e($m['phone']) ?></td><td><?= e($m['plan']) ?></td><td><?= e($m['role']) ?></td><td><?= e($m['created_at']) ?></td></tr><?php endforeach; ?>
    <?php if (!$members): ?><tr><td colspan="6">No members registered yet.</td></tr><?php endif; ?>
    </tbody></table></div>
    <h2>Contact messages (<?= count($messages) ?>)</h2>
    <div class="message-list">
    <?php foreach ($messages as $msg): ?><article class="message-card"><strong><?= e($msg['full_name']) ?></strong> — <?= e($msg['email']) ?><small><?= e($msg['created_at']) ?></small><p><?= nl2br(e($msg['message'])) ?></p></article><?php endforeach; ?>
    <?php if (!$messages): ?><p>No messages received yet.</p><?php endif; ?>
    </div>
</main>
</body></html>

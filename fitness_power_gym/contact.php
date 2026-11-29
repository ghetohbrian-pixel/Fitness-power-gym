<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}
verify_csrf();
$name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
if (strlen($name) < 2 || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '' || strlen($message) > 2000) {
    exit('Please enter a valid name, email and message. Go back and try again.');
}
$stmt = $pdo->prepare('INSERT INTO contact_messages (full_name, email, message) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $message]);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Message sent</title><link rel="stylesheet" href="style.css"></head>
<body class="account-page"><main class="account-wrap"><div class="form-card account-card"><h1>Thank you!</h1><p>Your message has been saved. The gym team can view it in the admin dashboard.</p><a class="button" href="index.php">Return home</a></div></main></body></html>

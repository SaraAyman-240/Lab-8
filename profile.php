<?php
$pageTitle = 'Profile'; require __DIR__.'/header.php';

$username = $_POST['username'] ?? '';
$email    = $_POST['email'] ?? '';
$maskedPwd = '••••••'; // for security don't show the password
$pageTitle = 'Profile';
require_once __DIR__ . '/header.php';
?>
<h2>Profile</h2>

<p><strong>Username:</strong> <?= ($username) ?></p> <!--strong marks the text as important-->
<p><strong>Email:</strong> <?= ($email) ?></p>
<p><strong>Password:</strong> <?= $maskedPwd ?></p>
<p><a href="index.php">Back</a></p>
<?php include 'footer.php'; ?>

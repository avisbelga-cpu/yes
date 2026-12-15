<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['member_id'])) { header('Location: member_dashboard.php'); exit; }
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = trim($_POST['full_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $contacts = trim($_POST['contact_numbers'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $term = trim($_POST['term'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($name === '' || $position === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please complete your name, position, and a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Your password must contain at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'The passwords do not match.';
    } else {
        try {
            $pdo = getPDO();
            $check = $pdo->prepare('SELECT id FROM member_accounts WHERE email = ? LIMIT 1');
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = 'That email address is already registered. Please sign in or contact the SK administrator.';
            } else {
                $insert = $pdo->prepare('INSERT INTO member_accounts (full_name, position, contact_numbers, email, term, password_hash) VALUES (?, ?, ?, ?, ?, ?)');
                $insert->execute([$name, $position, $contacts, $email, $term, password_hash($password, PASSWORD_DEFAULT)]);
                $success = 'Your member account has been created. You can now sign in.';
            }
        } catch (PDOException $e) {
            $error = 'Registration could not be completed. Make sure the member login database update has been applied.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Member Registration | SK Carolina</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="auth-page"><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">SK</span><span class="brand-copy"><strong>SK CAROLINA</strong><small>COMMUNITY INFORMATION SYSTEM</small></span></a></header>
<main class="auth-wrap"><section class="auth-card member-auth-card"><div class="auth-mark">SK</div><p class="auth-kicker">MEMBER ACCESS</p><h1>Create Member Account</h1><p class="auth-subtitle">Register to access your SK Carolina member account.</p>
<?php if ($error): ?><div class="form-alert" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php if ($success): ?><div class="form-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" autocomplete="on"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
<label for="full_name">Full Name *</label><input id="full_name" name="full_name" required maxlength="150" autocomplete="name" value="<?= htmlspecialchars($_POST['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
<label for="position">Position *</label><input id="position" name="position" required maxlength="120" placeholder="e.g. SK Member" value="<?= htmlspecialchars($_POST['position'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
<label for="contact_numbers">Contact Number(s)</label><input id="contact_numbers" name="contact_numbers" maxlength="500" autocomplete="tel" value="<?= htmlspecialchars($_POST['contact_numbers'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
<label for="email">Email Address *</label><input id="email" type="email" name="email" required maxlength="190" autocomplete="email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
<label for="term">Term</label><input id="term" name="term" maxlength="80" placeholder="e.g. 2026–2028" value="<?= htmlspecialchars($_POST['term'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
<label for="password">Password * (at least 8 characters)</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
<label for="confirm_password">Confirm Password *</label><input id="confirm_password" type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
<button class="button button-primary auth-submit" type="submit">Register</button></form>
<a class="back-link" href="member_login.php">Already registered? Sign in</a><a class="back-link auth-secondary-link" href="index.php">← Back to SK Carolina</a>
</section></main></body></html>

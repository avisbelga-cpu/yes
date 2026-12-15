<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['member_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    try {
        $q = getPDO()->prepare('SELECT id, full_name, email, password_hash FROM member_accounts WHERE email = ? LIMIT 1');
        $q->execute([$email]);
        $member = $q->fetch();
        if ($member && !empty($member['password_hash']) && password_verify($password, $member['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['member_id'] = (int) $member['id'];
            $_SESSION['member_name'] = $member['full_name'];
            $_SESSION['member_email'] = $member['email'];
            header('Location: dashboard.php'); exit;
        }
        $error = 'The email address or password is incorrect. If an administrator created your record, register with an unused email address to create your login.';
    } catch (PDOException $e) {
        $error = 'The database could not be reached. Check the database settings and member login update.';
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Member Sign In | SK Carolina</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="auth-page"><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">SK</span><span class="brand-copy"><strong>SK CAROLINA</strong><small>COMMUNITY INFORMATION SYSTEM</small></span></a></header>
<main class="auth-wrap"><section class="auth-card"><div class="auth-mark">SK</div><p class="auth-kicker">MEMBER ACCESS</p><h1>Member Sign In</h1><p class="auth-subtitle">Sign in to access your SK Carolina member account.</p>
<?php if ($error): ?><div class="form-alert" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>"><label for="email">Email Address</label><input id="email" type="email" name="email" required autocomplete="username" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"><button class="button button-primary auth-submit" type="submit">Sign In</button></form>
<a class="back-link" href="register.php">Don't have an account? Register</a><a class="back-link auth-secondary-link" href="index.php">← Back to SK Carolina</a></section></main></body></html>

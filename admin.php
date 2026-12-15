<?php
require_once __DIR__.'/includes/config.php'; require_once __DIR__.'/includes/auth.php';
$error='';
if (!empty($_SESSION['admin_id'])) { header('Location: admin_portal.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') { verifyCsrf(); $username=trim($_POST['username']??''); $password=$_POST['password']??'';
 try { $q=getPDO()->prepare('SELECT id,username,password_hash FROM admins WHERE username=? LIMIT 1'); $q->execute([$username]); $a=$q->fetch();
 if ($a && password_verify($password,$a['password_hash'])) { session_regenerate_id(true); $_SESSION['admin_id']=(int)$a['id']; $_SESSION['admin_username']=$a['username']; header('Location: admin_portal.php'); exit; }
 $error='The username or password is incorrect.'; } catch(PDOException $e) { $error='Database is not ready. Import database.sql in phpMyAdmin first.'; } }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Administrator Login | SK Carolina</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="auth-page">
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">SK</span><span class="brand-copy"><strong>SK CAROLINA</strong><small>COMMUNITY INFORMATION SYSTEM</small></span></a></header>
<main class="auth-wrap"><section class="auth-card"><div class="auth-mark">SK</div><p class="auth-kicker">RESTRICTED ACCESS</p><h1>Administrator Portal</h1><p class="auth-subtitle">Sign in to manage registered SK Carolina accounts.</p>
<?php if($error): ?><div class="form-alert"><?=htmlspecialchars($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars(csrfToken())?>"><label>Administrator Username</label><input name="username" required maxlength="80" autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button class="button button-primary auth-submit" type="submit">Sign In</button></form><a class="back-link" href="register.php">Register as a member</a><a class="back-link auth-secondary-link" href="index.php">← Back to system</a></section></main></body></html>

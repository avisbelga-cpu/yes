<?php
require_once __DIR__ . '/includes/auth.php';
unset($_SESSION['member_id'], $_SESSION['member_name'], $_SESSION['member_email']);
session_regenerate_id(true);
header('Location: member_login.php');
exit;

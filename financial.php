<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Financial Transactions'; $activePage='financial'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Financial Management　/　Financial Transactions</div><h1>Financial Transactions</h1><p>View and manage authorized financial transaction records.</p></div></div>
<section class="panel empty-panel"><h2>Financial Transactions</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

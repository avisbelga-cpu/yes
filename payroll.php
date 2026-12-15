<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Payroll'; $activePage='payroll'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Financial Management　/　Payroll</div><h1>Payroll</h1><p>Manage authorized payroll records.</p></div></div>
<section class="panel empty-panel"><h2>Payroll</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

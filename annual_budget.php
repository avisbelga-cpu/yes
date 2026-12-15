<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Annual Budget'; $activePage='annual_budget'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Financial Management　/　Annual Budget</div><h1>Annual Budget</h1><p>Prepare and monitor annual budget records.</p></div></div>
<section class="panel empty-panel"><h2>Annual Budget</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

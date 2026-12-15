<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Reports'; $activePage='reports'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Reports　/　Reports</div><h1>Reports</h1><p>Generate and review system reports.</p></div></div>
<section class="panel empty-panel"><h2>Reports</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Purchase Request (PR)'; $activePage='purchase_requests'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Procurement　/　Purchase Request (PR)</div><h1>Purchase Request (PR)</h1><p>Create and manage purchase requests.</p></div></div>
<section class="panel empty-panel"><h2>Purchase Request (PR)</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

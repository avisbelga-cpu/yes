<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Purchase Order (PO)'; $activePage='purchase_orders'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Procurement　/　Purchase Order (PO)</div><h1>Purchase Order (PO)</h1><p>Prepare and track purchase orders.</p></div></div>
<section class="panel empty-panel"><h2>Purchase Order (PO)</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

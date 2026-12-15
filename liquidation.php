<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Liquidation Report'; $activePage='liquidation'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Financial Management　/　Liquidation Report</div><h1>Liquidation Report</h1><p>Record and review liquidation reports.</p></div></div>
<section class="panel empty-panel"><h2>Liquidation Report</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
?>
<?php $pageTitle='Settings'; $activePage='settings'; include __DIR__.'/includes/header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Administration　/　Settings</div><h1>Settings</h1><p>Configure system preferences.</p></div></div>
<section class="panel empty-panel"><h2>Settings</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

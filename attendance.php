<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Attendance'; $activePage='attendance'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Documentation　/　Attendance</div><h1>Attendance</h1><p>Manage meeting and activity attendance records.</p></div></div>
<section class="panel empty-panel"><h2>Attendance</h2><p>This module page is connected to the sidebar. Its form, records table, and database functions can be added next.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

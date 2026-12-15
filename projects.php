<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php $pageTitle='Project Design'; $activePage='projects'; include __DIR__.'/includes/member_header.php'; ?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Project Design</div><h1>Project Design</h1><p>Create and manage SK project proposals.</p></div><button class="button button-primary">＋ Add Project</button></div>
<section class="panel empty-panel"><h2>Project Records</h2><p>The project proposal form and records table will be built here.</p></section>
<?php include __DIR__.'/includes/footer.php'; ?>

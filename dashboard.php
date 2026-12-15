<?php
require_once __DIR__ . '/includes/auth.php';
requireMember();
?>
<?php
$pageTitle='Dashboard'; $activePage='dashboard';
$cards=[
 ['Total Projects','12','Recorded projects','▤'],
 ['Ongoing','5','Currently in progress','◷'],
 ['Completed','4','Successfully completed','✓'],
 ['For Review','3','Awaiting evaluation','⌕']
];
$projects=[
 ['Youth Development Program','Dec 02, 2026','Ongoing'],
 ['Community Clean-Up Drive','Nov 18, 2026','Completed'],
 ['Sports Equipment Acquisition','Nov 05, 2026','For Review']
];
include __DIR__.'/includes/member_header.php';
?>
<div class="page-heading"><div><div class="breadcrumb">Home　/　Dashboard</div><h1>Dashboard</h1><p>Manage dashboard records and related documents.</p></div><a class="button button-primary" href="projects.php">＋ Add Project</a></div>
<section class="summary-grid">
<?php foreach($cards as $c): ?><article class="summary-card"><div class="summary-top"><span><?= htmlspecialchars($c[0]) ?></span><span class="summary-icon"><?= htmlspecialchars($c[3]) ?></span></div><strong class="summary-value"><?= htmlspecialchars($c[1]) ?></strong><small><?= htmlspecialchars($c[2]) ?></small></article><?php endforeach; ?>
</section>
<section class="panel"><div class="panel-heading"><div><h2>Dashboard Records</h2><p class="panel-description">A quick view of recent project records.</p></div>
<div class="table-tools"><input id="projectSearch" type="search" placeholder="Search projects..." aria-label="Search projects">
<select id="statusFilter" aria-label="Filter by status"><option value="">All Status</option><option>Ongoing</option><option>Completed</option><option>For Review</option></select></div></div>
<div class="table-wrap"><table id="projectsTable"><thead><tr><th>Project Title</th><th>Date Created</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($projects as $p): ?><tr data-status="<?= htmlspecialchars($p[2]) ?>"><td class="strong-cell"><?= htmlspecialchars($p[0]) ?></td><td><?= htmlspecialchars($p[1]) ?></td><td><span class="status status-<?= strtolower(str_replace(' ','-',$p[2])) ?>"><?= htmlspecialchars($p[2]) ?></span></td><td class="actions"><a href="projects.php">View</a><a href="projects.php">Edit</a></td></tr><?php endforeach; ?>
</tbody></table></div><div class="table-footer"><span id="recordCount">Showing 3 sample records</span><span>Sample data only — database connection comes next.</span></div></section>
<div class="page-footnote">SK Carolina Community Information System · Dashboard preview</div>
<?php include __DIR__.'/includes/footer.php'; ?>

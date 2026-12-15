<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requireAdmin();

$pageTitle = 'Administrator Portal';
$activePage = 'admin_portal';
$memberCount = 0;
$recentAccounts = [];
$databaseError = '';

try {
    $pdo = getPDO();
    $memberCount = (int) $pdo->query('SELECT COUNT(*) FROM member_accounts')->fetchColumn();
    $recentAccounts = $pdo->query(
        'SELECT full_name, position, email, created_at FROM member_accounts ORDER BY created_at DESC LIMIT 5'
    )->fetchAll();
} catch (PDOException $e) {
    $databaseError = 'The database could not be reached. Check the database settings and try again.';
}

include __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
  <div>
    <div class="breadcrumb">Home / Administration / Administrator Portal</div>
    <h1>Administrator Portal</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Administrator', ENT_QUOTES, 'UTF-8') ?>. Manage the SK Carolina system from here.</p>
  </div>
  <a class="button button-primary" href="accounts.php">Manage Accounts</a>
</div>

<?php if ($databaseError): ?>
  <div class="form-alert page-alert" role="alert"><?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="summary-grid admin-overview-grid" aria-label="Administrator overview">
  <article class="summary-card">
    <div class="summary-top"><span>Registered Member Accounts</span><span class="summary-icon">♙</span></div>
    <strong class="summary-value"><?= number_format($memberCount) ?></strong>
    <small>Member records in the system</small>
  </article>
  <article class="summary-card admin-action-card">
    <div class="summary-top"><span>Account Management</span><span class="summary-icon">▤</span></div>
    <strong class="admin-action-title">Manage members</strong>
    <small>Create, review, and remove member records</small>
    <a href="accounts.php" class="admin-card-link">Open Account Management →</a>
  </article>
</section>

<section class="panel admin-recent-panel">
  <div class="panel-heading">
    <div><h2>Recently Registered Members</h2><p class="panel-description">The latest member accounts added to SK Carolina.</p></div>
    <a class="admin-card-link" href="accounts.php">View all accounts →</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Full Name</th><th>Position</th><th>Email Address</th><th>Date Registered</th></tr></thead>
      <tbody>
      <?php if (!$recentAccounts): ?>
        <tr><td colspan="4" class="empty-row">No member accounts have been registered yet.</td></tr>
      <?php else: foreach ($recentAccounts as $account): ?>
        <tr>
          <td class="strong-cell"><?= htmlspecialchars($account['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($account['position'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($account['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars(date('M d, Y', strtotime($account['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<p class="page-footnote">Administrator access is restricted to authenticated admin accounts. Use Sign Out when finished.</p>
<?php include __DIR__ . '/includes/footer.php'; ?>

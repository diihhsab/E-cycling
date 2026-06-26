<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
     header('Location: admin_login.html');
exit;
}
$pageTitle = 'Admin menu';
$activePage = 'admin';
require_once __DIR__ . '/includes/page_header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h2 mb-1">Admin dashboard</h1>
        <p class="text-muted mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>
    </div>
    <a class="btn btn-outline-primary" href="login.php?action=logout">Logout</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="page-card h-100 p-4">
            <h2 class="h5">Search</h2>
            <p class="text-muted">Find participants or view club performance totals.</p>
            <a class="btn btn-primary" href="search_form.php">Search records</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card h-100 p-4">
            <h2 class="h5">Participants</h2>
            <p class="text-muted">Update scores or remove participant records.</p>
            <a class="btn btn-primary" href="view_participants_edit_delete.php">Manage participants</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card h-100 p-4">
            <h2 class="h5">Interest</h2>
            <p class="text-muted">Review people who registered for future events.</p>
            <a class="btn btn-primary" href="view_interest.php">View interest</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page_footer.php'; ?>

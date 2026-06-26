<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: admin_login.html');
    exit;
}
$pageTitle = 'Search records';
$activePage = 'admin';
require_once __DIR__ . '/includes/page_header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h2 mb-0">Search records</h1>
    <a class="btn btn-outline-primary" href="admin_menu.php">Back to menu</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="page-card p-4 h-100">
            <h2 class="h4">Search participants</h2>
            <form action="search_result.php" method="POST">
                <label class="form-label" for="firstname">Participant firstname or surname</label>
                <input class="form-control mb-3" type="text" id="firstname" name="firstname" required>
                <input type="hidden" name="participant" value="1">
                <button class="btn btn-primary" type="submit">Search participants</button>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="page-card p-4 h-100">
            <h2 class="h4">Search clubs</h2>
            <form action="search_result.php" method="POST">
                <label class="form-label" for="club">Club name</label>
                <input class="form-control mb-3" type="text" id="club" name="club" required>
                <button class="btn btn-primary" type="submit">Search clubs</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/page_footer.php'; ?>

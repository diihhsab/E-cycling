<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: admin_login.html');
    exit;
}
$pageTitle = 'Delete participant';
$activePage = 'admin';
require_once __DIR__ . '/includes/page_header.php';
?>
<?php
require_once __DIR__ . '/includes/dbconnect.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $id = $_POST['id'];

        $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        echo "<div class='alert alert-success page-card' role='alert'>Participant deleted successfully.</div>";
        echo "<a class='btn btn-primary' href='view_participants_edit_delete.php'>Back to participants</a>";

    } else {

        $id = $_GET['id'];

        $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $p = $stmt->fetch(PDO::FETCH_ASSOC);

        echo "<div class='row justify-content-center'><div class='col-lg-6'>";
        echo "<div class='page-card p-4'>";
        echo "<h1 class='h3'>Delete participant</h1>";
        echo "<p class='text-muted'>Are you sure you want to delete <strong>"
             . htmlspecialchars($p['firstname']) . " " . htmlspecialchars($p['surname'])
             . "</strong>? This cannot be undone.</p>";
        echo "<form method='POST' action='delete.php' class='d-flex gap-2'>";
        echo "<input type='hidden' name='id' value='" . htmlspecialchars($p['id']) . "'>";
        echo "<button class='btn btn-danger' type='submit'>Yes, delete this participant</button>";
        echo "<a class='btn btn-outline-primary' href='view_participants_edit_delete.php'>Cancel</a>";
        echo "</form>";
        echo "</div></div></div>";
    }

} catch(PDOException $e) {
    echo "<div class='alert alert-danger page-card' role='alert'>" . htmlspecialchars($e->getMessage()) . "</div>";
}
require_once __DIR__ . '/includes/page_footer.php';
?>

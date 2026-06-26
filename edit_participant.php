<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: admin_login.html');
    exit;
}
$pageTitle = 'Update participant score';
$activePage = 'admin';
require_once __DIR__ . '/includes/page_header.php';
?>
<?php
require_once __DIR__ . '/includes/dbconnect.php';

try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $id           = $_POST['id'];
        $power_output = $_POST['power_output'];
        $distance     = $_POST['distance_travelled'];

        if (empty($power_output) || empty($distance)) {
            echo "<div class='alert alert-warning page-card' role='alert'>Power output and distance cannot be empty.</div>";
            echo "<a class='btn btn-primary' href='view_participants_edit_delete.php'>Back to participants</a>";
        } else {
            $stmt = $conn->prepare(
                "UPDATE participant
                 SET power_output = :power_output,
                     distance = :distance
                 WHERE id = :id"
            );
            $stmt->bindParam(':power_output', $power_output);
            $stmt->bindParam(':distance',     $distance);
            $stmt->bindParam(':id',           $id);
            $stmt->execute();

            echo "<div class='alert alert-success page-card' role='alert'>Participant updated successfully.</div>";
            echo "<a class='btn btn-primary' href='view_participants_edit_delete.php'>Back to participants</a>";
        }

    } else {

        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $id = $_GET['id'];

        $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        include __DIR__ . "/includes/edit_participant_form.php";
    }

} catch(PDOException $e) {
    echo "<div class='alert alert-danger page-card' role='alert'>" . htmlspecialchars($e->getMessage()) . "</div>";
}
require_once __DIR__ . '/includes/page_footer.php';
?>

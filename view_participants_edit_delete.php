<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: admin_login.html');
    exit;
}
$pageTitle = 'Manage participants';
$activePage = 'admin';
require_once __DIR__ . '/includes/page_header.php';
?>
    <?php
    require_once __DIR__ . '/includes/dbconnect.php';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->query("SELECT * FROM participant ORDER BY surname ASC");
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<div class='d-flex align-items-center justify-content-between mb-4'>";
        echo "<h1 class='h2 mb-0'>Manage participants</h1>";
        echo "<a class='btn btn-outline-primary' href='admin_menu.php'>Back to menu</a>";
        echo "</div>";
        echo "<div class='page-card p-3'><div class='table-responsive'>";
        echo "<table class='table table-striped table-hover align-middle mb-0'>";
        echo "<thead class='table-primary'><tr>
                <th>ID</th>
                <th>Firstname</th>
                <th>Surname</th>
                <th>Email</th>
                <th>Power Output</th>
                <th>Distance</th>
                <th>Actions</th>
              </tr></thead><tbody>";

        foreach ($participants as $p) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($p['id']) . "</td>";
            echo "<td>" . htmlspecialchars($p['firstname']) . "</td>";
            echo "<td>" . htmlspecialchars($p['surname']) . "</td>";
            echo "<td>" . htmlspecialchars($p['email']) . "</td>";
            echo "<td>" . htmlspecialchars($p['power_output']) . " W</td>";
            echo "<td>" . htmlspecialchars($p['distance']) . " km</td>";
            echo "<td class='text-nowrap'>
                    <a class='btn btn-sm btn-outline-primary' href='edit_participant.php?id=" . htmlspecialchars($p['id']) . "'>Edit</a>
                    <a class='btn btn-sm btn-outline-danger ms-1' href='delete.php?id=" . htmlspecialchars($p['id']) . "'>Delete</a>
                  </td>";
            echo "</tr>";
        }

        echo "</tbody></table></div></div>";

    } catch(PDOException $e) {
        echo "<div class='alert alert-danger page-card' role='alert'>" . htmlspecialchars($e->getMessage()) . "</div>";
    }
    require_once __DIR__ . '/includes/page_footer.php';
    ?>

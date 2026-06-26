<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: admin_login.html');
    exit;
}
$pageTitle = 'Registered interest';
$activePage = 'admin';
require_once __DIR__ . '/includes/page_header.php';
?>
    <?php
    require_once __DIR__ . '/includes/dbconnect.php';

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->query("SELECT * FROM interest ORDER BY id ASC");
        $interests = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<div class='d-flex align-items-center justify-content-between mb-4'>";
        echo "<h1 class='h2 mb-0'>Registered interest</h1>";
        echo "<a class='btn btn-outline-primary' href='admin_menu.php'>Back to menu</a>";
        echo "</div>";

        if (count($interests) == 0) {
            echo "<div class='alert alert-info page-card' role='alert'>Nobody has registered interest yet.</div>";
        } else {
            echo "<div class='page-card p-3'><div class='table-responsive'>";
            echo "<table class='table table-striped table-hover align-middle mb-0'>";
            echo "<thead class='table-primary'><tr>
                    <th>ID</th>
                    <th>Firstname</th>
                    <th>Surname</th>
                    <th>Email</th>
                    <th>Terms Accepted</th>
                  </tr></thead><tbody>";

            foreach ($interests as $i) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($i['id']) . "</td>";
                echo "<td>" . htmlspecialchars($i['firstname']) . "</td>";
                echo "<td>" . htmlspecialchars($i['surname']) . "</td>";
                echo "<td>" . htmlspecialchars($i['email']) . "</td>";
                echo "<td><span class='badge text-bg-" . ($i['terms'] == 1 ? 'success' : 'secondary') . "'>" . ($i['terms'] == 1 ? 'Yes' : 'No') . "</span></td>";
                echo "</tr>";
            }

            echo "</tbody></table></div></div>";
        }

    } catch(PDOException $e) {
        echo "<div class='alert alert-danger page-card' role='alert'>" . htmlspecialchars($e->getMessage()) . "</div>";
    }
    require_once __DIR__ . '/includes/page_footer.php';
    ?>

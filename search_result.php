<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: admin_login.html');
    exit;
}
$pageTitle = 'Search results';
$activePage = 'admin';
require_once __DIR__ . '/includes/page_header.php';
?>
<?php
require_once __DIR__ . '/includes/dbconnect.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['participant']) && $_POST['participant'] == "1") {

        $search = "%" . $_POST['firstname'] . "%";

        $stmt = $conn->prepare(
            "SELECT * FROM participant
             WHERE firstname LIKE :search
             OR surname LIKE :search"
        );
        $stmt->bindParam(':search', $search);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<div class='d-flex align-items-center justify-content-between mb-4'>";
        echo "<h1 class='h2 mb-0'>Participant search results</h1>";
        echo "<a class='btn btn-outline-primary' href='search_form.php'>New search</a>";
        echo "</div>";

        if (count($results) == 0) {
            echo "<div class='alert alert-info page-card' role='alert'>No participants found.</div>";
        } else {
            echo "<div class='page-card p-3'><div class='table-responsive'>";
            echo "<table class='table table-striped table-hover align-middle mb-0'>";
            echo "<thead class='table-primary'><tr>
                    <th>Firstname</th>
                    <th>Surname</th>
                    <th>Email</th>
                    <th>Power Output</th>
                    <th>Distance</th>
                  </tr></thead><tbody>";

            foreach ($results as $p) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($p['firstname']) . "</td>";
                echo "<td>" . htmlspecialchars($p['surname']) . "</td>";
                echo "<td>" . htmlspecialchars($p['email']) . "</td>";
                echo "<td>" . htmlspecialchars($p['power_output']) . " W</td>";
                echo "<td>" . htmlspecialchars($p['distance']) . " km</td>";
                echo "</tr>";
            }

            echo "</tbody></table></div></div>";
        }

    } else {

        $search = "%" . $_POST['club'] . "%";

        $stmt = $conn->prepare("SELECT * FROM club WHERE name LIKE :search");
        $stmt->bindParam(':search', $search);
        $stmt->execute();

        $clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<div class='d-flex align-items-center justify-content-between mb-4'>";
        echo "<h1 class='h2 mb-0'>Club search results</h1>";
        echo "<a class='btn btn-outline-primary' href='search_form.php'>New search</a>";
        echo "</div>";

        if (count($clubs) == 0) {
            echo "<div class='alert alert-info page-card' role='alert'>No clubs found.</div>";
        }

        foreach ($clubs as $club) {

            echo "<section class='page-card p-4 mb-4'>";
            echo "<h2 class='h4'>" . htmlspecialchars($club['name']) . "</h2>";

            $stmt2 = $conn->prepare(
                "SELECT * FROM participant WHERE club_id = :club_id"
            );
            $stmt2->bindParam(':club_id', $club['id']);
            $stmt2->execute();
            $members = $stmt2->fetchAll(PDO::FETCH_ASSOC);

            $totalDistance = 0;
            $totalPower    = 0;
            $count         = count($members);

            foreach ($members as $m) {
                $totalDistance += $m['distance'];
                $totalPower    += $m['power_output'];
            }

            $avgDistance = $count > 0 ? round($totalDistance / $count, 2) : 0;
            $avgPower    = $count > 0 ? round($totalPower    / $count, 2) : 0;

            echo "<div class='row g-3 my-3'>";
            echo "<div class='col-md-3'><div class='border rounded p-3 bg-light'><span class='d-block text-muted small'>Total distance</span><strong>" . htmlspecialchars($totalDistance) . " km</strong></div></div>";
            echo "<div class='col-md-3'><div class='border rounded p-3 bg-light'><span class='d-block text-muted small'>Average distance</span><strong>" . htmlspecialchars($avgDistance) . " km</strong></div></div>";
            echo "<div class='col-md-3'><div class='border rounded p-3 bg-light'><span class='d-block text-muted small'>Total power</span><strong>" . htmlspecialchars($totalPower) . " W</strong></div></div>";
            echo "<div class='col-md-3'><div class='border rounded p-3 bg-light'><span class='d-block text-muted small'>Average power</span><strong>" . htmlspecialchars($avgPower) . " W</strong></div></div>";
            echo "</div>";

            echo "<div class='table-responsive'>";
            echo "<table class='table table-striped table-hover align-middle mb-0'>";
            echo "<thead class='table-primary'><tr>
                    <th>Firstname</th>
                    <th>Surname</th>
                    <th>Email</th>
                    <th>Power Output</th>
                    <th>Distance</th>
                  </tr></thead><tbody>";

            foreach ($members as $m) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($m['firstname']) . "</td>";
                echo "<td>" . htmlspecialchars($m['surname']) . "</td>";
                echo "<td>" . htmlspecialchars($m['email']) . "</td>";
                echo "<td>" . htmlspecialchars($m['power_output']) . " W</td>";
                echo "<td>" . htmlspecialchars($m['distance']) . " km</td>";
                echo "</tr>";
            }

            echo "</tbody></table></div></section>";
        }
    }

} catch(PDOException $e) {
    echo "<div class='alert alert-danger page-card' role='alert'>" . htmlspecialchars($e->getMessage()) . "</div>";
}
require_once __DIR__ . '/includes/page_footer.php';
?>

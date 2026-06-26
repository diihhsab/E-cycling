<?php
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header('Location: index.html');
    exit;
}
require_once __DIR__ . '/includes/dbconnect.php';

$message = '';
$messageType = 'warning';
$buttonUrl = 'admin_login.html';
$buttonText = 'Go to login';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $inputUsername = $_POST['username'];
        $inputPassword = $_POST['password'];

        $stmt = $conn->prepare(
            "SELECT * FROM user
             WHERE username = :username
             AND password = :password
             LIMIT 1"
        );
        $stmt->bindParam(':username', $inputUsername);
        $stmt->bindParam(':password', $inputPassword);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            header('Location: admin_menu.php');
            exit;
        } else {
            $message = 'Invalid username or password. Please try again.';
            $messageType = 'danger';
            $buttonText = 'Go back';
        }

    } catch(PDOException $e) {
        $message = $e->getMessage();
        $messageType = 'danger';
    }

} else {
    $message = "You're here by mistake.";
}

$pageTitle = 'Login';
$activePage = 'login';
require_once __DIR__ . '/includes/page_header.php';
echo "<div class='alert alert-" . htmlspecialchars($messageType) . " page-card' role='alert'>" . htmlspecialchars($message) . "</div>";
echo "<a class='btn btn-primary' href='" . htmlspecialchars($buttonUrl) . "'>" . htmlspecialchars($buttonText) . "</a>";

require_once __DIR__ . '/includes/page_footer.php';
?>

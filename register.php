<?php
$pageTitle = 'Register your interest';
$activePage = 'register';
require_once __DIR__ . '/includes/page_header.php';
require_once __DIR__ . '/includes/dbconnect.php';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $firstname = $_POST['firstname'];
        $surname   = $_POST['surname'];
        $email     = $_POST['email'];
        $terms     = isset($_POST['terms']) ? 1 : 0;

        if (empty($firstname) || empty($surname) || empty($email) || $terms === 0) {
            echo "<div class='alert alert-warning page-card' role='alert'>Please fill in all fields and accept the terms.</div>";
            echo "<a class='btn btn-primary' href='register_form.html'>Back to form</a>";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO interest (firstname, surname, email, terms)
                 VALUES (:firstname, :surname, :email, :terms)"
            );
            $stmt->bindParam(':firstname', $firstname);
            $stmt->bindParam(':surname',   $surname);
            $stmt->bindParam(':email',     $email);
            $stmt->bindParam(':terms',     $terms, PDO::PARAM_INT);
            $stmt->execute();

            echo "<div class='alert alert-success page-card' role='alert'>";
            echo "<h1 class='h4 alert-heading'>Interest registered</h1>";
            echo "<p class='mb-0'>Thank you " . htmlspecialchars($firstname) . ", your interest has been registered.</p>";
            echo "</div>";
            echo "<a class='btn btn-primary' href='index.html'>Back to home</a>";
        }
    }

} catch(PDOException $e) {
    echo "<div class='alert alert-danger page-card' role='alert'>" . htmlspecialchars($e->getMessage()) . "</div>";
}

require_once __DIR__ . '/includes/page_footer.php';
?>

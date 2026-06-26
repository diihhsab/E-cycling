<?php
$pageTitle = $pageTitle ?? 'Cit-E Cycling';
$activePage = $activePage ?? '';
$isLoggedIn = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index.html">Cit-E Cycling</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $activePage === 'home' ? 'active' : ''; ?>" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $activePage === 'register' ? 'active' : ''; ?>" href="register_form.html">Register Interest</a>
                    </li>
                    <?php if ($isLoggedIn) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $activePage === 'admin' ? 'active' : ''; ?>" href="admin_menu.php">Admin</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php?action=logout">Logout</a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $activePage === 'login' ? 'active' : ''; ?>" href="admin_login.html">Admin Login</a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="py-5">
        <div class="container">

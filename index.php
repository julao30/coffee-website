<?php
session_start();

$page = $_GET['page'] ?? 'home';

$allowed = [
    'home',
    'onas',
    'oferta',
    'kontakt',
    'logowanie'
];

if (!in_array($page, $allowed)) {
    $page = 'home';
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nasza Kawiarnia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?page=home">Nasza Kawiarnia</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="index.php?page=home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=onas">O nas</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=oferta">Oferta</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=kontakt">Kontakt</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=logowanie">Logowanie</a></li>

                <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Wyloguj</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid p-0">
    <?php
        switch ($page) {
            case 'onas':
                include 'onas.php';
                break;

            case 'oferta':
                include 'oferta.php';
                break;

            case 'kontakt':
                include 'kontakt.php';
                break;

            case 'logowanie':
                include 'logowanie.php';
                break;

            default:
                include 'home.php'; // Strona główna
                break;
        }
    ?>
</div>

<footer class="text-center py-3 bg-black text-light">
    <p>59-700 Bolesławiec</p>
    <p>111-222-333</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="newjavascript.js"></script>

</body>
</html>
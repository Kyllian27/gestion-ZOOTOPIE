<!DOCTYPE html>
<html lang="fr">
<?php
require_once("config.inc.php");

try {
    $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USERNAME, DB_PASSWORD);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die('<div class="alert alert-danger m-5">Erreur de connexion : ' . $e->getMessage() . '</div>');
}
?>
<head>
    <title>ZooLogik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../style.css?v=1.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js" integrity="sha512-GWzVrcGlo0TxTRvz9ttioyYJ+Wwk9Ck0G81D+eO63BaqHaJ3YZX9wuqjwgfcV/MrB2PhaVX9DkYVhbFpStnqpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body class="bg-light">

<header class="mb-4">
    <nav class="navbar navbar-expand-xl bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-success fs-4 me-4" href="<?= SITE_URL; ?>/home.php">
                <i class="fa-solid fa-leaf me-1"></i>ZooLogik
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav mx-auto align-items-center">
                    <li class="nav-item px-2">
                        <a class="nav-link text-dark fw-medium" href="<?= SITE_URL; ?>/home.php">
                            <i class="fa-solid fa-house text-success me-1"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item dropdown px-2">
                        <a class="nav-link dropdown-toggle text-dark fw-medium" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-circle-user text-success me-1"></i> Employés
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL;?>/employe/liste.php">Liste des employés</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL; ?>/employe/create.php">Ajouter un employé</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown px-2">
                        <a class="nav-link dropdown-toggle text-dark fw-medium" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-map-location-dot text-success me-1"></i> Zone
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL;?>/zone/liste.php">Liste des zones</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL; ?>/zone/create-update.php">Ajouter une zone</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown px-2">
                        <a class="nav-link dropdown-toggle text-dark fw-medium" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-ghost text-success me-1"></i> Menaces
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL;?>/menace/liste.php">Liste des menaces</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL; ?>/menace/create-update.php">Ajouter une menace</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown px-2">
                        <a class="nav-link dropdown-toggle text-dark fw-medium" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-apple-whole text-success me-1"></i> Aliment
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL;?>/aliment/liste.php">Liste des aliments</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL; ?>/aliment/create-update.php">Ajouter un aliment</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown px-2">
                        <a class="nav-link dropdown-toggle text-dark fw-medium" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-globe text-success me-1"></i> Géographie
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL;?>/geographie/liste.php">Liste des zones géographiques</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL; ?>/geographie/create-update.php">Ajouter une zone géographique</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown px-2">
                        <a class="nav-link dropdown-toggle text-dark fw-medium" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-children text-success me-1"></i> Famille
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL;?>/famille/liste.php">Liste des familles</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL; ?>/famille/create-update.php">Ajouter une famille</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown px-2">
                        <a class="nav-link dropdown-toggle text-dark fw-medium" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-dna text-success me-1"></i> Espèces
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL;?>/espece/liste.php">Liste des espèces</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL; ?>/espece/create-update.php">Ajouter une espèce</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown px-2">
                        <a class="nav-link dropdown-toggle text-dark fw-medium" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-paw text-success me-1"></i> Animal
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL;?>/animal/liste.php">Liste des animaux</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL; ?>/animal/create-update.php">Ajouter un animal</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="container mt-4">
<?php
ob_start();

require_once("../config.inc.php");

try {
    $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USERNAME, DB_PASSWORD);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$id_zone = $_GET['id'] ?? null;
$errors = [];
$animaux_dans_zone = [];

$zone = [
        'id_zone' => '',
        'code_zone' => '',
        'libelle_zone' => '',
        'id_employe' => ''
];

if ($id_zone) {
    $stmt = $db->prepare("SELECT * FROM zone WHERE id_zone = ?");
    $stmt->execute([$id_zone]);
    $existingZone = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingZone) {
        $zone = $existingZone;


        $stmt_animaux = $db->prepare("SELECT id_animal, nom_animal, sexe_animal FROM animal WHERE id_zone = ?");
        $stmt_animaux->execute([$id_zone]);
        $animaux_dans_zone = $stmt_animaux->fetchAll(PDO::FETCH_ASSOC);
    } else {
        header('Location: liste.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code_zone = trim($_POST['code_zone'] ?? '');
    $libelle_zone = trim($_POST['libelle_zone'] ?? '');
    $id_employe = !empty($_POST['id_employe']) ? $_POST['id_employe'] : null;

    if (empty($code_zone)) {
        $errors[] = "Le code de la zone est obligatoire.";
    }
    if (empty($libelle_zone)) {
        $errors[] = "Le libellé de la zone est obligatoire.";
    }

    if (empty($errors)) {
        if ($id_zone) {
            $stmt = $db->prepare("UPDATE zone SET code_zone = ?, libelle_zone = ?, id_employe = ? WHERE id_zone = ?");
            $stmt->execute([$code_zone, $libelle_zone, $id_employe, $id_zone]);
            header('Location: result.php?status=updated');
            exit;
        } else {
            $stmt = $db->prepare("INSERT INTO zone (code_zone, libelle_zone, id_employe) VALUES (?, ?, ?)");
            $stmt->execute([$code_zone, $libelle_zone, $id_employe]);
            header('Location: result.php?status=created');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>ZooLogik - Zone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<header class="mb-3">
    <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="<?= SITE_URL; ?>/home.php">ZooLogik</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item ms-3">
                        <a class="btn btn-success rounded-pill" href="<?= SITE_URL; ?>/home.php">
                            <i class="fa-solid fa-house"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item dropdown ms-3">
                        <a class="btn btn-success rounded-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-circle-user"></i> Employés
                        </a>
                        <ul class="dropdown-menu shadow">
                            <li><a class="dropdown-item" href="<?= SITE_URL;?>/employe/liste.php">Liste des employés</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL; ?>/employe/create.php">Ajouter un employé</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown ms-3">
                        <a class="btn btn-success rounded-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-map-location-dot"></i> Zone
                        </a>
                        <ul class="dropdown-menu shadow">
                            <li><a class="dropdown-item" href="<?= SITE_URL;?>/zone/liste.php">Liste des zones</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL; ?>/zone/create-update.php">Ajouter une zone</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown ms-3">
                        <a class="btn btn-success rounded-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-ghost"></i> Menaces
                        </a>
                        <ul class="dropdown-menu shadow">
                            <li><a class="dropdown-item" href="<?= SITE_URL;?>/menace/liste.php">Liste des menaces</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL; ?>/menace/create-update.php">Ajouter une menace</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown ms-3">
                        <a class="btn btn-success rounded-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-apple-whole"></i> Aliment
                        </a>
                        <ul class="dropdown-menu shadow">
                            <li><a class="dropdown-item" href="<?= SITE_URL;?>/aliment/liste.php">Liste des aliments</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL; ?>/aliment/create-update.php">Ajouter un aliment</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown ms-3">
                        <a class="btn btn-success rounded-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-globe"></i> Géographie
                        </a>
                        <ul class="dropdown-menu shadow">
                            <li><a class="dropdown-item" href="<?= SITE_URL;?>/geographie/liste.php">Liste des zones géographiques</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL; ?>/geographie/create-update.php">Ajouter une zone géographique</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown ms-3">
                        <a class="btn btn-success rounded-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-children"></i> Famille
                        </a>
                        <ul class="dropdown-menu shadow">
                            <li><a class="dropdown-item" href="<?= SITE_URL;?>/famille/liste.php">Liste des familles</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL; ?>/famille/create-update.php">Ajouter une famille</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown ms-3">
                        <a class="btn btn-success rounded-pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-paw"></i> Animal
                        </a>
                        <ul class="dropdown-menu shadow">
                            <li><a class="dropdown-item" href="<?= SITE_URL;?>/animal/liste.php">Liste des animaux</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL; ?>/result.php">Ajouter un animal</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="container mt-5 mb-5">
    <h2 class="mb-4"><?= $id_zone ? 'Modifier' : 'Ajouter' ?> une Zone</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="post" class="card p-4 shadow-sm mb-5">
        <div class="mb-3">
            <label for="code_zone" class="form-label">Code Zone :</label>
            <input type="text" class="form-control" id="code_zone" name="code_zone" value="<?= htmlspecialchars($zone['code_zone']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="libelle_zone" class="form-label">Libellé Zone :</label>
            <input type="text" class="form-control" id="libelle_zone" name="libelle_zone" value="<?= htmlspecialchars($zone['libelle_zone']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="id_employe" class="form-label">ID Employé responsable :</label>
            <input type="number" class="form-control" id="id_employe" name="id_employe" value="<?= htmlspecialchars($zone['id_employe'] ?? '') ?>">
        </div>

        <div>
            <button type="submit" class="btn btn-success"><?= $id_zone ? 'Mettre à jour' : 'Enregistrer' ?></button>
            <a href="liste.php" class="btn btn-secondary ms-2">Annuler</a>
        </div>
    </form>


    <?php if ($id_zone): ?>
        <div class="card p-4 shadow-sm">
            <h3 class="text-success mb-3"><i class="fa-solid fa-paw"></i> Animaux dans cette zone (<?= count($animaux_dans_zone) ?>)</h3>
            <?php if (!empty($animaux_dans_zone)): ?>
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Nom de l'animal</th>
                        <th>Sexe</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($animaux_dans_zone as $animal): ?>
                        <tr>
                            <td><?= htmlspecialchars($animal['id_animal']) ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($animal['nom_animal']) ?></td>
                            <td><?= htmlspecialchars($animal['sexe_animal'] ?? 'Non spécifié') ?></td>
                            <td class="text-end">
                                <a href="<?= SITE_URL; ?>/result.php" class="btn btn-sm btn-outline-success">
                                    <i class="fa-solid fa-pen"></i> Gérer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted mb-0">Aucun animal n'est actuellement affecté à cette zone.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
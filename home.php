<?php
require_once("config.inc.php");
require_once("header.php");

try {
    $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USERNAME, DB_PASSWORD);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo '<div class="alert alert-danger mx-5">' . $e->getMessage() . '</div>';
}
?>

    <main class="container mt-4">
        <div class="p-5 mb-5 bg-white rounded-3 border-bottom shadow-sm">
            <div class="container-fluid py-4 text-center">
                <h1 class="display-5 fw-bold text-success mb-3"><i class="fa-solid fa-leaf"></i> Bienvenue sur ZooLogik</h1>
                <p class="col-md-8 mx-auto fs-5 text-muted fw-normal">Votre plateforme intranet de gestion de parc zoologique. Supervisez vos équipes, anticipez les risques et suivez les stocks de nourriture en toute simplicité.</p>
            </div>
        </div>

        <div class="row g-4 text-center mt-2 mb-5">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <div class="text-success mb-3"><i class="fa-solid fa-users fa-2x"></i></div>
                        <h5 class="card-title fw-bold">Gestion des Employés</h5>
                        <p class="card-text text-muted small">Gérez les plannings, les rôles et l'accès des soigneurs du zoo.</p>
                        <a href="<?= SITE_URL;?>/employe/liste.php" class="btn btn-outline-success rounded-pill btn-sm px-3">Accéder à la liste</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <div class="text-success mb-3"><i class="fa-solid fa-map-location-dot fa-2x"></i></div>
                        <h5 class="card-title fw-bold">Gestion des Zones</h5>
                        <p class="card-text text-muted small">Supervisez les différentes zones du parc et leurs responsables.</p>
                        <a href="<?= SITE_URL;?>/zone/liste.php" class="btn btn-outline-success rounded-pill btn-sm px-3">Voir les zones</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <div class="text-success mb-3"><i class="fa-solid fa-triangle-exclamation fa-2x"></i></div>
                        <h5 class="card-title fw-bold">Suivi des Menaces</h5>
                        <p class="card-text text-muted small">Contrôlez les incidents, les enclos à risques et la sécurité du parc.</p>
                        <a href="<?= SITE_URL;?>/menace/liste.php" class="btn btn-outline-success rounded-pill btn-sm px-3">Voir les menaces</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <div class="text-success mb-3"><i class="fa-solid fa-wheat-awn fa-2x"></i></div>
                        <h5 class="card-title fw-bold">Rations & Aliments</h5>
                        <p class="card-text text-muted small">Suivez les stocks de nourriture et planifiez les repas des animaux.</p>
                        <a href="<?= SITE_URL;?>/aliment/liste.php" class="btn btn-outline-success rounded-pill btn-sm px-3">Gérer les stocks</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <div class="text-success mb-3"><i class="fa-solid fa-globe fa-2x"></i></div>
                        <h5 class="card-title fw-bold">Zones Géographiques</h5>
                        <p class="card-text text-muted small">Configurez et organisez la sectorisation des enclos du parc.</p>
                        <a href="<?= SITE_URL;?>/geographie/liste.php" class="btn btn-outline-success rounded-pill btn-sm px-3">Voir la géographie</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <div class="text-success mb-3"><i class="fa-solid fa-children fa-2x"></i></div>
                        <h5 class="card-title fw-bold">Classification Familles</h5>
                        <p class="card-text text-muted small">Regroupez et structurez les différentes familles d'espèces logées.</p>
                        <a href="<?= SITE_URL;?>/famille/liste.php" class="btn btn-outline-success rounded-pill btn-sm px-3">Gérer les familles</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mx-auto">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <div class="text-success mb-3"><i class="fa-solid fa-dog fa-2x"></i></div>
                        <h5 class="card-title fw-bold">Registre des Animaux</h5>
                        <p class="card-text text-muted small">Consultez l'état général, le sexe et le suivi de chaque pensionnaire.</p>
                        <a href="<?= SITE_URL;?>/animal/liste.php" class="btn btn-outline-success rounded-pill btn-sm px-3">Ouvrir le registre</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php
require_once("footer.php");
?>
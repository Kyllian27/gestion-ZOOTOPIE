<?php
require_once '../config.inc.php';

try {
    $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USERNAME, DB_PASSWORD);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$action = $_REQUEST['action'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_vulgaire = $_POST['nom_vulgaire_esp'] ?? '';
    $nom_scientifique = $_POST['nom_scientifique_esp'] ?? '';
    $nombre = $_POST['nombre_individu'] ?? 0;
    $id_famille = $_POST['id_famille'] ?? null;
    $id_menace = $_POST['id_menace'] ?? null;

    if ($action === 'create') {
        $stmt = $db->prepare("
            INSERT INTO espece (nom_vulgaire_esp, nom_scientifique_esp, nombre_individu, id_famille, id_menace)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nom_vulgaire, $nom_scientifique, $nombre, $id_famille, $id_menace]);
    }
    elseif ($action === 'update') {
        $id_espece = $_POST['id_espece'] ?? null;
        if ($id_espece) {
            $stmt = $db->prepare("
                UPDATE espece 
                SET nom_vulgaire_esp = ?, nom_scientifique_esp = ?, nombre_individu = ?, id_famille = ?, id_menace = ?
                WHERE id_espece = ?
            ");
            $stmt->execute([$nom_vulgaire, $nom_scientifique, $nombre, $id_famille, $id_menace, $id_espece]);
        }
    }
}
elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'delete') {
    $id_espece = $_GET['id'] ?? null;
    if ($id_espece) {
        $stmt = $db->prepare("DELETE FROM espece WHERE id_espece = ?");
        $stmt->execute([$id_espece]);
    }
}

header('Location: liste.php');
exit;
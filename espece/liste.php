<?php
require_once '../header.php';

$sql = "
    SELECT e.*, 
           f.nom_famille AS nom_famille, 
           m.nom_menace AS nom_menace
    FROM espece e
    LEFT JOIN famille f ON e.id_famille = f.id_famille
    LEFT JOIN menace m ON e.id_menace = m.id_menace
    ORDER BY e.nom_vulgaire_esp ASC
";

try {
    $especes = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {

    $sqlFallback = "
        SELECT e.*, 
               f.*, 
               m.*
        FROM espece e
        LEFT JOIN famille f ON e.id_famille = f.id_famille
        LEFT JOIN menace m ON e.id_menace = m.id_menace
        ORDER BY e.nom_vulgaire_esp ASC
    ";
    $especes = $db->query($sqlFallback)->fetchAll(PDO::FETCH_ASSOC);
}
?>

    <main class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestion des Espèces</h2>
            <a href="create-update.php" class="btn btn-primary fa-solid fa-globe">
                <i class="fa-solid fa-plus"></i> Ajouter une espèce
            </a>
        </div>

        <div class="table-responsive shadow-sm rounded">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nom Vulgaire</th>
                    <th>Nom Scientifique</th>
                    <th>Nb Individus</th>
                    <th>Famille</th>
                    <th>Statut Menace</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($especes)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">Aucune espèce enregistrée.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($especes as $esp): ?>
                        <?php

                        $nomFamille = $esp['nom_famille'] ?? $esp['libelle_famille'] ?? $esp['nom_famille_fam'] ?? 'Non assigné';
                        $nomMenace = $esp['nom_menace'] ?? $esp['libelle_menace'] ?? $esp['nom_menace_men'] ?? 'Non défini';
                        ?>
                        <tr>
                            <td><?= $esp['id_espece'] ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($esp['nom_vulgaire_esp']) ?></td>
                            <td class="fst-italic"><?= htmlspecialchars($esp['nom_scientifique_esp']) ?></td>
                            <td><?= htmlspecialchars($esp['nombre_individu']) ?></td>
                            <td><?= htmlspecialchars($nomFamille) ?></td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <?= htmlspecialchars($nomMenace) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="create-update.php?id=<?= $esp['id_espece'] ?>" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="fa-solid fa-pen"></i> Modifier
                                </a>
                                <a href="result.php?action=delete&id=<?= $esp['id_espece'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette espèce ?');">
                                    <i class="fa-solid fa-trash"></i> Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

<?php require_once '../footer.php'; ?>
<?php
require_once '../header.php';

$sql = "
    SELECT e.*, 
           f.nom_famille AS nom_famille, f.libelle_famille,
           m.nom_menace AS nom_menace, m.libelle_menace
    FROM espece e
    LEFT JOIN famille f ON e.id_famille = f.id_famille
    LEFT JOIN menace m ON e.id_menace = m.id_menace
    ORDER BY e.nom_vulgaire_esp ASC
";

try {
    $especes = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $sqlFallback = "SELECT e.*, f.*, m.* FROM espece e LEFT JOIN famille f ON e.id_famille = f.id_famille LEFT JOIN menace m ON e.id_menace = m.id_menace ORDER BY e.nom_vulgaire_esp ASC";
    $especes = $db->query($sqlFallback)->fetchAll(PDO::FETCH_ASSOC);
}
?>

    <div class="container py-4">
        <div class="row mb-4">
            <div class="col text-center">
                <h1 class="display-6 fw-bold text-success"><i class="fa-solid fa-dna"></i> Liste des espèces</h1>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <a href="create-update.php" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                    <i class="fa-solid fa-circle-plus"></i> Ajouter une espèce
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Nom Vulgaire</th>
                                <th>Nom Scientifique</th>
                                <th>Nb Individus</th>
                                <th>Famille</th>
                                <th>Statut Menace</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($especes)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Aucune espèce enregistrée.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($especes as $esp):
                                    $nomFamille = $esp['nom_famille'] ?? $esp['libelle_famille'] ?? $esp['nom_famille_fam'] ?? 'Non assigné';
                                    $nomMenace = $esp['nom_menace'] ?? $esp['libelle_menace'] ?? $esp['nom_menace_men'] ?? 'Non défini';
                                    ?>
                                    <tr>
                                        <td class="ps-3 fw-bold text-muted"><?= $esp['id_espece'] ?></td>
                                        <td class="fw-semibold text-dark"><?= htmlspecialchars($esp['nom_vulgaire_esp']) ?></td>
                                        <td class="fst-italic text-secondary"><?= htmlspecialchars($esp['nom_scientifique_esp']) ?></td>
                                        <td><?= htmlspecialchars($esp['nombre_individu']) ?></td>
                                        <td><?= htmlspecialchars($nomFamille) ?></td>
                                        <td>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2">
                                                <?= htmlspecialchars($nomMenace) ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="create-update.php?id=<?= $esp['id_espece'] ?>" class="btn btn-sm btn-outline-primary rounded-circle me-1" title="Modifier">
                                                <i class="fa-solid fa-pencil fa-xs"></i>
                                            </a>
                                            <a href="result.php?action=delete&id=<?= $esp['id_espece'] ?>"
                                               class="btn btn-sm btn-outline-danger rounded-circle"
                                               title="Supprimer"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette espèce ?');">
                                                <i class="fa-solid fa-trash-alt fa-xs"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php require_once '../footer.php'; ?>
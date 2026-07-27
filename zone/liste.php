<?php
require_once("../header.php");

$stmt = $db->query("SELECT * FROM zone ORDER BY id_zone DESC");
$zones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
    <div class="container">
        <div class="row mb-4">
            <div class="col text-center">
                <h1 class="display-6 fw-bold text-success">
                    <i class="fa-solid fa-map-location-dot"></i> Liste des zones
                </h1>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <a href="<?= SITE_URL ?>/zone/create-update.php" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                    <i class="fa-solid fa-circle-plus"></i> Ajouter une zone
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
                                <th>Code</th>
                                <th>Libellé de la zone</th>
                                <th>Responsable (ID)</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($zones)): ?>
                                <?php foreach ($zones as $z) : ?>
                                    <tr>
                                        <td class="ps-3 fw-bold text-muted"><?= $z['id_zone']; ?></td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">
                                                <?= htmlspecialchars($z['code_zone']); ?>
                                            </span>
                                        </td>
                                        <td class="fw-semibold"><?= htmlspecialchars($z['libelle_zone']); ?></td>
                                        <td>
                                            <span class="text-muted">
                                                <i class="fa-solid fa-user-tie fa-sm me-1 text-opacity-50"></i>
                                                <?= htmlspecialchars($z['id_employe'] ?? 'Non assigné'); ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="<?= SITE_URL; ?>/zone/create-update.php?id=<?= $z['id_zone']; ?>" class="btn btn-sm btn-outline-primary rounded-circle me-1" title="Modifier">
                                                <i class="fa-solid fa-pencil fa-xs"></i>
                                            </a>
                                            <form action="<?= SITE_URL; ?>/zone/result.php" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette zone ?')">
                                                <input type="hidden" name="id" value="<?= $z['id_zone']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" name="action" value="delete" title="Supprimer">
                                                    <i class="fa-solid fa-trash-alt fa-xs"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Aucune zone trouvée dans la base de données.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
require_once("../footer.php");
?>
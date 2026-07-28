<?php
require_once('../header.php');

$id_aliment_base = $_POST['id'] ?? null;

if ($id_aliment_base) {
    $stmt = $db->prepare("SELECT * FROM aliment WHERE id_aliment = ?");
    $stmt->execute([$id_aliment_base]);
    $aliment_base = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $db->prepare("SELECT substituer.id_aliment_substitue, sub.nom_aliment FROM substituer INNER JOIN aliment sub ON substituer.id_aliment_substitue = sub.id_aliment WHERE substituer.id_aliment_base = ?");
    $stmt->execute([$id_aliment_base]);
    $substituts_existants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $exclure_ids = [$id_aliment_base];
    foreach ($substituts_existants as $sub) {
        $exclure_ids[] = $sub['id_aliment_substitue'];
    }

    $stmt = $db->query("SELECT * FROM aliment ORDER BY nom_aliment ASC");
    $tous_aliments = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

    <div class="container my-4">
        <?php if (!$id_aliment_base || !$aliment_base): ?>
            <div class="alert alert-danger shadow-sm">Aucun aliment de base spécifié.</div>
            <a href="<?= SITE_URL; ?>/aliment/liste.php" class="btn btn-secondary rounded-pill btn-sm px-3">Retour</a>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success text-white fw-bold py-3">
                            <i class="fa-solid fa-arrows-rotate me-1"></i> Ajouter un substitut à <?= htmlspecialchars($aliment_base['nom_aliment']); ?>
                        </div>

                        <form action="<?= SITE_URL; ?>/substitue/result.php" method="POST">
                            <input type="hidden" name="id_aliment_base" value="<?= $aliment_base['id_aliment']; ?>">

                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label for="id_aliment_substitue" class="form-label fw-semibold">Aliment substitut</label>
                                    <select class="form-select" id="id_aliment_substitue" name="id_aliment_substitue" required>
                                        <option value="" selected disabled>Choisir l'aliment de remplacement...</option>
                                        <?php foreach ($tous_aliments as $aliment): ?>
                                            <?php if (!in_array($aliment['id_aliment'], $exclure_ids)): ?>
                                                <option value="<?= $aliment['id_aliment']; ?>">
                                                    <?= htmlspecialchars($aliment['nom_aliment']); ?>
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="card-footer text-end bg-light py-3">
                                <a href="<?= SITE_URL; ?>/aliment/liste.php" class="btn btn-sm btn-secondary rounded-pill px-3 me-2">Annuler</a>
                                <button type="submit" name="action" value="create" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Enregistrer le substitut
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold text-dark py-3 border-bottom">
                            <i class="fa-solid fa-list text-success me-1"></i> Substituts actifs
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                <?php if (count($substituts_existants) > 0): ?>
                                    <?php foreach ($substituts_existants as $sub): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <span class="small fw-medium text-dark"><?= htmlspecialchars($sub['nom_aliment']); ?></span>
                                            <form action="<?= SITE_URL; ?>/substitue/result.php" method="POST" onsubmit="return confirm('Supprimer ce substitut ?');">
                                                <input type="hidden" name="id_aliment_base" value="<?= $aliment_base['id_aliment']; ?>">
                                                <input type="hidden" name="id_aliment_substitue" value="<?= $sub['id_aliment_substitue']; ?>">
                                                <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width:28px; height:28px;">
                                                    <i class="fa-solid fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class="list-group-item text-muted small py-3 text-center">Aucun substitut enregistré</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light fw-bold text-muted py-3">
                            <i class="fa-solid fa-circle-info me-1"></i> Règles métier
                        </div>
                        <div class="card-body small text-muted p-3">
                            <p class="mb-2">La substitution permet d'associer un aliment de secours à un aliment principal.</p>
                            <ul class="ps-3 mb-0">
                                <li>Un aliment ne peut pas être son propre substitut.</li>
                                <li>Les choix existants sont masqués de la liste.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

<?php
require_once('../footer.php');
?>
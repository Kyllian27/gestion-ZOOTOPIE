<?php
require_once '../header.php';

$id_espece = $_GET['id'] ?? null;
$espece = [
        'nom_vulgaire_esp' => '',
        'nom_scientifique_esp' => '',
        'nombre_individu' => 0,
        'id_famille' => '',
        'id_menace' => '',
        'commentaire_espece' => ''
];

if ($id_espece) {
    $stmt = $db->prepare("SELECT * FROM espece WHERE id_espece = ?");
    $stmt->execute([$id_espece]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($data) {
        $espece = $data;
    }
}

$familles = $db->query("SELECT * FROM famille")->fetchAll(PDO::FETCH_ASSOC);
$menaces = $db->query("SELECT * FROM menace")->fetchAll(PDO::FETCH_ASSOC);
?>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="result.php" method="POST">
                    <input type="hidden" name="action" value="<?= $id_espece ? 'update' : 'create' ?>">
                    <?php if ($id_espece): ?>
                        <input type="hidden" name="id_espece" value="<?= htmlspecialchars($id_espece) ?>">
                    <?php endif; ?>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success-subtle border-0 py-3">
                            <h5 class="card-title text-success mb-0 fw-bold">
                                <i class="fa-solid fa-dna"></i> <?= $id_espece ? 'Modification de l\'' : 'Création d\'une' ?> espèce
                            </h5>
                        </div>
                        <div class="card-body p-4">

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingNomVulgaire" placeholder="Nom vulgaire" name="nom_vulgaire_esp" value="<?= htmlspecialchars($espece['nom_vulgaire_esp']) ?>" required>
                                <label for="floatingNomVulgaire">Nom vulgaire</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingNomScientifique" placeholder="Nom scientifique" name="nom_scientifique_esp" value="<?= htmlspecialchars($espece['nom_scientifique_esp']) ?>" required>
                                <label for="floatingNomScientifique">Nom scientifique</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="floatingNombre" placeholder="Nombre d'individus" name="nombre_individu" value="<?= htmlspecialchars($espece['nombre_individu']) ?>" min="0" required>
                                <label for="floatingNombre">Nombre d'individus</label>
                            </div>

                            <div class="mb-3">
                                <select class="form-select" id="id_famille" name="id_famille" required>
                                    <option value="" selected disabled>--- choisir une famille ---</option>
                                    <?php foreach ($familles as $f): ?>
                                        <?php $labelFamille = $f['libelle_famille'] ?? $f['nom_famille'] ?? $f['nom_famille_fam'] ?? current($f); ?>
                                        <option value="<?= $f['id_famille'] ?>" <?= $espece['id_famille'] == $f['id_famille'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($labelFamille) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <select class="form-select" id="id_menace" name="id_menace" required>
                                    <option value="" selected disabled>--- choisir un statut de menace ---</option>
                                    <?php foreach ($menaces as $m): ?>
                                        <?php $labelMenace = $m['libelle_menace'] ?? $m['nom_menace'] ?? $m['nom_menace_men'] ?? current($m); ?>
                                        <option value="<?= $m['id_menace'] ?>" <?= $espece['id_menace'] == $m['id_menace'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($labelMenace) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" placeholder="Laisser un commentaire" id="floatingCommentaire" name="commentaire_espece" style="height: 120px"><?= isset($espece['commentaire_espece']) ? htmlspecialchars($espece['commentaire_espece']) : ''; ?></textarea>
                                <label for="floatingCommentaire">Commentaire</label>
                            </div>

                        </div>
                        <div class="card-footer bg-light border-0 d-flex justify-content-end gap-2 p-3">
                            <a href="liste.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Annuler</a>
                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-4 shadow-sm fw-semibold">
                                <?= $id_espece ? 'Enregistrer les modifications' : 'Ajouter l\'espèce' ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php require_once '../footer.php'; ?>
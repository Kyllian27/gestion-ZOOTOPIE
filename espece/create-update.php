<?php
require_once '../header.php';

$id_espece = $_GET['id'] ?? null;
$espece = [
    'nom_vulgaire_esp' => '',
    'nom_scientifique_esp' => '',
    'nombre_individu' => 0,
    'id_famille' => '',
    'id_menace' => ''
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

    <main class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">
                            <?= $id_espece ? 'Modifier' : 'Ajouter' ?> une espèce
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="result.php" method="POST">
                            <input type="hidden" name="action" value="<?= $id_espece ? 'update' : 'create' ?>">
                            <?php if ($id_espece): ?>
                                <input type="hidden" name="id_espece" value="<?= htmlspecialchars($id_espece) ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="nom_vulgaire_esp" class="form-label">Nom vulgaire</label>
                                <input type="text" class="form-control" id="nom_vulgaire_esp" name="nom_vulgaire_esp"
                                       value="<?= htmlspecialchars($espece['nom_vulgaire_esp']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="nom_scientifique_esp" class="form-label">Nom scientifique</label>
                                <input type="text" class="form-control" id="nom_scientifique_esp" name="nom_scientifique_esp"
                                       value="<?= htmlspecialchars($espece['nom_scientifique_esp']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="nombre_individu" class="form-label">Nombre d'individus</label>
                                <input type="number" class="form-control" id="nombre_individu" name="nombre_individu"
                                       value="<?= htmlspecialchars($espece['nombre_individu']) ?>" min="0" required>
                            </div>

                            <div class="mb-3">
                                <label for="id_famille" class="form-label">Famille</label>
                                <select class="form-select" id="id_famille" name="id_famille" required>
                                    <option value="">-- Sélectionner une famille --</option>
                                    <?php foreach ($familles as $f): ?>
                                        <?php
                                        $labelFamille = $f['nom_famille'] ?? $f['libelle_famille'] ?? $f['nom_famille_fam'] ?? current($f);
                                        ?>
                                        <option value="<?= $f['id_famille'] ?>"
                                            <?= $espece['id_famille'] == $f['id_famille'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($labelFamille) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="id_menace" class="form-label">Statut de menace</label>
                                <select class="form-select" id="id_menace" name="id_menace" required>
                                    <option value="">-- Sélectionner un statut --</option>
                                    <?php foreach ($menaces as $m): ?>
                                        <?php
                                        $labelMenace = $m['nom_menace'] ?? $m['libelle_menace'] ?? $m['nom_menace_men'] ?? current($m);
                                        ?>
                                        <option value="<?= $m['id_menace'] ?>"
                                            <?= $espece['id_menace'] == $m['id_menace'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($labelMenace) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="liste.php" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-success">
                                    <?= $id_espece ? 'Mettre à jour' : 'Enregistrer' ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php require_once '../footer.php'; ?>
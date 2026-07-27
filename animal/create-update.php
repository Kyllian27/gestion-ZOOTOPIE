<?php
require_once("../header.php");

$animal = null;
$id = $_GET['id'] ?? $_POST['id'] ?? null;

if ($id) {
    $stmt = $db->prepare("SELECT * FROM animal WHERE id_animal = ?");
    $stmt->execute([$id]);
    $animal = $stmt->fetch(PDO::FETCH_ASSOC);
}


$nomAnimal = $animal['nom_animal'] ?? '';
$isOurs = (strpos(mb_strtolower($nomAnimal), 'ours') !== false);
?>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="<?= SITE_URL; ?>/animal/result.php" method="POST">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success-subtle border-0 py-3">
                            <h5 class="card-title text-success mb-0 fw-bold">
                                <i class="fa-solid fa-paw"></i> <?= $animal ? "Modification de l'" : "Création d'un" ?> animal
                            </h5>
                        </div>
                        <div class="card-body p-4">

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingNom" placeholder="Nom" name="nom" value="<?= htmlspecialchars($nomAnimal); ?>" required>
                                <label for="floatingNom">Nom</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="floatingDateArrive" placeholder="Date d'arrivée" name="date_arrivee" value="<?= $animal['date_arrive_animal'] ?? ''; ?>" required>
                                <label for="floatingDateArrive">Date d'arrivée</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="floatingDatenaissance" placeholder="Date de naissance" name="date_naissance" value="<?= $animal['date_naissance_animal'] ?? ''; ?>" required>
                                <label for="floatingDatenaissance">Date de naissance</label>
                            </div>

                            <div class="mb-4">
                                <label class="form-label d-block text-muted fw-semibold small mb-2">Sexe</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="sexe" id="sexeM" value="M" <?= (($animal['sexe_animal'] ?? '') === 'M') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="sexeM">Mâle</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="sexe" id="sexeF" value="F" <?= (($animal['sexe_animal'] ?? '') === 'F') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="sexeF">Femelle</label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <select class="form-select" id="selectEspece" name="id_espece" required>
                                    <option value="" selected disabled>--- choisir une espece ---</option>
                                    <?php
                                    $especes = $db->query("SELECT * FROM espece")->fetchAll(PDO::FETCH_ASSOC);
                                    foreach ($especes as $espece) :

                                        $selected = '';
                                        if (($animal['id_espece'] ?? null) == $espece['id_espece']) {
                                            $selected = 'selected';
                                        } elseif (!isset($animal['id_espece']) && $isOurs && strpos(mb_strtolower($espece['nom_vulgaire_esp']), 'ours') !== false) {
                                            $selected = 'selected';
                                        }
                                        ?>
                                        <option value="<?=$espece['id_espece']?>" <?= $selected ?>><?=$espece['nom_vulgaire_esp']?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <select class="form-select" id="selectZone" name="id_zone" required>
                                    <option value="" selected disabled>--- choisir une zone ---</option>
                                    <?php
                                    $zones = $db->query("SELECT * FROM zone")->fetchAll(PDO::FETCH_ASSOC);
                                    foreach ($zones as $zone) :

                                        $selected = '';
                                        if (($animal['id_zone'] ?? null) == $zone['id_zone']) {
                                            $selected = 'selected';
                                        } elseif (!isset($animal['id_zone']) && $isOurs && strpos(mb_strtolower($zone['libelle_zone']), 'montagne') !== false) {
                                            $selected = 'selected';
                                        }
                                        ?>
                                        <option value="<?=$zone['id_zone']?>" <?= $selected ?>><?=$zone['libelle_zone']?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" placeholder="Laisser un commentaire" id="floatingCommentaire" name="commentaire" style="height: 120px"><?= htmlspecialchars($animal['commentaire_animal'] ?? ''); ?></textarea>
                                <label for="floatingCommentaire">Commentaire</label>
                            </div>
                        </div>

                        <div class="card-footer bg-light border-0 d-flex justify-content-end gap-2 p-3">
                            <a href="<?= SITE_URL; ?>/animal/liste.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Annuler</a>
                            <?php if ($animal) : ?>
                                <input type="hidden" name="id" value="<?= $animal['id_animal']; ?>">
                                <button type="submit" name="action" value="update" class="btn btn-sm btn-success rounded-pill px-4 shadow-sm fw-semibold">Enregistrer les modifications</button>
                            <?php else : ?>
                                <button type="submit" name="action" value="create" class="btn btn-sm btn-success rounded-pill px-4 shadow-sm fw-semibold">Ajouter l'animal</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php
require_once("../footer.php");
?>
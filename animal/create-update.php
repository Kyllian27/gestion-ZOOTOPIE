<?php
require_once("../header.php");
$animal = null;
if(isset($_POST['id'])) :
    $sql = "SELECT * FROM animal WHERE id_animal = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_POST['id']]);
    $animal = $stmt->fetch(PDO::FETCH_ASSOC);
endif;
?>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="<?= SITE_URL; ?>/animal/result.php" method="POST">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success-subtle border-0 py-3">
                            <h5 class="card-title text-success mb-0 fw-bold">
                                <i class="fa-solid fa-paw"></i> <?= isset($animal['id_animal']) ? 'Modification de l\'' : 'Création d\'un' ?> animal
                            </h5>
                        </div>
                        <div class="card-body p-4">

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingNom" placeholder="Nom" name="nom" value="<?= isset($animal['nom_animal']) ? htmlspecialchars($animal['nom_animal']) : ''; ?>" required>
                                <label for="floatingNom">Nom</label>
                            </div>


                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="floatingDateArrive" placeholder="Date d'arrivée" name="date_arrive" value="<?= isset($animal['date_arrive_animal']) ? $animal['date_arrive_animal'] : ''; ?>" required>
                                <label for="floatingDateArrive">Date d'arrivée</label>
                            </div>


                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="floatingDatenaissance" placeholder="Date de naissance" name="date_naissance" value="<?= isset($animal['date_naissance_animal']) ? $animal['date_naissance_animal'] : ''; ?>" required>
                                <label for="floatingDatenaissance">Date de naissance</label>
                            </div>


                            <div class="mb-4">
                                <label class="form-label d-block text-muted fw-semibold small mb-2">Sexe</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="sexe" id="sexeM" value="M" <?= (isset($animal['sexe_animal']) && $animal['sexe_animal'] === 'M') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="sexeM">Mâle</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="sexe" id="sexeF" value="F" <?= (isset($animal['sexe_animal']) && $animal['sexe_animal'] === 'F') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="sexeF">Femelle</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <select class="form-select" name="id_espece">
                                    <option selected disabled>--- choisir une espece---');
                                    <?php
                                    $stmt = $db->query("SELECT * FROM espece");
                                    $rows_espece = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    foreach ($rows_espece as $espece) :
                                        ?>
                                    <option value="<?=$espece['id_espece']?>"><?=$espece['nom_vulgaire_esp']?>
                                    </option>]
                                        <?php
                                        endforeach;
                                    ?>

                                </select>
                            </div>
                            <div class="mb-3">
                                <select class="form-select" name="id_espece">
                                    <option selected disabled>--- choisir une zone ---');
                                        <?php
                                        $stmt = $db->query("SELECT * FROM zone");
                                        $rows_zone = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($rows_zone as $zone) :
                                        ?>
                                    <option value="<?=$zone['id_zone']?>"><?=$zone['nom_vulgaire_esp']?>
                                    </option>]
                                    <?php
                                    endforeach;
                                    ?>

                                </select>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" placeholder="Laisser un commentaire" id="floatingCommentaire" name="commentaire" style="height: 120px"><?= isset($animal['commentaire_animal']) ? htmlspecialchars($animal['commentaire_animal']) : ''; ?></textarea>
                                <label for="floatingCommentaire">Commentaire</label>
                            </div>
                        </div>

                        <div class="card-footer bg-light border-0 d-flex justify-content-end gap-2 p-3">
                            <a href="<?= SITE_URL; ?>/animal/index.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Annuler</a>
                            <?php if(isset($animal['id_animal'])) : ?>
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
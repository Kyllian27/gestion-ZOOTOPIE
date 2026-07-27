<?php
require_once("../header.php");

if (isset($_POST['id'])) :
    $sql = "SELECT * FROM zone WHERE code_zone = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_POST['id']]);
    $zone = $stmt->fetch(PDO::FETCH_ASSOC);
endif;

$stmtEmp = $db->query("SELECT id_employe, nom, prenom FROM employe ORDER BY nom ASC, prenom ASC");
$employes = $stmtEmp->fetchAll(PDO::FETCH_ASSOC);
?>
    <div class="container">
        <div class="row">
            <div class="col">
                <form action="<?= SITE_URL; ?>/zone/result.php" method="POST">
                    <div class="card">
                        <div class="card-header">
                            <?= isset($zone['code_zone']) ? 'Modification de la' : 'Création d\'une' ?> zone
                        </div>
                        <div class="card-body">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingCode" placeholder="Code" name="code" value="<?= isset($zone['code_zone']) ? $zone['code_zone'] : ''; ?>" maxlength="10" <?= isset($zone['code_zone']) ? 'readonly' : 'required'; ?>>
                                <label for="floatingCode">Code</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingLibelle" placeholder="Libellé" name="libelle" value="<?= isset($zone['libelle_zone']) ? $zone['libelle_zone'] : ''; ?>" maxlength="80" required>
                                <label for="floatingLibelle">Libellé</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select" id="floatingEmploye" name="id_employe">
                                    <option value="">-- Aucun responsable --</option>
                                    <?php foreach ($employes as $emp) : ?>
                                        <option value="<?= $emp['id_employe']; ?>" <?= (isset($zone['id_employe']) && $zone['id_employe'] == $emp['id_employe']) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($emp['nom'] . ' ' . $emp['prenom']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="floatingEmploye">Employé responsable</label>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end">
                            <?php if(isset($zone['code_zone'])) : ?>
                                <input type="hidden" name="id" value="<?= $zone['code_zone']; ?>">
                                <button type="submit" name="action" value="update" class="btn btn-primary btn-sm">Modifier la zone</button>
                            <?php else : ?>
                                <button type="submit" name="action" value="create" class="btn btn-primary btn-sm">Ajouter une zone</button>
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
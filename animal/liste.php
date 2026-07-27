<?php
require_once("../header.php");
?>
    <div class="container">
        <div class="row mb-4">
            <div class="col text-center">
                <h1 class="display-6 fw-bold text-success"><i class="fa-solid fa-paw"></i> Liste des animaux</h1>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <a href="<?=SITE_URL?>/animal/create-update.php" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                    <i class="fa-solid fa-circle-plus"></i> Ajouter un animal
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
                                <th>Nom</th>
                                <th>Arrivée</th>
                                <th>Naissance</th>
                                <th>Sexe</th>
                                <th>Espèce</th>
                                <th>Zone</th>
                                <th>Commentaire</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $sql = "SELECT animal.*, zone.libelle_zone, espece.* 
                                    FROM animal 
                                    INNER JOIN espece ON animal.id_espece = espece.id_espece 
                                    INNER JOIN zone ON animal.id_zone = zone.id_zone";
                            $stmt = $db->query($sql);
                            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach($rows as $animal) :
                                // Gestion dynamique de la couleur du badge Sexe
                                $sexe = strtoupper($animal['sexe_animal'] ?? '');
                                if ($sexe === 'M' || $sexe === 'MÂLE' || $sexe === 'MALE') {
                                    $badgeColor = 'bg-primary-subtle text-primary border-primary-subtle';
                                } elseif ($sexe === 'F' || $sexe === 'FEMELLE') {
                                    $badgeColor = 'bg-danger-subtle text-danger border-danger-subtle';
                                } else {
                                    $badgeColor = 'bg-secondary-subtle text-secondary border-secondary-subtle';
                                }
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-muted"><?= $animal['id_animal']; ?></td>
                                    <td class="fw-semibold text-dark"><?= $animal['nom_animal']; ?></td>
                                    <td><?= date('d/m/Y', strtotime($animal['date_arrive_animal'])); ?></td>
                                    <td><?= date('d/m/Y', strtotime($animal['date_naissance_animal'])); ?></td>
                                    <td>
                                        <span class="badge border rounded-pill px-2.5 <?= $badgeColor; ?>">
                                            <?= $animal['sexe_animal']; ?>
                                        </span>
                                    </td>
                                    <td><?= $animal['nom_vulgaire_espece'] ?? ($animal['nom_espece'] ?? 'Non renseigné'); ?></td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">
                                            <?= $animal['libelle_zone']; ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($animal['commentaire_animal'] ?? ''); ?>">
                                        <?= $animal['commentaire_animal']; ?>
                                    </td>
                                    <td class="text-end pe-3">
                                        <form action="<?= SITE_URL; ?>/animal/create-update.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $animal['id_animal']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-circle me-1" title="Modifier">
                                                <i class="fa-solid fa-pencil fa-xs"></i>
                                            </button>
                                        </form>
                                        <form action="<?= SITE_URL; ?>/animal/result.php" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet animal ?')">
                                            <input type="hidden" name="id" value="<?= $animal['id_animal']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" name="action" value="delete" title="Supprimer">
                                                <i class="fa-solid fa-trash-alt fa-xs"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php
                            endforeach;
                            ?>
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
<?php
require_once("../header.php");
?>
    <div class="container">
        <div class="row mb-4">
            <div class="col text-center">
                <h1 class="display-6 fw-bold text-success"><i class="fa-solid fa-apple-whole"></i> Liste des aliments</h1>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <a href="<?=SITE_URL?>/aliment/create-update.php" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                    <i class="fa-solid fa-circle-plus"></i> Ajouter un aliment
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
                                <th>Nom</th>
                                <th>Stock</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $stmt = $db->query("SELECT * FROM aliment");
                            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach($rows as $aliment) :
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-muted"><?= $aliment['id_aliment']; ?></td>
                                    <td class="fw-semibold"><?= $aliment['code_aliment']; ?></td>
                                    <td><?= $aliment['nom_aliment']; ?></td>
                                    <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                        <?= $aliment['stock_aliment']; ?>
                                    </span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <!-- Bouton Substituer ajouté ici -->
                                        <form action="<?= SITE_URL; ?>/substitue/create-update.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $aliment['id_aliment']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-success rounded-circle me-1" title="Substituer">
                                                <i class="fa-solid fa-arrows-rotate fa-xs"></i>
                                            </button>
                                        </form>

                                        <form action="<?= SITE_URL; ?>/aliment/create-update.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $aliment['id_aliment']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-circle me-1" title="Modifier">
                                                <i class="fa-solid fa-pencil fa-xs"></i>
                                            </button>
                                        </form>
                                        <form action="<?= SITE_URL; ?>/aliment/result.php" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet aliment ?')">
                                            <input type="hidden" name="id" value="<?= $aliment['id_aliment']; ?>">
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
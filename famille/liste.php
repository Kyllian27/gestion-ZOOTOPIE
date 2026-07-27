<?php
require_once("../header.php");
?>
    <div class="container">
        <div class="row mb-4">
            <div class="col text-center">
                <h1 class="display-6 fw-bold text-success"><i class="fa-solid fa-children"></i> Liste des familles</h1>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <a href="<?=SITE_URL?>/famille/create-update.php" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                    <i class="fa-solid fa-circle-plus"></i> Ajouter une famille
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
                                <th>Libellé</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $stmt = $db->query("SELECT * FROM famille");
                            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach($rows as $famille) :
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-muted"><?= $famille['id_famille']; ?></td>
                                    <td class="fw-semibold text-secondary"><?= $famille['code_famille']; ?></td>
                                    <td class="fw-semibold"><?= $famille['libelle_famille']; ?></td>
                                    <td class="text-end pe-3">
                                        <form action="<?= SITE_URL; ?>/famille/create-update.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $famille['id_famille']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-circle me-1" title="Modifier">
                                                <i class="fa-solid fa-pencil fa-xs"></i>
                                            </button>
                                        </form>
                                        <form action="<?= SITE_URL; ?>/famille/result.php" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette famille ?')">
                                            <input type="hidden" name="id" value="<?= $famille['id_famille']; ?>">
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
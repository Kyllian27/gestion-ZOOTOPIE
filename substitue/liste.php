<?php
require_once("../header.php");
?>
    <div class="container">
        <div class="row mb-4">
            <div class="col text-center">
                <h1 class="display-6 fw-bold text-success"><i class="fa-solid fa-utensils"></i> Liste des substituts d'aliments</h1>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <a href="<?=SITE_URL?>/substitut/create-update.php" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                    <i class="fa-solid fa-circle-plus"></i> Ajouter un substitut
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
                                <th>Code Aliment Base</th>
                                <th>Nom Aliment Base</th>
                                <th>Code Aliment Substitut</th>
                                <th>Nom Aliment Substitut</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php

                            $sql  = "SELECT ab.code_aliment as code_aliment_base, ab.nom_aliment as nom_aliment_base, ";
                            $sql .= "sub.code_aliment as code_aliment_substitue, sub.nom_aliment as nom_aliment_substitue, ";
                            $sql .= "s.id_aliment_base, s.id_aliment_substitue ";
                            $sql .= "FROM substituer s ";
                            $sql .= "INNER JOIN aliment ab ON s.id_aliment_base = ab.id_aliment ";
                            $sql .= "INNER JOIN aliment sub ON s.id_aliment_substitue = sub.id_aliment";

                            $stmt = $db->query($sql);
                            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            foreach($rows as $substituer) : ?>
                                <tr>
                                    <td><span class="badge bg-secondary-subtle text-secondary rounded-pill px-2"><?= htmlspecialchars($substituer['code_aliment_base']) ?></span></td>
                                    <td><?= htmlspecialchars($substituer['nom_aliment_base']) ?></td>
                                    <td><span class="badge bg-success-subtle text-success rounded-pill px-2"><?= htmlspecialchars($substituer['code_aliment_substitue']) ?></span></td>
                                    <td><?= htmlspecialchars($substituer['nom_aliment_substitue']) ?></td>
                                    <td class="text-end pe-3">

                                        <form action="<?= SITE_URL; ?>/substitut/create-update.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id_base" value="<?= $substituer['id_aliment_base']; ?>">
                                            <input type="hidden" name="id_substitut" value="<?= $substituer['id_aliment_substitue']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-circle me-1" title="Modifier">
                                                <i class="fa-solid fa-pencil fa-xs"></i>
                                            </button>
                                        </form>


                                        <form action="<?= SITE_URL; ?>/substitut/result.php" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce substitut ?')">
                                            <input type="hidden" name="id_base" value="<?= $substituer['id_aliment_base']; ?>">
                                            <input type="hidden" name="id_substitut" value="<?= $substituer['id_aliment_substitue']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" name="action" value="delete" title="Supprimer">
                                                <i class="fa-solid fa-trash-alt fa-xs"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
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
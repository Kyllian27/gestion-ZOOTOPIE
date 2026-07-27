<?php
require_once("../header.php");
?>

    <div class="container">
        <div class="row mb-4">
            <div class="col text-center">
                <h1 class="display-6 fw-bold text-success"><i class="fa-solid fa-users"></i> Liste des employés</h1>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <a href="<?= SITE_URL ?>/employe/create.php" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                    <i class="fa-solid fa-circle-plus"></i> Ajouter un employé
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
                                <th>Prénom</th>
                                <th>Poste</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $stmt = $db->query("SELECT * FROM employe");
                            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach($rows as $employe) :
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-muted"><?= $employe['id_employe'] ;?></td>
                                    <td class="fw-semibold"><?= $employe['nom_emp'] ;?></td>
                                    <td><?= $employe['prenom_emp'] ;?></td>
                                    <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3"><?= $employe['poste_emp'] ;?></span></td>
                                    <td class="text-end pe-3">
                                        <a class="btn btn-sm btn-outline-primary rounded-circle me-1" href="<?= SITE_URL; ?>/employe/update.php?id=<?= $employe['id_employe'] ;?>">
                                            <i class="fa-solid fa-pencil fa-xs"></i>
                                        </a>
                                        <a class="btn btn-sm btn-outline-danger rounded-circle" href="<?= SITE_URL; ?>/employe/result-delete.php?id=<?= $employe['id_employe'] ;?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer l\'employé ?')">
                                            <i class="fa-solid fa-trash-alt fa-xs"></i>
                                        </a>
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
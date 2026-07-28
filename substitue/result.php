<?php
require_once("../header.php");
?>
    <div class="container my-4">
        <div class="row">
            <div class="col">
                <?php
                $sql = "";
                $params = [];
                $phrase_reussite = "Le substitut a bien été ";

                if (!empty($_POST['action'])) :
                    switch ($_POST['action']) :
                        case 'create' :
                            $sql = "INSERT INTO substituer(id_aliment_base, id_aliment_substitue) VALUES(:id_aliment_base, :id_aliment_substitue)";
                            $params = [
                                    ':id_aliment_base' => $_POST['id_aliment_base'],
                                    ':id_aliment_substitue' => $_POST['id_aliment_substitue']
                            ];
                            $phrase_reussite .= "ajouté.";
                            break;
                        case 'delete' :
                            $sql = "DELETE FROM substituer WHERE id_aliment_base = :id_aliment_base AND id_aliment_substitue = :id_aliment_substitue";
                            $params = [
                                    ':id_aliment_base' => $_POST['id_aliment_base'],
                                    ':id_aliment_substitue' => $_POST['id_aliment_substitue']
                            ];
                            $phrase_reussite .= "supprimé.";
                            break;
                        default :
                            echo "<div class='alert alert-warning'>Action inconnue</div>";
                            break;
                    endswitch;
                endif;

                if (!empty($sql)) :
                    try {
                        $stmt = $db->prepare($sql);
                        $stmt->execute($params);
                        echo "<div class='alert alert-success shadow-sm'>" . $phrase_reussite . "</div>";
                    } catch (PDOException $e) {
                        echo "<div class='alert alert-danger shadow-sm'>" . htmlspecialchars($e->getMessage()) . "</div>";
                    }
                endif;
                ?>
                <div class="mt-3">
                    <a href="<?= SITE_URL; ?>/aliment/liste.php" class="btn btn-sm btn-primary rounded-pill px-3">Retour à la liste des aliments</a>
                </div>
            </div>
        </div>
    </div>
<?php
require_once("../footer.php");
?>
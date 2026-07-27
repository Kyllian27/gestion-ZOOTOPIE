<?php
require_once("../header.php");
?>
<div class="container">
    <div class="row">
        <div class="col">
            <?php
            $sql = "";
            $params = [];
            $phrase_reussite = "L'animal a bien été ";
            $erreur_validation = false;

            if (!empty($_POST['action'])) :
                switch ($_POST['action']) :
                    case 'create' :

                        if (empty($_POST['id_zone'])) {
                            echo "<div class='alert alert-danger'>Erreur : Vous devez obligatoirement sélectionner une zone pour cet animal.</div>";
                            $erreur_validation = true;
                            break;
                        }

                        $date_arrivee_formulaire = !empty($_POST['date_arriver']) ? $_POST['date_arriver'] : (!empty($_POST['date_arrivee']) ? $_POST['date_arrivee'] : null);
                        if (empty($date_arrivee_formulaire)) {
                            $date_arrivee_formulaire = date('Y-m-d');
                        }

                        $sql = "INSERT INTO animal(nom_animal, date_arrive_animal, date_naissance_animal, sexe_animal, commentaire_animal, id_espece, id_zone) 
                                VALUES(:nom, :arriver, :naissance, :sexe, :commentaire, :id_espece, :id_zone)";

                        $params = [
                            ':nom' => $_POST['nom'] ?? null,
                            ':arriver' => $date_arrivee_formulaire,
                            ':naissance' => !empty($_POST['date_naissance']) ? $_POST['date_naissance'] : null,
                            ':sexe' => $_POST['sexe'] ?? null,
                            ':commentaire' => $_POST['commentaire'] ?? null,
                            ':id_espece' => !empty($_POST['id_espece']) ? $_POST['id_espece'] : null,
                            ':id_zone' => $_POST['id_zone'], // Plus de "?? null" ici car on a vérifié qu'il n'est pas vide
                        ];
                        $phrase_reussite .= "ajouté.";
                        break;

                    case 'update' :
                        if (empty($_POST['id_zone'])) {
                            echo "<div class='alert alert-danger'>Erreur : La zone ne peut pas être vide lors de la modification.</div>";
                            $erreur_validation = true;
                            break;
                        }

                        $sql = "UPDATE animal 
                                SET nom_animal = :nom, 
                                    date_arrive_animal = :arriver, 
                                    date_naissance_animal = :naissance, 
                                    sexe_animal = :sexe, 
                                    commentaire_animal = :commentaire, 
                                    id_espece = :id_espece, 
                                    id_zone = :id_zone 
                                WHERE id_animal = :id";

                        $date_arrivee_formulaire = !empty($_POST['date_arriver']) ? $_POST['date_arriver'] : (!empty($_POST['date_arrivee']) ? $_POST['date_arrivee'] : null);
                        if (empty($date_arrivee_formulaire)) {
                            $date_arrivee_formulaire = date('Y-m-d');
                        }

                        $params = [
                            ':nom' => $_POST['nom'] ?? null,
                            ':arriver' => $date_arrivee_formulaire,
                            ':naissance' => !empty($_POST['date_naissance']) ? $_POST['date_naissance'] : null,
                            ':sexe' => $_POST['sexe'] ?? null,
                            ':commentaire' => $_POST['commentaire'] ?? null,
                            ':id_espece' => !empty($_POST['id_espece']) ? $_POST['id_espece'] : null,
                            ':id_zone' => $_POST['id_zone'],
                            ':id' => $_POST['id'] ?? null
                        ];
                        $phrase_reussite .= "modifié.";
                        break;

                    case 'delete' :
                        $sql = "DELETE FROM animal WHERE id_animal = :id";
                        $params = [':id' => $_POST['id']];
                        $phrase_reussite .= "supprimé.";
                        break;

                    default :
                        echo "<div class='alert alert-warning'>Action inconnue</div>";
                        break;
                endswitch;
            endif;


            if (!empty($sql) && !$erreur_validation) :
                try {
                    $stmt = $db->prepare($sql);
                    $stmt->execute($params);
                    echo "<div class='alert alert-success'>$phrase_reussite</div>";
                } catch (PDOException $e) {
                    echo "<div class='alert alert-danger'>" . $e->getMessage() . "</div>";
                }
            endif;
            ?>
        </div>
    </div>
</div>
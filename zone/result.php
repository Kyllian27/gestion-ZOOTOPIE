<?php
$status = $_GET['status'] ?? '';
$message = 'Opération effectuée avec succès.';

if ($status === 'created') {
    $message = 'La zone a bien été créée !';
} elseif ($status === 'updated') {
    $message = 'La zone a été mise à jour avec succès !';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
</head>
<body>
<h1>Résultat de l'opération</h1>

<p style="color: green; font-weight: bold;"><?= htmlspecialchars($message) ?></p>

<a href="zone/liste.php">Retourner à la liste des zones</a>
</body>
</html>

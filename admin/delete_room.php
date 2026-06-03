<?php


require_once '../includes/db/RoomsDao.php';

$dao = new db\RoomsDao();
$rooms = $dao->getRooms();
$successMessage = '';
$errorMessage = '';

// Vérification si une chambre est à supprimer
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['roomId'])) {
        $roomId = $_POST['roomId'];

        // Appel à la méthode de suppression dans RoomsDao
        $isDeleted = $dao->deleteRoomById($roomId);

        if ($isDeleted) {
            $successMessage = "La chambre avec l'ID $roomId a été supprimée avec succès.";
        } else {
            $errorMessage = "Erreur : Impossible de supprimer la chambre avec l'ID $roomId.";
        }

        // Met à jour la liste des chambres après suppression
        $rooms = $dao->getRooms();
    } else {
        $errorMessage = "Veuillez sélectionner une chambre à supprimer.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="../public/css/index.css">
    <title>Supprimer une Chambre</title>
</head>
<body>
<h1 class="delete_title">Supprimer une Chambre</h1>
<a href="admin_dashboard.php" class="btn">Retour au Tableau de Bord</a>

<!-- Affichage des messages de succès ou d'erreur -->
<?php if ($successMessage): ?>
    <p style="color: green;"><?= htmlspecialchars($successMessage) ?></p>
<?php endif; ?>

<?php if ($errorMessage): ?>
    <p style="color: red;"><?= htmlspecialchars($errorMessage) ?></p>
<?php endif; ?>

<!-- Formulaire de sélection et suppression -->
<form class="delete_form" method="post" action="delete_room.php">
    <label for="roomId">Choisir une chambre à supprimer :</label>
    <select id="roomId" name="roomId">
        <option value="">-- Sélectionner une chambre --</option>
        <?php foreach ($rooms as $room): ?>
            <option value="<?= htmlspecialchars($room->id) ?>">
                Chambre <?= htmlspecialchars($room->id) ?> - <?= htmlspecialchars($room->category ?? 'Sans catégorie') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" style="background-color: red; color: white; margin-top: 10px;">Supprimer</button>
</form>
</body>
</html>
<?php


require_once '../includes/db/RoomsDao.php';
require_once '../includes/db/Rooms.php';

use db\RoomsDao;

$roomDao = new RoomsDao();
$rooms = $roomDao->getRooms();
$currentRoom = null;
$errorMessage = null;

if (isset($_GET['roomId'])) {
    $roomId = $_GET['roomId'];
    if (empty($roomId)) {
        $errorMessage = "Veuillez sélectionner une chambre."; // Message d'erreur si aucune chambre n'est sélectionnée
    } else {
        $currentRoom = $roomDao->getRoomsByID($roomId); // Récupère la chambre sélectionnée
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = $_POST['roomId'];
    $category = $_POST['category'];
    $urlImg1 = $_POST['urlImg1'];
    $urlImg2 = $_POST['urlImg2'];
    $urlImg3 = $_POST['urlImg3'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $douche = isset($_POST['douche']) ? 1 : 0;
    $baignoire = isset($_POST['baignoire']) ? 1 : 0;
    $piscine = isset($_POST['piscine']) ? 1 : 0;
    $cuisine = isset($_POST['cuisine']) ? 1 : 0;
    $jacuzzi = isset($_POST['jacuzzi']) ? 1 : 0;
    $salon = isset($_POST['salon']) ? 1 : 0;
    $terrasse = isset($_POST['terrasse']) ? 1 : 0;
    $wifi = isset($_POST['wifi']) ? 1 : 0;
    $tv = isset($_POST['tv']) ? 1 : 0;
    $superficie = $_POST['superficie'];


    $room = new db\Rooms(
        $roomId,
        $category,
        $urlImg1,
        $urlImg2,
        $urlImg3,
        $description,
        $price,
        $douche,
        $baignoire,
        $piscine,
        $cuisine,
        $jacuzzi,
        $salon,
        $terrasse,
        $wifi,
        $tv,
        $superficie
    );

    // Mise à jour de la chambre dans la base de données
    $roomDao->updateRoom($room);

    header('Location: admin_dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="../public/css/index.css">
    <script src="https://kit.fontawesome.com/c5946a0388.js" crossorigin="anonymous"></script>
    <title>Modifier une Chambre</title>
</head>
<body>
<h1 class="edit_title">Modifier une Chambre</h1>
<a href="admin_dashboard.php" class="btn">Retour au Tableau de Bord</a>

<!-- Message d'erreur s'il y en a -->
<?php if ($errorMessage): ?>
    <p style="color: red;"><?= htmlspecialchars($errorMessage) ?></p>
<?php endif; ?>

<!-- Sélection de la chambre -->
<form class="edit_form" method="get" action="edit_room.php">
    <label for="roomId">Choisir une chambre :</label>
    <select id="roomId" name="roomId" onchange="this.form.submit()">
        <option value="">-- Sélectionner une chambre --</option>
        <?php if (!empty($rooms)): ?>
            <?php foreach ($rooms as $room): ?>
                <option value="<?= htmlspecialchars($room->id) ?>"
                    <?= isset($currentRoom) && $currentRoom->getId() === $room->id ? 'selected' : '' ?>>
                    Chambre <?= htmlspecialchars($room->id) ?> - <?= htmlspecialchars($room->category) ?>
                </option>
            <?php endforeach; ?>
        <?php else: ?>
            <option value="">Aucune chambre disponible</option>
        <?php endif; ?>
    </select>
</form>

<!-- Formulaire de modification -->
<?php if ($currentRoom): ?>
    <form class="edit_form" method="post" action="edit_room.php">
        <input type="hidden" name="roomId" value="<?= htmlspecialchars($currentRoom->id) ?>">

        <label for="category">Catégorie :</label>
        <input type="text" id="category" name="category" value="<?= htmlspecialchars($currentRoom->category) ?>" required><br>

        <label for="urlImg1">Image URL 1 :</label>
        <input type="text" id="urlImg1" name="urlImg1" value="<?= htmlspecialchars($currentRoom->urlImg1) ?>"><br>

        <label for="urlImg2">Image URL 2 :</label>
        <input type="text" id="urlImg2" name="urlImg2" value="<?= htmlspecialchars($currentRoom->urlImg2) ?>"><br>

        <label for="urlImg3">Image URL 3 :</label>
        <input type="text" id="urlImg3" name="urlImg3" value="<?= htmlspecialchars($currentRoom->urlImg3) ?>"><br>

        <label for="description">Description :</label>
        <textarea id="description" name="description" required><?= htmlspecialchars($currentRoom->description) ?></textarea><br>

        <label for="price">Prix :</label>
        <input type="number" id="price" name="price" step="0.01" value="<?= htmlspecialchars($currentRoom->price) ?>" required><br>

        <div class="checkbox-container">
            <div class="checkbox-item">
                <input type="checkbox" id="douche" name="douche" <?= $currentRoom->douche ? 'checked' : '' ?>>
                <label for="douche" class="checkbox-icon" title="Douche"><i class="fas fa-shower"></i></label>
            </div>

            <div class="checkbox-item">
                <input type="checkbox" id="baignoire" name="baignoire" <?= $currentRoom->baignoire ? 'checked' : '' ?>>
                <label for="baignoire" class="checkbox-icon" title="Baignoire"><i class="fas fa-bath"></i></label>
            </div>

            <div class="checkbox-item">
                <input type="checkbox" id="piscine" name="piscine" <?= $currentRoom->piscine ? 'checked' : '' ?>>
                <label for="piscine" class="checkbox-icon" title="Piscine"><i class="fas fa-swimming-pool"></i></label>
            </div>

            <div class="checkbox-item">
                <input type="checkbox" id="cuisine" name="cuisine" <?= $currentRoom->cuisine ? 'checked' : '' ?>>
                <label for="cuisine" class="checkbox-icon" title="Cuisine"><i class="fas fa-concierge-bell"></i></label>
            </div>

            <div class="checkbox-item">
                <input type="checkbox" id="jacuzzi" name="jacuzzi" <?= $currentRoom->jacuzzi ? 'checked' : '' ?>>
                <label for="jacuzzi" class="checkbox-icon" title="Jacuzzi"><i class="fas fa-hot-tub"></i></label>
            </div>

            <div class="checkbox-item">
                <input type="checkbox" id="salon" name="salon" <?= $currentRoom->salon ? 'checked' : '' ?>>
                <label for="salon" class="checkbox-icon" title="Salon"><i class="fas fa-couch"></i></label>
            </div>

            <div class="checkbox-item">
                <input type="checkbox" id="terrasse" name="terrasse" <?= $currentRoom->terrasse ? 'checked' : '' ?>>
                <label for="terrasse" class="checkbox-icon" title="Terrasse"><i class="fas fa-umbrella-beach"></i></label>
            </div>

            <div class="checkbox-item">
                <input type="checkbox" id="wifi" name="wifi" <?= $currentRoom->wifi ? 'checked' : '' ?>>
                <label for="wifi" class="checkbox-icon" title="Wi-Fi"><i class="fas fa-wifi"></i></label>
            </div>

            <div class="checkbox-item">
                <input type="checkbox" id="tv" name="tv" <?= $currentRoom->tv ? 'checked' : '' ?>>
                <label for="tv" class="checkbox-icon" title="TV"><i class="fas fa-tv"></i></label>
            </div>
        </div>

        <label for="superficie">Superficie :</label>
        <input type="number" id="superficie" name="superficie" value="<?= htmlspecialchars($currentRoom->superficie) ?>" required><br>

        <button type="submit">Mettre à jour</button>
    </form>
<?php endif; ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.checkbox-item input[type="checkbox"]');

        checkboxes.forEach(checkbox => {
            const icon = checkbox.nextElementSibling.querySelector('i');
            if (icon) {
                if (checkbox.checked) {
                    icon.classList.add('checked');
                } else {
                    icon.classList.remove('checked');
                }
            }

            checkbox.addEventListener('change', function() {
                if (icon) {
                    if (this.checked) {
                        icon.classList.add('checked');
                    } else {
                        icon.classList.remove('checked');
                    }
                }
            });
        });
    });
</script>
</body>
</html>
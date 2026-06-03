<?php
require_once '../includes/db/UserDao.php';

$userDao = new \db\UserDao();
$users = $userDao->getUsers();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['userId'];
    $userDao->deleteUserById($userId);
    header('Location: admin_dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/index.css">
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <title>Supprimer un utilisateur</title>
</head>
<body>
<h1 class="delete_title">Supprimer un utilisateur</h1>
<a href="admin_dashboard.php" class="btn">Retour au Tableau de Bord</a>
<form class="delete_form" method="post" action="delete_user.php">
    <label for="userId">Choisir un utilisateur à supprimer :</label>
    <select id="userId" name="userId">
        <option value="">-- Sélectionner un utilisateur --</option>
        <?php foreach ($users as $user): ?>
            <option value="<?= htmlspecialchars($user->id) ?>">
                <?= htmlspecialchars($user->firstname) ?> <?= htmlspecialchars($user->lastname) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" style="background-color: red; color: white; margin-top: 10px;">Supprimer</button>
</form>
</body>
</html>
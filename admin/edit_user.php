<?php
require_once '../includes/db/UserDao.php';

$userDao = new \db\UserDao();
$users = $userDao->getUsers();
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['userId'] ?? null;
    $currentUser = $userDao->getUsersById($id);

    $firstname = $_POST['firstname'] !== $currentUser->firstname ? $_POST['firstname'] : null;
    $lastname = $_POST['lastname'] !== $currentUser->lastname ? $_POST['lastname'] : null;
    $email = $_POST['email'] !== $currentUser->email ? $_POST['email'] : null;
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : null;
    $tel = $_POST['tel'] !== $currentUser->tel ? $_POST['tel'] : null;
    $address = $_POST['address'] !== $currentUser->address ? $_POST['address'] : null;
    $city = $_POST['city'] !== $currentUser->city ? $_POST['city'] : null;
    $postal_code = $_POST['postal_code'] !== $currentUser->postal_code ? $_POST['postal_code'] : null;
    $country = $_POST['country'] !== $currentUser->country ? $_POST['country'] : null;
    $isAdmin = isset($_POST['is_admin']) ? (int)$_POST['is_admin']: null;

    $userDao->updateUser($id, $firstname, $lastname, $email, $password, $tel, $address, $city, $postal_code, $country, $isAdmin);
    header('Location: admin_dashboard.php');
    exit();
}

$currentUser = null;
if (isset($_GET['userId'])) {
    $userId = $_GET['userId'];
    if (empty($userId)) {
        $errorMessage = "Veuillez sélectionner un utilisateur.";
    } else {
        $currentUser = $userDao->getUsersById($userId);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/index.css">
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <title>Modifier un utilisateur</title>
</head>
<body>
<h1 class="edit_title">Modifier un utilisateur</h1>
<a href="admin_dashboard.php" class="btn">Retour au Tableau de Bord</a>
<?php if ($errorMessage): ?>
    <p style="color: red;"><?= htmlspecialchars($errorMessage) ?></p>
<?php endif; ?>
<form class="edit_form" method="get" action="edit_user.php">
    <label for="userId">Choisir un utilisateur :</label>
    <select id="userId" name="userId" onchange="this.form.submit()">
        <option value="">-- Sélectionner un utilisateur --</option>
        <?php foreach ($users as $user): ?>
            <option value="<?= htmlspecialchars($user->id) ?>" <?= isset($currentUser) && $currentUser->id === $user->id ? 'selected' : '' ?>>
                <?= htmlspecialchars($user->firstname) ?> <?= htmlspecialchars($user->lastname) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php if ($currentUser): ?>
    <form class="edit_form" method="post" action="edit_user.php">

        <input type="hidden" name="userId" value="<?= htmlspecialchars($currentUser->id) ?>">

        <label for="firstname">Prénom :</label>
        <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($currentUser->firstname) ?>"><br>

        <label for="lastname">Nom :</label>
        <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($currentUser->lastname) ?>"><br>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($currentUser->email) ?>"><br>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password"><br>

        <label for="tel">Téléphone :</label>
        <input type="tel" id="tel" name="tel" value="<?= htmlspecialchars($currentUser->tel) ?>"><br>

        <label for="address">Adresse :</label>
        <input type="text" id="address" name="address" value="<?= htmlspecialchars($currentUser->address) ?>"><br>

        <label for="city">Ville :</label>
        <input type="text" id="city" name="city" value="<?= htmlspecialchars($currentUser->city) ?>"><br>

        <label for="postal_code">Code Postal :</label>
        <input type="text" id="postal_code" name="postal_code" value="<?= htmlspecialchars($currentUser->postal_code) ?>"><br>

        <label for="country">Pays :</label>
        <input type="text" id="country" name="country" value="<?= htmlspecialchars($currentUser->country) ?>"><br>

        <div class="checkbox-container-user">
            <div class="checkbox-item-user">
                <input type="hidden" name="is_admin" value="0">
                <label for="is_admin">Admin :</label>
                <input type="checkbox" id="is_admin" name="is_admin" value="1" <?= $currentUser->is_admin ? 'checked' : '' ?>><br>
            </div>
        </div>
        <button type="submit">Mettre à jour</button>
    </form>
<?php endif; ?>
</body>
</html>
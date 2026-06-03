<?php

require_once '../includes/db/UserDao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $tel = !empty($_POST['tel']) ? $_POST['tel'] : 0;
    $address = !empty($_POST['address']) ? $_POST['address'] : '';
    $city = !empty($_POST['city']) ? $_POST['city'] : '';
    $postal_code = !empty($_POST['postal_code']) ? $_POST['postal_code'] : 0;
    $country = !empty($_POST['country']) ? $_POST['country'] : '';
    $isAdmin = isset($_POST['is_admin']) ? 1 : 0;

    $userDao = new \db\UserDao();
    $userDao->addUser($firstname, $lastname, $email, $password, $tel, $address, $city, $postal_code, $country, $isAdmin);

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
    <title>Ajouter un utilisateur</title>
</head>
<body>
<h1 class="add_title">Ajouter un utilisateur</h1>
<a href="admin_dashboard.php" class="btn">Retour au Tableau de Bord</a>
<form class="add_form" method="post" action="add_user.php">
    <label for="firstname">Prénom :</label>
    <input type="text" id="firstname" name="firstname" required><br>

    <label for="lastname">Nom :</label>
    <input type="text" id="lastname" name="lastname" required><br>

    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required><br>

    <label for="password">Mot de passe :</label>
    <input type="password" id="password" name="password" required><br>

    <label for="tel">Téléphone :</label>
    <input type="tel" id="tel"><br>

    <label for="address">Adresse :</label>
    <input type="text" id="address"><br>

    <label for="city">Ville :</label>
    <input type="text" id="city"><br>

    <label for="postal_code">Code Postal :</label>
    <input type="text" id="postal_code"><br>

    <label for="country">Pays :</label>
    <input type="text" id="country"><br>

    <div class="checkbox-container-user">
        <div class="checkbox-item-user">
            <label for="is_admin">Admin :</label>
            <input type="checkbox" id="is_admin" name="is_admin">
        </div>
    </div>

    <button type="submit">Ajouter</button>
</form>
</body>
</html>
<?php
require_once 'db/Dao.php';
require_once 'db/UserDao.php';

$users = new \db\UserDao();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $tel = $_POST['tel'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postal_code = $_POST['postal_code'];
    $country = $_POST['country'];

    // Vérifier si tous les champs sont remplis
    if (empty($firstname) || empty($lastname) || empty($email) || empty($password) || empty($tel) || empty($address) || empty($city) || empty($postal_code) || empty($country)) {
        echo "Erreur : Tous les champs sont obligatoires.";
        exit;
    }

    // Valider l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Erreur : Format d'email invalide.";
        exit;
    }

    // Valider le mot de passe (au moins 8 caractères, un chiffre, un caractère spécial et une majuscule)
    if (!preg_match('/^(?=.*[0-9])(?=.*[!@#$%^&*])[a-z-A-Z-0-9!@#$%^&*]{8,}$/', $password)) {
        echo "Erreur : Le mot de passe doit contenir au moins 8 caractères, un chiffre et un caractère spécial.";
        exit;
    }

    // Valider le téléphone (exemple de format : +1234567890 ou 123-456-7890)
    if (!preg_match('/^\+?[0-9]{1,4}?[-. \\\\]?(\(?\d{1,3}?\)?[-. \\\\]?){1,4}[-. \\\\]?\d{1,4}[-. \\\\]?\d{1,9}$/', $tel)) {
        echo "Erreur : Format de téléphone invalide.";
        exit;
    }

    // Hacher le mot de passe
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Définir is_admin à 0 par défaut
    $is_admin = 0;

    // Ajouter l'utilisateur à la base de données
    $success = $users->addUser($firstname, $lastname, $email, $hashed_password, $tel, $address, $city, $postal_code, $country, $is_admin);

    if ($success) {
        header('Location: login.php');
        exit;
    } else {
        echo "Erreur : Impossible d'enregistrer l'utilisateur.";
    }
}
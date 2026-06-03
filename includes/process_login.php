<?php
require_once "db/Dao.php";
require_once "db/UserDao.php";

$users = new \db\UserDao();
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';


    // Validation basique de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse email n'est pas valide.";
    }

    // Si aucune erreur, authentifier l'utilisateur
    if (!isset($error)) {
        // Vérifie l'utilisateur (email et mot de passe)
        $user_id = $users->authenticate($email, $password);

        if ($user_id) {
            // Récupération des informations utilisateur
            $user = $users->getUsersById($user_id);

            if ($user) {
                // Recharger les informations en cas de problème ou de mise à jour
                $_SESSION['user_id'] = $user_id;
                $_SESSION['is_admin'] = (bool)$user->is_admin;

                // Redirection en fonction du rôle
                if ($user->is_admin) {
                    header('Location: ../admin/admin_dashboard.php');
                    exit();
                } else {
                    header('Location: profile.php');
                    exit();
                }
            } else {
                $error = "Les informations utilisateur n'ont pas pu être récupérées.";
            }
        } else {
            $error = "Les identifiants sont incorrects.";
        }

    }

}
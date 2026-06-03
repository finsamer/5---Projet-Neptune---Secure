<?php
session_start();
require_once 'db/UserDao.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $userId = $_SESSION['user_id'];

    $userDao = new \db\UserDao();
    $user = $userDao->getUsersByID($userId);

    if ($user && password_verify($password, $user->password)) {
        if ($userDao->deleteUserByID($userId)) {
            session_destroy();
            header('Location: ../public/index.php');
            exit();
        } else {
            header('Location: profile.php?error=delete_failed');
            exit();
        }
    } else {
        header('Location: profile.php?error=incorrect_password');
        exit();
    }
}

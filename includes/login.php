<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Hotel Neptune</title>
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="../public/css/index.css">
</head>
<body class="body">
<header class="header">
    <img src="../public/image/logo_Neptune.png" alt="Hotel Neptune Logo" class="logo">
    <h1 class="title">Connexion</h1>
    <nav class="nav">
        <ul class="nav-list">
            <li class="nav-item"><a class="nav-link" href="../public/index.php">Accueil</a></li>
            <li class="nav-item"><a class="nav-link" href="rooms.php">Les chambres</a></li>
            <li class="nav-item"><a class="nav-link" href="reservation.php">Réservation</a></li>
            <li class="nav-item"><a class="nav-link" href="../public/about.php">À propos de nous</a></li>
            <li class="nav-item"><a class="nav-link" href="register.php">Inscription</a></li>
        </ul>
    </nav>
</header>
<main class="main">
    <div class="login-container">
        <h2 class="subtitle">Connectez-vous</h2>
        <form action="process_login.php" method="post">
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required><br><br>

            <label for="password">Password:</label><br>
            <div class="input-group">
                <input type="password" id="password" name="password" required class="input-pass">
                <span id="togglePassword" class="input-button">👁️</span>
            </div><br><br>

            <input type="submit" value="Login"><br><br>
            <a href="register.php">Vous voulez vous inscrire ?</a>
        </form>
    </div>
</main>
<footer class="footer">
    <p class="footer-text">&copy; 2024 Hotel Neptune. Tous droits réservés.</p>
</footer>
<script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);
        this.textContent = type === "password" ? "👁️" : "👁️‍🗨️";
    });
</script>
</body>
</html>
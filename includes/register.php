<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Hotel Neptune</title>
    <link rel="icon" href="../public/image/logo_Neptune.png" type="png" alt="Icone Hotel Neptune">
    <link rel="stylesheet" href="../public/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
</head>
<body class="body">
<header class="header">
    <img src="../public/image/logo_Neptune.png" alt="Hotel Neptune Logo" class="logo">
    <h1 class="title">Register</h1>
    <nav class="nav">
        <ul class="nav-list">
            <li class="nav-item"><a class="nav-link" href="../public/index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
            <li class="nav-item"><a class="nav-link" href="reservation.php">Reservation</a></li>
            <li class="nav-item"><a class="nav-link" href="../public/about.php">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        </ul>
    </nav>
</header>
<main class="main">
    <div class="register-container">
        <h2 class="subtitle">Register</h2>
        <form action="process_register.php" method="post">
            <label for="firstname">First Name:</label><br>
            <input type="text" id="firstname" name="firstname" class="input-field" required><br><br>

            <label for="lastname">Last Name:</label><br>
            <input type="text" id="lastname" name="lastname" class="input-field" required><br><br>

            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" class="input-field" required><br><br>

            <label for="password">Password:</label><br>
            <div class="input-group">
                <input type="password" id="password" name="password" required class="input-pass">
                <span id="togglePassword" class="input-button">👁️</span>
            </div><br>

            <label for="tel">Telephone:</label><br>
            <input type="tel" id="tel" name="tel" class="input-field" required><br><br>

            <label for="address">Address:</label><br>
            <input type="text" id="address" name="address" class="input-field" required><br><br>

            <label for="city">City:</label><br>
            <input type="text" id="city" name="city" class="input-field" required><br><br>

            <label for="postal_code">Postal Code:</label><br>
            <input type="text" id="postal_code" name="postal_code" class="input-field" required><br><br>

            <label for="country">Country:</label><br>
            <input type="text" id="country" name="country" class="input-field" required><br><br>

            <input type="submit" value="Register" class="input-field">
        </form>
    </div>
</main>
<footer class="footer-relative">
    <p class="footer-text">&copy; 2024 Hotel Neptune. All rights reserved.</p>
</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#tel");
    window.intlTelInput(input, {
        initialCountry: "auto",
        geoIpLookup: function(callback) {
            fetch('https://ipinfo.io/json')
                .then(response => response.json())
                .then(data => callback(data.country))
                .catch(() => callback('fr'));
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    });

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
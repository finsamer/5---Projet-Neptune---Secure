<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fronton Grec</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
        }

        .pediment {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 31vh; /* Hauteur du fronton */
            background-color: #D2C5BD;
            clip-path: polygon(0 100%, 50% 0, 100% 100%); /* Triangulaire */
            display: flex;
            justify-content: center;

        }

        .circle {
            width: 7%;
            height: 45%;
            background-color: #B5A89B; /* Nuance plus foncée */
            border: 5px solid #DAD1C7; /* Nuance plus claire */
            border-radius: 50%;
        }
    </style>
</head>
<body>
<div class="pediment">
    <div class="circle"></div>
</div>
</body>
</html>
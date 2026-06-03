<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enhanced Greek Temple Design</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Styles -->
    <style>
        body {
            background-color: #436d66;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .temple {
            width: 900px;
            margin: auto;
            position: relative;
        }

        /* Enhanced pediment */
        /* Remove the border from the .pediment */
        /* Enhanced pediment with inner triangles */
        .pediment {
            position: relative;
            background: linear-gradient(to bottom, #e2c08d, #d1a572);
            clip-path: polygon(0% 100%, 50% 0%, 100% 100%);
            height: 200px;
            overflow: hidden;
        }

        /* Outer border */
        .pediment::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            width: calc(100% + 20px);
            height: calc(100% + 20px);
            background: transparent;
            border: 10px solid #a08458;
            clip-path: polygon(0% 100%, 50% 0%, 100% 100%);
            box-sizing: border-box;
            z-index: -1;
        }




        /* Circle inside pediment */
        .circle {
            position: absolute;
            top: 35%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background-color: #a08458;
            border-radius: 50%;
            border: 5px solid #e2c08d;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.3);
        }

      

        /* Base */
        .base {
            background-color: #a08458;
            height: 50px;
            margin-top: -20px;
            border-top: 10px solid #6d5840;
            box-shadow: inset 0 5px 10px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>
<div class="temple">
    <div class="pediment">
        <div class="pediment">

            <div class="circle"></div>
        </div>
    </div>
</body>
</html>
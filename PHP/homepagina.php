<?php

session_start();

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/homepagina.css">
</head>
<body>

<header>

    <h2>GLR Expo</h2>

    <?php if (isset($_SESSION["gebruiker"])) { ?>

            +
        <a href="profiel.php">Mijn profiel</a>
        <a href="uitloggen.php">Uitloggen</a>

    <?php } else { ?>

        <a href="inloggen.php">Inloggen</a>

    <?php } ?>

</header>

<main>
    <h1>Expositie 2026</h1>
    <p>Steun een student van GLR Fotografie bij hun expositie.</p>

    <section class="studenten">

        <div class="student">
            <img src="../IMG/placeholder.jpeg" alt="Lotte">
            <h2>Lotte</h2>
            <div class="balk">
                <div class="percentage" style="width: 70%;"></div>
            </div>
        </div>

        <div class="student">
            <img src="../IMG/placeholder.jpeg" alt="Daan">
            <h2>Daan</h2>
            <div class="balk">
                <div class="percentage" style="width: 40%;"></div>
            </div>
        </div>

        <div class="student">
            <img src="../IMG/placeholder.jpeg" alt="Yara">
            <h2>Yara</h2>
            <div class="balk">
                <div class="percentage" style="width: 90%;"></div>
            </div>
        </div>

        <div class="student">
            <img src="../IMG/placeholder.jpeg" alt="Ruben">
            <h2>Ruben</h2>
            <div class="balk">
                <div class="percentage" style="width: 20%;"></div>
            </div>
        </div>
    </section>
</main>
</body>
</html>
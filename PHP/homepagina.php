<?php

require_once "CONFIG/config.php";

$sql = "SELECT profielen.id, gebruikers.naam, profielen.titel, profielen.beschrijving,
        (SELECT bestandsnaam FROM profiel_fotos
         WHERE profiel_fotos.profiel_id = profielen.id
         LIMIT 1) AS foto
        FROM profielen
        INNER JOIN gebruikers ON gebruikers.id = profielen.gebruiker_id
        WHERE profielen.status = 'goedgekeurd'";

$studenten = $conn->query($sql)->fetchAll();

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

    <nav>
        <?php if (isset($_SESSION["gebruiker_id"])) { ?>
            <a href="profiel.php">Mijn profiel</a>
            <a href="uitloggen.php">Uitloggen</a>
        <?php } else { ?>
            <a href="inloggen.php">Inloggen</a>
            <a href="registreren.php">Registreren</a>
        <?php } ?>
    </nav>
</header>

<main>

    <h1>Expositie 2026</h1>
    <p>Steun een student van GLR Fotografie bij hun expositie.</p>

    <section class="studenten">

        <?php if (count($studenten) > 0) { ?>

            <?php foreach ($studenten as $student) { ?>

                <a class="student-link" href="expositie.php?id=<?= $student["id"] ?>">
                    <article class="student">

                        <?php if ($student["foto"]) { ?>
                            <img src="../uploads/fotos/<?= rawurlencode($student["foto"]) ?>"
                                 alt="Werk van <?= htmlspecialchars($student["naam"]) ?>">
                        <?php } else { ?>
                            <img src="../IMG/placeholder.jpeg" alt="Geen foto beschikbaar">
                        <?php } ?>

                        <div class="student-informatie">
                            <h2><?= htmlspecialchars($student["naam"]) ?></h2>
                            <h3><?= htmlspecialchars($student["titel"]) ?></h3>

                            <p>
                                <?= htmlspecialchars(mb_strimwidth($student["beschrijving"], 0, 130, "...")) ?>
                            </p>

                            <span class="lees-meer">Bekijk expositie →</span>
                        </div>

                    </article>
                </a>

            <?php } ?>

        <?php } else { ?>

            <p>Er zijn nog geen goedgekeurde exposities.</p>

        <?php } ?>

    </section>
</main>
</body>
</html>
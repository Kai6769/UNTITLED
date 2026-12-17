
<?php

require_once "CONFIG/config.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: homepagina.php");
    exit;
}

$sql = "SELECT profielen.*, gebruikers.naam
        FROM profielen
        INNER JOIN gebruikers ON gebruikers.id = profielen.gebruiker_id
        WHERE profielen.id = ? AND profielen.status = 'goedgekeurd'";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    http_response_code(404);
    exit("Deze expositie is niet gevonden.");
}

$sql = "SELECT bestandsnaam FROM profiel_fotos WHERE profiel_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$fotos = $stmt->fetchAll();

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
    <link rel="stylesheet" href="../CSS/expositie.css">
</head>
<body>
<header>
    <h2>GLR Expo</h2>

    <nav>
        <a href="homepagina.php">Home</a>
        <?php if (isset($_SESSION["gebruiker_id"])) { ?>
            <a href="profiel.php">Mijn profiel</a>
            <a href="uitloggen.php">Uitloggen</a>
        <?php } else { ?>
            <a href="inloggen.php">Inloggen</a>
        <?php } ?>
    </nav>
</header>

<main class="expositie">

    <a class="terug" href="homepagina.php">← Terug naar alle studenten</a>

    <section class="expositie-tekst">

        <p class="kleine-titel">GLR EXPO 2026</p>

        <h1><?= htmlspecialchars($student["titel"]) ?></h1>

        <h2><?= htmlspecialchars($student["naam"]) ?></h2>

        <p><?= nl2br(htmlspecialchars($student["beschrijving"])) ?></p>

    </section>

    <?php if (count($fotos) > 0) { ?>

        <section class="expositie-fotos">

            <h2>Foto's van mijn werk</h2>

            <div class="foto-overzicht">

                <?php foreach ($fotos as $foto) { ?>

                    <img src="../uploads/fotos/<?= rawurlencode($foto["bestandsnaam"]) ?>"
                         alt="Werk van <?= htmlspecialchars($student["naam"]) ?>">

                <?php } ?>

            </div>

        </section>

    <?php } ?>

    <?php if (!empty($student["tegenprestaties"])) { ?>

        <section class="tegenprestaties">

            <h2>Steun mijn expositie</h2>

            <p><?= nl2br(htmlspecialchars($student["tegenprestaties"])) ?></p>

        </section>

    <?php } ?>

</main>
</body>
</html>
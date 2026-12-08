<?php
//require_once "./CONFIG/config.php";
//
//if (!isset($_SESSION["gebruiker"])) {
//    header("Location: inloggen.php");
//    exit;
//}
//?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../CSS/profiel.css">
    <title>Document</title>
</head>
<body>

<header>
    <a href="profiel.php">Mijn profiel</a>
    <a href="uitloggen.php">Uitloggen</a>
</header>

<main class="profiel">

    <div class="melding">
        💡 Vertel waar je expositie over gaat en waarom je dit onderwerp koos.
    </div>
    <form>

        <label for="titel">Naam en titel</label>
        <input type="text" id="titel" placeholder="Bijv. Lotte · Stille straten">

        <label for="over">Over jezelf</label>
        <textarea id="over" placeholder="Vertel iets over jezelf en je expositie..."></textarea>

        <label for="filmpje">Filmpje (max. 50 MB)</label>
        <input type="file" id="filmpje" accept="video/*">

        <label>Foto's van je werk</label>
        <div class="fotos">
            <input type="file" accept="image/*">
            <input type="file" accept="image/*">
            <input type="file" accept="image/*">
        </div>

        <label for="prijzen">Tegenprestaties</label>
        <input type="text" id="prijzen" placeholder="Bijv. €5 Ansichtkaart · €25 A4-print">

        <button type="button">Insturen ter controle</button>
    </form>
</main>
</body>
</html>
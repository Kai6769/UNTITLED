<?php

require_once "CONFIG/config.php";

$fout = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $naam = trim($_POST["naam"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $wachtwoord = $_POST["wachtwoord"] ?? "";

    if ($naam == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($wachtwoord) < 8) {

        $fout = "Controleer je gegevens. Je wachtwoord moet minimaal 8 tekens hebben.";

    } else {

        $sql = "SELECT id FROM gebruikers WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->fetch()) {

            $fout = "Dit e-mailadres bestaat al.";

        } else {

            $wachtwoord = password_hash($wachtwoord, PASSWORD_DEFAULT);

            $sql = "INSERT INTO gebruikers (naam, email, wachtwoord) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$naam, $email, $wachtwoord]);

            header("Location: inloggen.php");
            exit;
        }
    }
}

?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/registreren.css">
</head>
<body>
<header>
    <a href="homepagina.php">GLR Expo</a>
</header>

<main class="formulier-pagina">

    <h1>Registreren</h1>

    <?php if ($fout != "") { ?>
        <p class="melding fout"><?= htmlspecialchars($fout) ?></p>
    <?php } ?>

    <form method="POST">

        <label for="naam">Naam</label>
        <input type="text" id="naam" name="naam" required>

        <label for="email">E-mailadres</label>
        <input type="email" id="email" name="email" required>

        <label for="wachtwoord">Wachtwoord</label>
        <input type="password" id="wachtwoord" name="wachtwoord" minlength="8" required>

        <button type="submit">Registreren</button>

    </form>

    <p>Heb je al een account?</p>
    <a href="inloggen.php">Inloggen</a>

</main>
</body>
</html>
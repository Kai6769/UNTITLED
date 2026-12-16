<?php

require_once "CONFIG/config.php";

$fout = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $wachtwoord = $_POST["wachtwoord"] ?? "";

    $sql = "SELECT * FROM gebruikers WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);

    $gebruiker = $stmt->fetch();

    if ($gebruiker && password_verify($wachtwoord, $gebruiker["wachtwoord"])) {

        session_regenerate_id(true);

        $_SESSION["gebruiker"] = $gebruiker["naam"];
        $_SESSION["gebruiker_id"] = $gebruiker["id"];

        header("Location: homepagina.php");
        exit;

    } else {

        $fout = "E-mailadres of wachtwoord is niet juist.";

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
    <link rel="stylesheet" href="../CSS/inloggen.css">
</head>
<body>
<header>
    <a href="homepagina.php">GLR Expo</a>
</header>

<main class="formulier-pagina">

    <h1>Inloggen</h1>

    <?php if ($fout != "") { ?>
        <p class="melding fout"><?= htmlspecialchars($fout) ?></p>
    <?php } ?>

    <form method="POST">

        <label for="email">E-mailadres</label>
        <input type="email" id="email" name="email" required>

        <label for="wachtwoord">Wachtwoord</label>
        <input type="password" id="wachtwoord" name="wachtwoord" required>

        <button type="submit">Inloggen</button>

    </form>

    <p>Nog geen account?</p>
    <a href="registreren.php">Registreren</a>
</main>
</body>
</html>

<?php

require_once "CONFIG/config.php";

if (!isset($_SESSION["gebruiker_id"])) {
    header("Location: inloggen.php");
    exit;
}

$gebruiker_id = $_SESSION["gebruiker_id"];
$fout = "";
$bericht = "";

$sql = "SELECT * FROM profielen WHERE gebruiker_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$gebruiker_id]);
$profiel = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titel = trim($_POST["titel"] ?? "");
    $beschrijving = trim($_POST["beschrijving"] ?? "");
    $tegenprestaties = trim($_POST["tegenprestaties"] ?? "");

    if ($titel == "" || $beschrijving == "") {

        $fout = "Vul de titel en beschrijving in.";

    } else {

        if ($profiel) {

            $sql = "UPDATE profielen SET titel = ?, beschrijving = ?, tegenprestaties = ? WHERE gebruiker_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$titel, $beschrijving, $tegenprestaties, $gebruiker_id]);

            $profiel_id = $profiel["id"];

        } else {

            $sql = "INSERT INTO profielen (gebruiker_id, titel, beschrijving, tegenprestaties) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$gebruiker_id, $titel, $beschrijving, $tegenprestaties]);

            $profiel_id = $conn->lastInsertId();

        }

        if (isset($_FILES["fotos"])) {

            $sql = "SELECT COUNT(*) FROM profiel_fotos WHERE profiel_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$profiel_id]);
            $aantal = $stmt->fetchColumn();

            foreach ($_FILES["fotos"]["name"] as $i => $naam) {

                if ($_FILES["fotos"]["error"][$i] == UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                if ($_FILES["fotos"]["error"][$i] != UPLOAD_ERR_OK) {
                    $fout = "Er is iets misgegaan met het uploaden.";
                    break;
                }

                if ($aantal >= 3) {
                    $fout = "Je kunt maximaal 3 foto's uploaden.";
                    break;
                }

                if ($_FILES["fotos"]["size"][$i] > 5 * 1024 * 1024) {
                    $fout = "Een foto mag maximaal 5 MB zijn.";
                    break;
                }

                $type = mime_content_type($_FILES["fotos"]["tmp_name"][$i]);

                $toegestaan = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                ];

                if (!isset($toegestaan[$type])) {
                    $fout = "Gebruik alleen JPG, PNG of WEBP.";
                    break;
                }

                $map = "../uploads/fotos/";

                if (!is_dir($map)) {
                    mkdir($map, 0755, true);
                }

                $bestandsnaam = bin2hex(random_bytes(12)) . "." . $toegestaan[$type];

                if (move_uploaded_file($_FILES["fotos"]["tmp_name"][$i], $map . $bestandsnaam)) {

                    $sql = "INSERT INTO profiel_fotos (profiel_id, bestandsnaam) VALUES (?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$profiel_id, $bestandsnaam]);

                    $aantal++;

                } else {

                    $fout = "Foto kon niet worden opgeslagen.";
                    break;

                }
            }
        }

        if ($fout == "" && isset($_POST["insturen"])) {

            $sql = "UPDATE profielen SET status = 'ingediend' WHERE gebruiker_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$gebruiker_id]);

            $bericht = "Je expositie is ingestuurd ter controle.";

        } elseif ($fout == "") {

            $bericht = "Je profiel is opgeslagen.";

        }

        $stmt = $conn->prepare("SELECT * FROM profielen WHERE gebruiker_id = ?");
        $stmt->execute([$gebruiker_id]);
        $profiel = $stmt->fetch();
    }
}

$fotos = [];

if ($profiel) {
    $stmt = $conn->prepare("SELECT * FROM profiel_fotos WHERE profiel_id = ?");
    $stmt->execute([$profiel["id"]]);
    $fotos = $stmt->fetchAll();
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
    <link rel="stylesheet" href="../CSS/profiel.css">
</head>
<body>
<header>
    <a href="homepagina.php">GLR Expo</a>
    <div>
        <a href="homepagina.php">Home</a>
        <a href="uitloggen.php">Uitloggen</a>
    </div>
</header>

<main class="profiel">

    <div class="melding">
        Vertel waar je expositie over gaat en waarom je dit onderwerp koos.
    </div>

    <?php if ($fout != "") { ?>
        <p class="fout"><?= htmlspecialchars($fout) ?></p>
    <?php } ?>

    <?php if ($bericht != "") { ?>
        <p class="goed"><?= htmlspecialchars($bericht) ?></p>
    <?php } ?>

    <?php if ($profiel) { ?>
        <p>Status: <?= htmlspecialchars($profiel["status"]) ?></p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label for="titel">Naam en titel</label>
        <input
                type="text"
                id="titel"
                name="titel"
                value="<?= htmlspecialchars($profiel["titel"] ?? ($_SESSION["gebruiker"] . " · ")) ?>"
                placeholder="Bijv. Lotte · Stille straten"
                required
        >

        <label for="beschrijving">Over jezelf</label>
        <textarea
                id="beschrijving"
                name="beschrijving"
                placeholder="Vertel iets over jezelf en je expositie..."
                required
        ><?= htmlspecialchars($profiel["beschrijving"] ?? "") ?></textarea>

        <label for="fotos">Foto's van je werk (maximaal 3)</label>
        <input type="file" id="fotos" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple>

        <div class="bestaande-fotos">
            <?php foreach ($fotos as $foto) { ?>
                <img src="../uploads/fotos/<?= rawurlencode($foto["bestandsnaam"]) ?>" alt="Foto van mijn werk">
            <?php } ?>
        </div>

        <label for="tegenprestaties">Tegenprestaties</label>
        <input
                type="text"
                id="tegenprestaties"
                name="tegenprestaties"
                value="<?= htmlspecialchars($profiel["tegenprestaties"] ?? "") ?>"
                placeholder="Bijv. €5 Ansichtkaart · €25 A4-print"
        >

        <button type="submit" name="opslaan">Opslaan</button>
        <button type="submit" name="insturen">Insturen ter controle</button>

    </form>
</main>
</body>
</html>
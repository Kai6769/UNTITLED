<?php

require_once "CONFIG/config.php";

if (!isset($_SESSION["gebruiker"])) {
    header("Location: inloggen.php");
    exit;
}

?>
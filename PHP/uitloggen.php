<?php

require_once "CONFIG/config.php";

$_SESSION = [];

session_destroy();

header("Location: homepagina.php");
exit;

?>
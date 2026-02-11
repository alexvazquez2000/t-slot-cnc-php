<?php
include "includes/functions.php";

$config = loadConfig();
$series = $_POST['series'];

if (!isset($config[$series])) {
    die("Invalid series.");
}

$gcode = generateGCodeTemplate($series, $config[$series]);

$filename = "generated/" . str_replace(" ", "_", $series) . "_" . time() . ".nc";

file_put_contents($filename, $gcode);

header("Location: index.php");
exit;

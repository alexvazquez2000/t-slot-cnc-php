<?php

function loadConfig() {
    return json_decode(file_get_contents("config.json"), true);
}

function saveConfig($data) {
    file_put_contents("config.json", json_encode($data, JSON_PRETTY_PRINT));
}

function generateGCodeTemplate($series, $values) {

    $gcode = "(G-Code Template for $series)\n";
    $gcode .= "G21 (Metric Mode)\n";
    $gcode .= "G90 (Absolute Positioning)\n";
    $gcode .= "\n";
    $gcode .= "(Access Hole Diameter: {$values['access_hole_diameter']})\n";
    $gcode .= "(Access Hole Y Offset: {$values['access_hole_y_offset']})\n";
    $gcode .= "(Width: {$values['width']})\n";
    $gcode .= "(Counterbore Diameter: {$values['counterbore_diameter']})\n";
    $gcode .= "(Counterbore Y Offset: {$values['counterbore_y_offset']})\n";
    $gcode .= "\n";
    $gcode .= "M30\n";

    return $gcode;
}

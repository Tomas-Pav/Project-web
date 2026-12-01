<?php
$points=[18,24,12,30,27,9,21,15];
$points[9]=24;
$pocet=(count($points));
$prvni=$points[0];
$posledni=$points[9];
echo "ukol-A";
echo "<br>";
echo "pocet cisel:".$pocet;
echo "<br>";
echo "prvni cislo:".$prvni;
echo "<br>";
echo "posledni cislo:".$posledni;
echo "<br>";
echo "ukol-B";
echo "<ul>";
foreach ($points as $point) {
    echo "<ol><li>".$point."</li></ol>";
}
echo "</ul>";
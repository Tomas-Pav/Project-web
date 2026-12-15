<?php
$prices=[450,1200,320,2500,890,1500,3100];
$prices[]=950;

echo "<h1>1.Základní udaje</h1>";
echo "<p>";
echo "<br>";
echo "pocet prvku v poli". count($prices);
echo "<br>";
echo "hdonota na prvním míste". $prices[0];
echo "<br>";
echo "hodnota na poslednim miste". $prices[count($prices)-1];
echo "<br>";
echo "</p>";
echo "<table border='1'>";
for ($j=0; $j <count($prices); $j++) {
    echo "<thead>";
    echo "<tr>";
    if ($prices[$j]<500) {
        echo "levne";
    }
    else if ($prices[$j]>500 && $prices[$j]<999) {
        echo "sřední třída";
    }
    else if ($prices[$j]>2000) {
        echo "premiova";
        echo ($style="background-color: #fdecea;");
    }
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

echo "</tbody>";

echo "</tr>";

    echo "<tfoot>";
    echo "<tr>";
echo "<tr=colspan=4>";
echo "celková hodnota ve sklade".print_r($prices)."kč";
echo "</tr>";
echo "</tfoot>";
echo "</table>";
$sum=0;
$max=0;
$delit100=0;
$pocet_male_rozmezi=0;
echo "<ul>";

foreach ($prices as $price) {

        $sum += $price;



    if ($max < $price) {
        $max = $price;
    }
    if ($price > 500&&$price <= 1500) {
        $pocet_male_rozmezi++;
    }
    if ($price%100==0) {
        $delit100++;
    }
}}
    echo "<br>";
    echo "<li>nejvetsi hodnota ". $max."</li>";
    echo "<br>";
    echo "<li>prumerná cena položky ". round($sum/5,2)."</li>";
    echo "<br>";
    echo "<li>pocet polozek v malém rozmezí ". $pocet_male_rozmezi."</li>";
    echo "<br>";
    echo "<li>pocet delitelny 100 = ".$delit100."</li>";
    echo "<br>";

    echo "</ul>";
do{
$i=7;
echo "vypis pozpatku ".print_r($prices[$i])."|";
$i--;
}
while($i==0);


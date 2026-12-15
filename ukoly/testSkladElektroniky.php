<?php
$prices=[450,1200,320,2500,890,1500,3100];
$prices[]=950;

echo "<h1>1.Základní udaje</h1>";
echo "<p>";
echo "pocet prvku v poli".count($prices);
echo $prices[0];
echo $prices[count($prices)-1];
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
    for ($i = 1; $i <= count($prices); $i++) {
        $sum += $price;

    }

    if ($max < $price) {
        $max = $price;
    }
    if ($price > 500&&$price <= 1500) {
        $pocet_male_rozmezi++;
    }
    if ($price%100==0) {
        $delit100++;
    }
}

    echo "nejvetsi hodnota: ".$max;
    echo "prumerná cena položky".round($sum/5,2);
    echo "pocet polozek v malém rozmezí".$pocet_male_rozmezi;
    echo "pocet delitelny 100".$delit100;

    echo "</ul>";
do{
$i=7;
echo print_r($prices[$i])."|";
$i--;
}
while($i==0);

}
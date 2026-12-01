<?php
/*
//ukol A
$movies=["pirates of the carabean","dark knight","openheimer"."avenegrs"];
echo $movies[0];
echo $movies[3];
$movies[]="davids adventures";
echo "počet filmu v poli:" .count($movies);
//ukol B
echo"<ul>";
foreach($movies as $movie1){
    echo "<li>". htmlspecialchars($movie1)."</li>";
}

//ukol C
$sum=0;
$grades=[1,2,1,3,2,1,4];
for($i=1;$i<= count($grades);$i++){
$sum+=$grades[$i];
}
$prumer =$sum/5;
 round($prumer,2);
 echo "prumer".$prumer;
*/
$tepledny=0;

$tempetures=[18,22,25,19,27,24,16];
foreach ($tempetures as $tempetute){
    if($tempetute>23){
$tepledny++;
    }
}
echo $tepledny;
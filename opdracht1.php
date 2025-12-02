<?php
$array=[13, 4, 78, 23, 6];
echo "De array heeft de volgende waarden:";
echo "<br>";
foreach ($array as $value) {
    echo $value;
    echo " ";
}
echo "<br>";
echo "<br>";
$array[]= 9;
echo "de array heeft de volgonde waarden:";
echo "<br>";
foreach($array as $value) {
    echo $value;
    echo " ";
}
echo "<br>";
$hoogste = 0;
foreach ($array as $value) {
    if($value > $hoogste) {
        $hoogste = $value;
    }
}
echo "Het hoogste getal in de lijst is: " . $hoogste;
?>
<?php
echo "de getallen zijn:";
echo "<br>";
for($getal=1;$getal<=10;$getal++){
    echo"getal $getal";
    echo "<br>";
}
echo "<br>"; 
echo "de getallen zijn:";
echo "<br>";   
for($getal=10;$getal>=1;$getal--){
    echo"getal $getal";
    echo "<br>";
}
echo "<br>";
$kleuren = ["rood", "blauw", "groen", "geel"];
echo "De kleuren zijn:";
echo "<br>";
for($i=3;$i>=0;$i--){
    echo $kleuren[$i];
    echo "<br>";
}

?>
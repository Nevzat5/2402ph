<?php
$sayi = rand(1, 9999);
echo $sayi;
echo "<br>";

switch(true){
    case ($sayi > 1000):
        echo "Bu sayi 4 basamakli.";
        break;
    case ($sayi > 100):
        echo "Bu sayi 3 basamakli.";
        break;
    case ($sayi > 10):
        echo "Bu sayi 2 basamakli.";
        break;
    default:
        echo "Bu sayi tek basamakli.";
        break;
}
?>

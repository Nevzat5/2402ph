<?php
$sayi = 100;
$adim_sayisi = 0;

while ($sayi > 0){
    echo $sayi;
    echo "<br>";
    $sayi -= rand(1,7);
    $adim_sayisi++;
}

echo "<br>";
echo "Adım Sayısı: $adim_sayisi";

?>
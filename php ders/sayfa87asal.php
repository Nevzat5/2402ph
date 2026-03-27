<?php
$iterasyon = 100;
for ($sayi = 1; $sayi <= $iterasyon; $sayi++) {
    if ($sayi < 2) continue;

    $asal = true;

    for ($i = 2; $i * $i <= $sayi; $i++) {
        if ($sayi % $i == 0) {
            $asal = false;
            break;
        }
    }

    if ($asal) {
        echo $sayi . "<br>";
    }
}
?>

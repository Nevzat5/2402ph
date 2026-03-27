<?php
$sayi = rand(1,1999);

echo $sayi;
echo "<br>";
if($sayi > 1000){
    echo "Bu sayi 4 basamakli.";
}
else if($sayi > 100){
    echo "Bu sayi 3 basamakli.";
}
else if($sayi > 10){
    echo "Bu sayi 2 basamakli.";
}
else{
    echo "Bu sayi tek basamakli.";
}
?>

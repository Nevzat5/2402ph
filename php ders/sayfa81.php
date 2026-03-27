<?php
$saat = date("H");

//echo $saat;
$saat += 3;
echo $saat;

echo "<br>";
if($saat <= 6){
    echo "Gece";
}
else if($saat <=12){
    echo "Ogleden once.";
}
else if($saat <=18){
    echo "Ikindi.";
}
else{
    echo "Aksam";
}

?>

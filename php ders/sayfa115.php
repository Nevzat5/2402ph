<?php
if($_POST){
    echo "<h4>Formdan Gelen Bilgiler</h4>";
    echo "Ad ve Soyad: ".$_POST['adsoyad']."<br>";
    echo "Cinsiyet: ".$_POST['cinsiyet']."<br>";
    echo "<br><br>Yabancı Diller<br>";
    foreach ($_POST['dil'] as $anahtar => $deger) { echo $deger."<br>";
    }
}
?>
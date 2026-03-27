<?php
if(isset($_POST['kursdili2'])){
    
    echo "Sectiginiz diller: ";
    echo "<br>";

    foreach($_POST['kursdili2'] as $anahtar => $deger){
        echo $deger;
        echo "<br>";
    }

}
?>
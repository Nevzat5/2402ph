<?php
// $a = 15; //etkilemez
// $a = "ne"; //etkilemez
$ne = 20; //etkilemez
//$_POST['ne'] = 'qewasdfgh'; //etkiler; var yazdırır.

//$a = isset($_POST['ne']) ? "Var" : "Yok";
$a = isset($ne) ? "Var" : "Yok";
echo $a;

?>
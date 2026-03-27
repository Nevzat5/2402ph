<?php //ARRAY TANIMLAMA VE YAZDIRMA
//ARRAY’LER ECHO ve PRINT ile yazdırılamaz,
//PRINT_R veya VAR_DUMP kullanılabilir
$array1 = array(1, 3, 5, 7, 9);

echo 'array1 türü: ', gettype($array1), '<br>';

print_r($array1);

echo '<br><br>';

var_dump($array1);

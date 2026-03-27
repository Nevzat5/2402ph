<?php //ARRAYLER TANIMLANMIS VE DEGERI OLAN DEGISKENLERI
//ICEREBILIR
$num1 = 68;
$num2 = 88.8;
$text = "Hello World";
$array1 = array( $num1, $num2 , $text, 7, 9 );

echo 'array1 türü: ', gettype($array1), '<br>';
print_r($array1);
echo '<br><br>';
var_dump($array1);?>

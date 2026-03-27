<?php //DEGISKEN TURUNU DEGISTIRME
$num1 = 68;
$num2 = 88.8;
$text = "Hello World";
$ikilik = true;

echo $num1, ' türü: ', gettype($num1), '<br>';
echo $num2, ' türü: ', gettype($num2), '<br>';
echo $text, ' türü: ', gettype($text), '<br>';
echo $ikilik, ' türü: ', gettype($ikilik), '<br>', '<br>';

settype($num1, "string");
echo $num1, ' türü: ', gettype($num1), '<br>';
settype($num2, "integer");
echo $num2, ' türü: ', gettype($num2), '<br>';
settype($text, "double");
echo $text, ' türü: ', gettype($text), '<br>';
settype($ikilik, "string");
echo $ikilik, ' türü: ', gettype($ikilik), '<br>';
?>

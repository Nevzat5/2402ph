<?php
if ($_POST) {
    echo "Adınız: " . htmlspecialchars($_POST['ad']) . "<br>";
    echo "Soyadınız: " . htmlspecialchars($_POST['soyad']);
}
?>
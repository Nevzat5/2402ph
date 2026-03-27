<!DOCTYPE html>
<html>
<head>
    <title>PHP ve HTML iç içe</title>
    <meta charset="utf-8">
</head>
<body>
    Bu HTML satırıdır 5678<br>
    
    <?php echo "Bu PHP satırıdır 1234<br>"; ?>
    Bu ikinci HTML satırıdır <br>
    <?php
        echo "Bu ikinci PHP satırıdır <br>";
        echo "Bu üçüncü PHP satırıdır<br><br>";
        echo    "HTML doğrudan tarayıcıya gönderilir ve görüntülenir.<br>
                PHP kodu ise sunucu tarafında çalışır ve sonucu HTML olarak istemciye (tarayıcıya) gönderir.";
        echo    "HTML sabit bir içeriktir. Sayfa her yüklendiğinde aynı içerik gösterilir.
                PHP dinamik içerik üretebilir, yani değişkenler, veritabanı verileri, kullanıcı girdileriyle farklı çıktılar oluşturabilir.";
    ?>
</body>
</html>

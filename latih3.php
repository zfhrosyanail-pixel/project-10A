<!DOCTYPE html>
<html>
    <head>
        <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
Kapal Asing, Silakan identifikasi diri Anda! <br>
<?php
// Berikut ini adalah inisiasi beberapa variabel
$namad = "Bejo";
$namat = "Noto";
$namab = "Negoro";
?>
<?php
       print("Saya $namad $namat $namab,kapten kapal.</b>");
       print $namad . $namat . $namab;
echo "<b>Ini adalah kapal Ferdasi Planet USS Enterprise.<br>";
echo "saya $namad $namat $namab, kapten kapal.</b>";
?>
</body>
</html>
<?php

include("baglanti.php");

if(isset($_POST["kaydet"]))
{
    $ad = $_POST["ad"];
    $soyad = $_POST["soyad"];
    $tc = $_POST["tc"];
    $tel = $_POST["tel"];
    $mail = $_POST["mail"];
    $ehliyet = $_POST["ehliyet"];
    $kullanici = $_POST["kullanici"];
    $sifre = $_POST["sifre"];

    $sql = "INSERT INTO rent_musteriler
    (
        musteri_ad,
        musteri_soyad,
        musteri_tc,
        musteri_tel,
        musteri_mail,
        ehliyet_no,
        kullanici_adi,
        sifre
    )
    VALUES
    (
        '$ad',
        '$soyad',
        '$tc',
        '$tel',
        '$mail',
        '$ehliyet',
        '$kullanici',
        '$sifre'
    )";

    if(mysqli_query($baglanti,$sql))
    {
        echo "<script>
        alert('Kayıt Başarılı');
        window.location='index.php';
        </script>";
    }
    else
    {
        echo "Hata Oluştu";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Kayıt Ol</title>

<style>

body{
    background:#f2f2f2;
    font-family:Arial;
}

.kutu{
    width:500px;
    margin:30px auto;
    background:white;
    padding:30px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin-top:8px;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    font-size:18px;
}

</style>

</head>

<body>

<div class="kutu">

<h2>Kayıt Ol</h2>

<form method="post">

<input type="text" name="ad" placeholder="Ad" required>

<input type="text" name="soyad" placeholder="Soyad" required>

<input type="text" name="tc" placeholder="TC Kimlik No" required>

<input type="text" name="tel" placeholder="Telefon" required>

<input type="email" name="mail" placeholder="E-Mail" required>

<input type="text" name="ehliyet" placeholder="Ehliyet No" required>

<input type="text" name="kullanici" placeholder="Kullanıcı Adı" required>

<input type="password" name="sifre" placeholder="Şifre" required>

<button type="submit" name="kaydet">
KAYIT OL
</button>

</form>

</div>

</body>
</html>
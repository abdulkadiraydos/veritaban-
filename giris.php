<?php

session_start();
include("baglanti.php");

$kullanici_adi = $_POST["kullanici_adi"] ?? '';
$sifre = $_POST["sifre"] ?? '';

$sql = "SELECT * FROM rent_musteriler
        WHERE kullanici_adi='$kullanici_adi'
        AND sifre='$sifre'";

$sonuc = mysqli_query($baglanti, $sql);

if(!$sonuc)
{
    die("SQL HATA: " . mysqli_error($baglanti));
}
if(mysqli_num_rows($sonuc) > 0)
{
    $kullanici = mysqli_fetch_assoc($sonuc);

    $_SESSION["musteri_id"] = $kullanici["musteri_id"];
    $_SESSION["ad"] = $kullanici["musteri_ad"];
    $_SESSION["soyad"] = $kullanici["musteri_soyad"];

    // rolü BURADA alıyoruz (doğru yer)
    $_SESSION["rol"] = $kullanici["rol"];

    header("Location: anasayfa.php");
    exit();
}
else
{
    echo "<script>
        alert('Kullanıcı adı veya şifre hatalı');
        window.location='index.php';
    </script>";
}

?>
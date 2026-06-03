<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

/* ÖDEME EKLE */
if(isset($_POST["odeme_ekle"]))
{
    $kiralama_id = $_POST["kiralama_id"];

    $odeme_tarih = str_replace("T"," ",$_POST["odeme_tarih"]).":00";
    $odeme_tutar = $_POST["odeme_tutar"];
    $odeme_tur = $_POST["odeme_tur"];
    $odeme_aciklama = $_POST["odeme_aciklama"];

    $sql = "INSERT INTO rent_odemeler
    (kiralama_id, odeme_tarih, odeme_tutar, odeme_tur, odeme_aciklama)
    VALUES
    ('$kiralama_id','$odeme_tarih','$odeme_tutar','$odeme_tur','$odeme_aciklama')";

    if(!mysqli_query($baglanti,$sql))
    {
        echo "<script>alert('Hata: ".mysqli_error($baglanti)."');</script>";
    }
}

/* KİRALAMALAR (DROPDOWN İÇİN) */
$kiralamalar = mysqli_query($baglanti,"
SELECT k.kiralama_id,
       m.musteri_ad,
       m.musteri_soyad,
       a.arac_marka,
       a.arac_model
FROM rent_kiralamalar k
INNER JOIN rent_musteriler m ON k.musteri_id=m.musteri_id
INNER JOIN rent_araclar a ON k.arac_id=a.arac_id
ORDER BY k.kiralama_id DESC
");

/* ÖDEMELER */
$odemeler = mysqli_query($baglanti,"
SELECT o.*,
       m.musteri_ad,
       m.musteri_soyad,
       a.arac_marka,
       a.arac_model
FROM rent_odemeler o
INNER JOIN rent_kiralamalar k ON o.kiralama_id=k.kiralama_id
INNER JOIN rent_musteriler m ON k.musteri_id=m.musteri_id
INNER JOIN rent_araclar a ON k.arac_id=a.arac_id
ORDER BY o.odeme_id DESC
");
?>
<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

if(isset($_POST["kirala"]))
{
    $musteri_id = $_SESSION["musteri_id"];
    $arac_id = $_POST["arac_id"];

    // datetime-local düzeltme
    $alis_tarihi = str_replace("T"," ",$_POST["alis_tarihi"]) . ":00";
    $iade_tarihi = str_replace("T"," ",$_POST["iade_tarihi"]) . ":00";

    $sql = "SELECT arac_gunluk_ucret FROM rent_araclar WHERE arac_id='$arac_id'";
    $sonuc = mysqli_query($baglanti,$sql);
    $arac = mysqli_fetch_assoc($sonuc);

    if(!$arac)
    {
        echo "<script>alert('Araç bulunamadı');</script>";
    }
    else
    {
        $gunluk_ucret = $arac["arac_gunluk_ucret"];

        $gun = ceil((strtotime($iade_tarihi)-strtotime($alis_tarihi))/86400);

        if($gun <= 0)
        {
            $gun = 1;
        }

        $toplam = $gun * $gunluk_ucret;

        $ekle = "INSERT INTO rent_kiralamalar
        (musteri_id,arac_id,alis_tarihi,iade_tarihi,toplam_tutar)
        VALUES
        ('$musteri_id','$arac_id','$alis_tarihi','$iade_tarihi','$toplam')";

        if(mysqli_query($baglanti,$ekle))
        {
            echo "<script>alert('Araç başarıyla kiralandı'); window.location='kiralamalarim.php';</script>";
        }
        else
        {
            echo "<script>alert('Hata: ".mysqli_error($baglanti)."');</script>";
        }
    }
}

$araclar = mysqli_query($baglanti,
"SELECT * FROM rent_araclar WHERE arac_durum='Mevcut'");
?>
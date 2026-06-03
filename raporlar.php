<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

$toplam_arac = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT COUNT(*) AS toplam FROM rent_araclar")
);

$toplam_kiralama = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT COUNT(*) AS toplam FROM rent_kiralamalar")
);

$toplam_gelir = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT IFNULL(SUM(odeme_tutar),0) AS toplam FROM rent_odemeler")
);

$musait = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT COUNT(*) AS toplam
     FROM rent_araclar
     WHERE arac_durum='Mevcut'")
);

$kirada = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT COUNT(*) AS toplam
     FROM rent_araclar
     WHERE arac_durum='Kirada'")
);

$populer = mysqli_query($baglanti,"
SELECT
a.arac_marka,
a.arac_model,
COUNT(*) AS adet
FROM rent_kiralamalar k
INNER JOIN rent_araclar a
ON k.arac_id=a.arac_id
GROUP BY a.arac_id
ORDER BY adet DESC
LIMIT 1
");

$en_cok = mysqli_fetch_assoc($populer);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Raporlar</title>

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family:Arial;
}

.navbar{
    background:#0d6efd;
    color:white;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
}

.container{
    width:95%;
    margin:25px auto;
}

.cards{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
}

.card{
    flex:1;
    min-width:220px;
    background:white;
    border-radius:12px;
    padding:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.card h3{
    margin:0;
    color:#666;
}

.sayi{
    font-size:30px;
    margin-top:10px;
    font-weight:bold;
    color:#0d6efd;
}

.detay{
    background:white;
    margin-top:20px;
    padding:20px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

a{
    text-decoration:none;
    color:#0d6efd;
    font-weight:bold;
}

</style>
</head>

<body>

<div class="navbar">

    <div>
        📊 Sistem Raporları
    </div>

    <div>
        <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
    </div>

</div>

<div class="container">

    <div class="cards">

        <div class="card">
            <h3>Toplam Araç</h3>
            <div class="sayi">
                <?php echo $toplam_arac["toplam"]; ?>
            </div>
        </div>

        <div class="card">
            <h3>Toplam Kiralama</h3>
            <div class="sayi">
                <?php echo $toplam_kiralama["toplam"]; ?>
            </div>
        </div>

        <div class="card">
            <h3>Toplam Gelir</h3>
            <div class="sayi">
                <?php echo number_format($toplam_gelir["toplam"],2); ?> ₺
            </div>
        </div>

        <div class="card">
            <h3>Müsait Araç</h3>
            <div class="sayi">
                <?php echo $musait["toplam"]; ?>
            </div>
        </div>

        <div class="card">
            <h3>Kiradaki Araç</h3>
            <div class="sayi">
                <?php echo $kirada["toplam"]; ?>
            </div>
        </div>

    </div>

    <div class="detay">

        <h2>🚗 En Çok Kiralanan Araç</h2>

        <?php
        if($en_cok)
        {
            echo "<h3>" .
            $en_cok["arac_marka"] .
            " " .
            $en_cok["arac_model"] .
            "</h3>";

            echo "<p>";
            echo $en_cok["adet"];
            echo " kez kiralanmış.";
            echo "</p>";
        }
        else
        {
            echo "Henüz kiralama bulunmuyor.";
        }
        ?>

    </div>

    <br>

    <a href="anasayfa.php">
        ← Ana Sayfaya Dön
    </a>

</div>

</body>
</html>
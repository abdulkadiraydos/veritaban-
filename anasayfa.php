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
)["toplam"];

$musait_arac = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT COUNT(*) AS toplam
     FROM rent_araclar
     WHERE arac_durum='Mevcut'")
)["toplam"];

$kiradaki_arac = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT COUNT(*) AS toplam
     FROM rent_araclar
     WHERE arac_durum='Kirada'")
)["toplam"];

$toplam_kiralama = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT COUNT(*) AS toplam
     FROM rent_kiralamalar")
)["toplam"];

$toplam_gelir = mysqli_fetch_assoc(
    mysqli_query($baglanti,
    "SELECT IFNULL(SUM(odeme_tutar),0) AS toplam
     FROM rent_odemeler")
)["toplam"];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Araç Kiralama Sistemi</title>

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family:Arial, sans-serif;
}

.navbar{
    background:#0d6efd;
    color:white;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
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
    font-size:16px;
}

.card .sayi{
    margin-top:10px;
    font-size:32px;
    font-weight:bold;
    color:#0d6efd;
}

.menu{
    margin-top:30px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.btn{
    background:white;
    text-decoration:none;
    color:#333;
    padding:20px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    transition:0.2s;
}

.btn:hover{
    transform:translateY(-3px);
}

.welcome{
    margin:20px 0;
    font-size:20px;
}

</style>
</head>

<body>

<div class="navbar">
    <div>
        🚗 Araç Kiralama Otomasyonu
    </div>

    <div>
        <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
    </div>
</div>

<div class="container">

    <div class="welcome">
        Hoş geldiniz,
        <strong>
            <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
        </strong>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Toplam Araç</h3>
            <div class="sayi">
                <?php echo $toplam_arac; ?>
            </div>
        </div>

        <div class="card">
            <h3>Müsait Araç</h3>
            <div class="sayi">
                <?php echo $musait_arac; ?>
            </div>
        </div>

        <div class="card">
            <h3>Kiradaki Araç</h3>
            <div class="sayi">
                <?php echo $kiradaki_arac; ?>
            </div>
        </div>

        <div class="card">
            <h3>Toplam Kiralama</h3>
            <div class="sayi">
                <?php echo $toplam_kiralama; ?>
            </div>
        </div>

        <div class="card">
            <h3>Toplam Gelir</h3>
            <div class="sayi">
                <?php echo number_format($toplam_gelir,2); ?> ₺
            </div>
        </div>

    </div>

    <div class="menu">

        <a class="btn" href="araclar.php">
            🚗<br><br>
            Araçları Görüntüle
        </a>

        <a class="btn" href="arac_ekle.php">
            ➕<br><br>
            Araç Ekle
        </a>

        <a class="btn" href="kiralama.php">
            📅<br><br>
            Araç Kirala
        </a>

        <a class="btn" href="kiralamalarim.php">
            📋<br><br>
            Kiralamalarım
        </a>

        <a class="btn" href="profilim.php">
    👤<br><br>
    Profilim
</a>

<a class="btn" href="raporlar.php">
    📊<br><br>
    Raporlar
</a>

        <a class="btn" href="odemeler.php">
            💳<br><br>
            Ödemeler
        </a>

        <a class="btn" href="cikis.php">
            🚪<br><br>
            Çıkış Yap
        </a>

    </div>

</div>

</body>
</html>
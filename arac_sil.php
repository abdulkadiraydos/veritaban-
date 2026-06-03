<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

if(!isset($_GET["id"]))
{
    header("Location: araclar.php");
    exit();
}

$id = (int)$_GET["id"];

$sonuc = mysqli_query(
    $baglanti,
    "SELECT * FROM rent_araclar WHERE arac_id=$id"
);

if(mysqli_num_rows($sonuc) == 0)
{
    header("Location: araclar.php");
    exit();
}

$arac = mysqli_fetch_assoc($sonuc);

if(isset($_POST["sil"]))
{
    $sil = mysqli_query(
        $baglanti,
        "DELETE FROM rent_araclar WHERE arac_id=$id"
    );

    if($sil)
    {
        echo "
        <script>
            alert('Araç başarıyla silindi.');
            window.location='araclar.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Araç Sil</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

.navbar{
    background:#dc3545;
    color:white;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
}

.container{
    width:700px;
    margin:40px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    text-align:center;
}

.bilgi{
    background:#fff3cd;
    padding:15px;
    border-radius:8px;
    margin:20px 0;
    text-align:left;
}

.btn{
    padding:12px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    color:white;
    font-size:15px;
}

.btn-sil{
    background:#dc3545;
}

.btn-sil:hover{
    background:#b02a37;
}

.btn-iptal{
    background:#6c757d;
    text-decoration:none;
    display:inline-block;
}

.btn-iptal:hover{
    background:#565e64;
}

</style>
</head>

<body>

<div class="navbar">
    <div>🗑️ Araç Sil</div>
    <div>
        <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
    </div>
</div>

<div class="container">

    <div class="card">

        <h2>Aracı Silmek İstediğinize Emin Misiniz?</h2>

        <div class="bilgi">

            <strong>Plaka:</strong>
            <?php echo $arac["arac_plaka"]; ?>
            <br><br>

            <strong>Marka:</strong>
            <?php echo $arac["arac_marka"]; ?>
            <br><br>

            <strong>Model:</strong>
            <?php echo $arac["arac_model"]; ?>
            <br><br>

            <strong>Yıl:</strong>
            <?php echo $arac["arac_yil"]; ?>
            <br><br>

            <strong>Günlük Ücret:</strong>
            <?php echo $arac["arac_gunluk_ucret"]; ?> ₺

        </div>

        <form method="post">

            <button
                type="submit"
                name="sil"
                class="btn btn-sil">
                🗑️ Aracı Kalıcı Olarak Sil
            </button>

        </form>

        <br>

        <a
            href="araclar.php"
            class="btn btn-iptal">
            ← Vazgeç
        </a>

    </div>

</div>

</body>
</html>
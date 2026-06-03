<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

$mesaj = "";

if(isset($_POST["ekle"]))
{
    $plaka = trim($_POST["plaka"]);
    $marka = trim($_POST["marka"]);
    $model = trim($_POST["model"]);
    $yil = $_POST["yil"];
    $ucret = $_POST["ucret"];

    $kontrol = mysqli_query(
        $baglanti,
        "SELECT * FROM rent_araclar WHERE arac_plaka='$plaka'"
    );

    if(mysqli_num_rows($kontrol) > 0)
    {
        $mesaj = "Bu plakaya sahip araç zaten kayıtlı.";
    }
    else
    {
        $sql = "
        INSERT INTO rent_araclar
        (
            arac_plaka,
            arac_marka,
            arac_model,
            arac_yil,
            arac_gunluk_ucret
        )
        VALUES
        (
            '$plaka',
            '$marka',
            '$model',
            '$yil',
            '$ucret'
        )";

        if(mysqli_query($baglanti, $sql))
        {
            $mesaj = "Araç başarıyla eklendi.";
        }
        else
        {
            $mesaj = "Hata: " . mysqli_error($baglanti);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Araç Ekle</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

.navbar{
    background:#0d6efd;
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
}

input{
    width:100%;
    padding:12px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:#0d6efd;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#084298;
}

.mesaj{
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    background:#eef5ff;
}

.geri{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
}

</style>
</head>

<body>

<div class="navbar">
    <div>🚗 Araç Ekle</div>
    <div>
        <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
    </div>
</div>

<div class="container">

    <div class="card">

        <h2>Yeni Araç Ekle</h2>

        <?php if($mesaj!="") { ?>
            <div class="mesaj">
                <?php echo $mesaj; ?>
            </div>
        <?php } ?>

        <form method="post">

            <label>Plaka</label>
            <input type="text" name="plaka" required>

            <label>Marka</label>
            <input type="text" name="marka" required>

            <label>Model</label>
            <input type="text" name="model" required>

            <label>Yıl</label>
            <input type="number" name="yil" min="1900" max="2100" required>

            <label>Günlük Ücret (₺)</label>
            <input type="number" step="0.01" name="ucret" required>

            <button type="submit" name="ekle">
                ➕ Aracı Kaydet
            </button>

        </form>

        <a class="geri" href="araclar.php">
            ← Araçlar Sayfasına Dön
        </a>

    </div>

</div>

</body>
</html>
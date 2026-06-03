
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

$mesaj = "";

if(isset($_POST["guncelle"]))
{
    $plaka = trim($_POST["plaka"]);
    $marka = trim($_POST["marka"]);
    $model = trim($_POST["model"]);
    $yil = $_POST["yil"];
    $ucret = $_POST["ucret"];
    $durum = $_POST["durum"];

    $sql = "
    UPDATE rent_araclar
    SET
        arac_plaka='$plaka',
        arac_marka='$marka',
        arac_model='$model',
        arac_yil='$yil',
        arac_gunluk_ucret='$ucret',
        arac_durum='$durum'
    WHERE arac_id=$id
    ";

    if(mysqli_query($baglanti, $sql))
    {
        $mesaj = "Araç başarıyla güncellendi.";

        $sonuc = mysqli_query(
            $baglanti,
            "SELECT * FROM rent_araclar WHERE arac_id=$id"
        );

        $arac = mysqli_fetch_assoc($sonuc);
    }
    else
    {
        $mesaj = "Hata: " . mysqli_error($baglanti);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Araç Düzenle</title>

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

input, select{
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
    background:#198754;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#146c43;
}

.mesaj{
    background:#eef5ff;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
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
    <div>✏️ Araç Düzenle</div>
    <div>
        <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
    </div>
</div>

<div class="container">

    <div class="card">

        <h2>Araç Bilgilerini Güncelle</h2>

        <?php if($mesaj != "") { ?>
            <div class="mesaj">
                <?php echo $mesaj; ?>
            </div>
        <?php } ?>

        <form method="post">

            <label>Plaka</label>
            <input
                type="text"
                name="plaka"
                value="<?php echo $arac["arac_plaka"]; ?>"
                required
            >

            <label>Marka</label>
            <input
                type="text"
                name="marka"
                value="<?php echo $arac["arac_marka"]; ?>"
                required
            >

            <label>Model</label>
            <input
                type="text"
                name="model"
                value="<?php echo $arac["arac_model"]; ?>"
                required
            >

            <label>Yıl</label>
            <input
                type="number"
                name="yil"
                value="<?php echo $arac["arac_yil"]; ?>"
                required
            >

            <label>Günlük Ücret</label>
            <input
                type="number"
                step="0.01"
                name="ucret"
                value="<?php echo $arac["arac_gunluk_ucret"]; ?>"
                required
            >

            <label>Durum</label>

            <select name="durum">

                <option value="Mevcut"
                <?php if($arac["arac_durum"]=="Mevcut") echo "selected"; ?>>
                    Mevcut
                </option>

                <option value="Kirada"
                <?php if($arac["arac_durum"]=="Kirada") echo "selected"; ?>>
                    Kirada
                </option>

                <option value="Bakımda"
                <?php if($arac["arac_durum"]=="Bakımda") echo "selected"; ?>>
                    Bakımda
                </option>

            </select>

            <button type="submit" name="guncelle">
                💾 Değişiklikleri Kaydet
            </button>

        </form>

        <a class="geri" href="araclar.php">
            ← Araçlar Sayfasına Dön
        </a>

    </div>

</div>

</body>
</html>
<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

$musteri_id = $_SESSION["musteri_id"];

$sonuc = mysqli_query(
    $baglanti,
    "SELECT * FROM rent_musteriler WHERE musteri_id=$musteri_id"
);

$kullanici = mysqli_fetch_assoc($sonuc);

$mesaj = "";

if(isset($_POST["guncelle"]))
{
    $ad = mysqli_real_escape_string($baglanti,$_POST["ad"]);
    $soyad = mysqli_real_escape_string($baglanti,$_POST["soyad"]);
    $tel = mysqli_real_escape_string($baglanti,$_POST["tel"]);
    $mail = mysqli_real_escape_string($baglanti,$_POST["mail"]);
    $ehliyet = mysqli_real_escape_string($baglanti,$_POST["ehliyet"]);

    $sql = "
    UPDATE rent_musteriler
    SET
        musteri_ad='$ad',
        musteri_soyad='$soyad',
        musteri_tel='$tel',
        musteri_mail='$mail',
        ehliyet_no='$ehliyet'
    WHERE musteri_id=$musteri_id
    ";

    if(mysqli_query($baglanti,$sql))
    {
        $_SESSION["ad"] = $ad;
        $_SESSION["soyad"] = $soyad;

        $mesaj = "Bilgiler başarıyla güncellendi.";

        $sonuc = mysqli_query(
            $baglanti,
            "SELECT * FROM rent_musteriler WHERE musteri_id=$musteri_id"
        );

        $kullanici = mysqli_fetch_assoc($sonuc);
    }
    else
    {
        $mesaj = "Hata : " . mysqli_error($baglanti);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Profilim</title>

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
    margin:30px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    border:none;
    background:#0d6efd;
    color:white;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#0b5ed7;
}

.mesaj{
    background:#d1e7dd;
    color:#0f5132;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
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
        👤 Profilim
    </div>

    <div>
        <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
    </div>

</div>

<div class="container">

    <div class="card">

        <h2>Bilgilerimi Güncelle</h2>

        <?php
        if($mesaj!="")
        {
            echo "<div class='mesaj'>$mesaj</div>";
        }
        ?>

        <form method="post">

            <label>Ad</label>
            <input
            type="text"
            name="ad"
            value="<?php echo $kullanici["musteri_ad"]; ?>"
            required>

            <label>Soyad</label>
            <input
            type="text"
            name="soyad"
            value="<?php echo $kullanici["musteri_soyad"]; ?>"
            required>

            <label>Telefon</label>
            <input
            type="text"
            name="tel"
            value="<?php echo $kullanici["musteri_tel"]; ?>"
            required>

            <label>E-Posta</label>
            <input
            type="email"
            name="mail"
            value="<?php echo $kullanici["musteri_mail"]; ?>"
            required>

            <label>Ehliyet No</label>
            <input
            type="text"
            name="ehliyet"
            value="<?php echo $kullanici["ehliyet_no"]; ?>"
            required>

            <button type="submit" name="guncelle">
                💾 Bilgilerimi Güncelle
            </button>

        </form>

        <br>

        <a href="anasayfa.php">
            ← Ana Sayfaya Dön
        </a>

    </div>

</div>

</body>
</html>
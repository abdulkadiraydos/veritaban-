<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

$musteri_id = $_SESSION["musteri_id"];

$mesaj = "";

/* KİRALAMA İŞLEMİ */
if(isset($_POST["kirala"]))
{
    $arac_id = $_POST["arac_id"];

    $alis = str_replace("T"," ",$_POST["alis_tarihi"]).":00";
    $iade = str_replace("T"," ",$_POST["iade_tarihi"]).":00";

    if($iade <= $alis)
    {
        $mesaj = "İade tarihi alış tarihinden büyük olmalı!";
    }
    else
    {
        $ucret_sorgu = mysqli_query($baglanti,
        "SELECT arac_gunluk_ucret FROM rent_araclar WHERE arac_id=$arac_id");

        $arac = mysqli_fetch_assoc($ucret_sorgu);

        if($arac)
        {
            $gun = ceil((strtotime($iade)-strtotime($alis))/86400);
            if($gun <= 0) $gun = 1;

            $toplam = $gun * $arac["arac_gunluk_ucret"];

            $ekle = "INSERT INTO rent_kiralamalar
            (musteri_id, arac_id, alis_tarihi, iade_tarihi, toplam_tutar)
            VALUES
            ($musteri_id, $arac_id, '$alis', '$iade', $toplam)";

            if(mysqli_query($baglanti,$ekle))
            {
                $mesaj = "Araç başarıyla kiralandı!";
            }
            else
            {
                $mesaj = "Hata: ".mysqli_error($baglanti);
            }
        }
        else
        {
            $mesaj = "Araç bulunamadı!";
        }
    }
}

/* MEVCUT ARAÇLAR */
$araclar = mysqli_query($baglanti,
"SELECT * FROM rent_araclar WHERE arac_durum='Mevcut'");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Araç Kirala</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

.navbar{
    background:#0d6efd;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

.container{
    width:900px;
    margin:30px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th{
    background:#0d6efd;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    border-bottom:1px solid #ddd;
}

input,select{
    width:100%;
    padding:10px;
    margin:5px 0 10px 0;
    border:1px solid #ddd;
    border-radius:6px;
}

button{
    width:100%;
    padding:10px;
    background:#198754;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#146c43;
}

.mesaj{
    background:#d1e7dd;
    color:#0f5132;
    padding:10px;
    margin-bottom:10px;
    border-radius:6px;
}

</style>

</head>

<body>

<div class="navbar">
    <div>🚗 Araç Kiralama</div>
    <div><?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?></div>
</div>

<div class="container">

<div class="card">

<h2>Araç Kirala</h2>

<?php if($mesaj!="") echo "<div class='mesaj'>$mesaj</div>"; ?>

<table>

<tr>
<th>Plaka</th>
<th>Marka</th>
<th>Model</th>
<th>Ücret</th>
<th>İşlem</th>
</tr>

<?php while($a=mysqli_fetch_assoc($araclar)) { ?>

<tr>

<td><?php echo $a["arac_plaka"]; ?></td>
<td><?php echo $a["arac_marka"]; ?></td>
<td><?php echo $a["arac_model"]; ?></td>
<td><?php echo $a["arac_gunluk_ucret"]; ?> ₺</td>

<td>

<form method="post">

<input type="hidden" name="arac_id" value="<?php echo $a["arac_id"]; ?>">

<input type="datetime-local" name="alis_tarihi" required>

<input type="datetime-local" name="iade_tarihi" required>

<button type="submit" name="kirala">
Kirala
</button>

</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
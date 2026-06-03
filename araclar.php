<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

$where = " WHERE 1=1 ";

if(!empty($_GET["plaka"]))
{
    $plaka = mysqli_real_escape_string($baglanti,$_GET["plaka"]);
    $where .= " AND arac_plaka LIKE '%$plaka%'";
}

if(!empty($_GET["marka"]))
{
    $marka = mysqli_real_escape_string($baglanti,$_GET["marka"]);
    $where .= " AND arac_marka LIKE '%$marka%'";
}

if(!empty($_GET["durum"]))
{
    $durum = mysqli_real_escape_string($baglanti,$_GET["durum"]);
    $where .= " AND arac_durum='$durum'";
}

$sql = "
SELECT *
FROM rent_araclar
$where
ORDER BY arac_id DESC
";

$sonuc = mysqli_query($baglanti,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Araçlar</title>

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
    width:95%;
    margin:20px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    margin-bottom:20px;
}

input,select{
    padding:10px;
    margin-right:10px;
    border:1px solid #ddd;
    border-radius:6px;
}

button{
    padding:10px 15px;
    border:none;
    border-radius:6px;
    background:#0d6efd;
    color:white;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0d6efd;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

.duzenle{
    background:#198754;
    color:white;
    padding:6px 10px;
    border-radius:5px;
    text-decoration:none;
}

.sil{
    background:#dc3545;
    color:white;
    padding:6px 10px;
    border-radius:5px;
    text-decoration:none;
}

.menu{
    text-decoration:none;
    color:#0d6efd;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="navbar">

    <div>
        🚗 Araçlar
    </div>

    <div>
        <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
    </div>

</div>

<div class="container">

    <div class="card">

        <h2>Araç Ara</h2>

        <form method="get">

            <input
                type="text"
                name="plaka"
                placeholder="Plaka Ara"
                value="<?php echo isset($_GET['plaka']) ? $_GET['plaka'] : ''; ?>">

            <input
                type="text"
                name="marka"
                placeholder="Marka Ara"
                value="<?php echo isset($_GET['marka']) ? $_GET['marka'] : ''; ?>">

            <select name="durum">

                <option value="">Tüm Durumlar</option>

                <option value="Mevcut">Mevcut</option>

                <option value="Kirada">Kirada</option>

                <option value="Bakımda">Bakımda</option>

            </select>

            <button type="submit">
                🔍 Ara
            </button>

        </form>

    </div>

    <div class="card">

        <h2>Kayıtlı Araçlar</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Plaka</th>
                <th>Marka</th>
                <th>Model</th>
                <th>Yıl</th>
                <th>Günlük Ücret</th>
                <th>Durum</th>
                <th>İşlem</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($sonuc)) { ?>

            <tr>

                <td><?php echo $row["arac_id"]; ?></td>

                <td><?php echo $row["arac_plaka"]; ?></td>

                <td><?php echo $row["arac_marka"]; ?></td>

                <td><?php echo $row["arac_model"]; ?></td>

                <td><?php echo $row["arac_yil"]; ?></td>

                <td>
                    <?php echo number_format($row["arac_gunluk_ucret"],2); ?> ₺
                </td>

                <td><?php echo $row["arac_durum"]; ?></td>

                <td>

                    <a
                    class="duzenle"
                    href="arac_duzenle.php?id=<?php echo $row["arac_id"]; ?>">
                    ✏️ Düzenle
                    </a>

                    <a
                    class="sil"
                    href="arac_sil.php?id=<?php echo $row["arac_id"]; ?>"
                    onclick="return confirm('Araç silinsin mi?')">
                    🗑️ Sil
                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

        <br>

        <a class="menu" href="anasayfa.php">
            ← Ana Sayfaya Dön
        </a>

    </div>

</div>

</body>
</html>
<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["musteri_id"]))
{
    header("Location: index.php");
    exit();
}

if(isset($_GET["sil"]))
{
    $id = (int)$_GET["sil"];

    mysqli_query(
        $baglanti,
        "DELETE FROM rent_kiralamalar WHERE kiralama_id=$id"
    );

    header("Location: kiralamalar.php");
    exit();
}

$sql = "
SELECT
    k.kiralama_id,
    k.alis_tarihi,
    k.iade_tarihi,
    k.toplam_tutar,

    m.musteri_ad,
    m.musteri_soyad,

    a.arac_plaka,
    a.arac_marka,
    a.arac_model

FROM rent_kiralamalar k

INNER JOIN rent_musteriler m
ON k.musteri_id = m.musteri_id

INNER JOIN rent_araclar a
ON k.arac_id = a.arac_id

ORDER BY k.kiralama_id DESC
";

$sonuc = mysqli_query($baglanti,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Kiralamalar</title>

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
    margin:25px auto;
}

.card{
    background:white;
    border-radius:12px;
    padding:20px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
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

tr:hover{
    background:#f8f9fa;
}

.btn{
    text-decoration:none;
    color:white;
    padding:8px 12px;
    border-radius:6px;
}

.sil{
    background:#dc3545;
}

.sil:hover{
    background:#b02a37;
}

.geri{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    color:#0d6efd;
    font-weight:bold;
}

h2{
    margin-top:0;
}

</style>

</head>

<body>

<div class="navbar">

    <div>
        📋 Kiralama Geçmişi
    </div>

    <div>
        <?php echo $_SESSION["ad"]." ".$_SESSION["soyad"]; ?>
    </div>

</div>

<div class="container">

    <div class="card">

        <h2>Tüm Kiralamalar</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Müşteri</th>
                <th>Araç</th>
                <th>Plaka</th>
                <th>Alış Tarihi</th>
                <th>İade Tarihi</th>
                <th>Tutar</th>
                <th>İşlem</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($sonuc)) { ?>

            <tr>

                <td>
                    <?php echo $row["kiralama_id"]; ?>
                </td>

                <td>
                    <?php
                    echo $row["musteri_ad"] .
                    " " .
                    $row["musteri_soyad"];
                    ?>
                </td>

                <td>
                    <?php
                    echo $row["arac_marka"] .
                    " " .
                    $row["arac_model"];
                    ?>
                </td>

                <td>
                    <?php echo $row["arac_plaka"]; ?>
                </td>

                <td>
                    <?php echo $row["alis_tarihi"]; ?>
                </td>

                <td>
                    <?php echo $row["iade_tarihi"]; ?>
                </td>

                <td>
                    <?php
                    echo number_format(
                        $row["toplam_tutar"],
                        2
                    ) . " ₺";
                    ?>
                </td>

                <td>

                    <a
                    class="btn sil"
                    href="kiralamalar.php?sil=<?php echo $row["kiralama_id"]; ?>"
                    onclick="return confirm('Bu kiralama kaydı silinsin mi?')">
                    Sil
                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

        <a class="geri" href="anasayfa.php">
            ← Ana Sayfaya Dön
        </a>

    </div>

</div>

</body>
</html>
<?php

session_start();
include("baglanti.php");

$musteri_id = $_SESSION["musteri_id"];

$sql = "
SELECT
k.kiralama_id,
a.arac_marka,
a.arac_model,
a.arac_plaka,
k.alis_tarihi,
k.iade_tarihi,
k.toplam_tutar
FROM rent_kiralamalar k
INNER JOIN rent_araclar a
ON k.arac_id=a.arac_id
WHERE k.musteri_id=$musteri_id
";

$sonuc = mysqli_query($baglanti,$sql);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Kiralamalarım</title>
</head>

<body>

<h1>Kiralamalarım</h1>

<table border="1">

<tr>
<th>Marka</th>
<th>Model</th>
<th>Plaka</th>
<th>Alış</th>
<th>İade</th>
<th>Tutar</th>
<th>Ödeme</th>
</tr>

<?php while($satir=mysqli_fetch_assoc($sonuc)){ ?>

<tr>

<td><?php echo $satir["arac_marka"]; ?></td>
<td><?php echo $satir["arac_model"]; ?></td>
<td><?php echo $satir["arac_plaka"]; ?></td>
<td><?php echo $satir["alis_tarihi"]; ?></td>
<td><?php echo $satir["iade_tarihi"]; ?></td>
<td><?php echo $satir["toplam_tutar"]; ?> TL</td>
<td>
<a href="odeme.php?id=<?php echo $satir["kiralama_id"]; ?>">
Ödeme Yap
</a>
</td>

</tr>






<?php } ?>

</table>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Araç Kiralama Sistemi</title>

<style>

body{
    background:#f2f2f2;
    font-family:Arial;
}

.kutu{
    width:400px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:10px;
}

input{
    width:100%;
    padding:12px;
    margin-top:10px;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
}

.kayit{
    background:green;
    color:white;
    font-size:18px;
}

</style>

</head>

<body>

<div class="kutu">

<h2>Giriş Yap</h2>

<form action="giris.php" method="post">

<input type="text"
name="kullanici_adi"
placeholder="Kullanıcı Adı">

<input type="password"
name="sifre"
placeholder="Şifre">

<button type="submit">
Giriş Yap
</button>

</form>

<br>

<form action="kayit.php">

<button class="kayit">
KAYIT OL
</button>

</form>

</div>

</body>
</html>
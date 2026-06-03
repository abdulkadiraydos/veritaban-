<?php

$host = "localhost";
$user = "root";
$pass = "Aka123aka.";
$db = "otomasyon_arac_kiralama";

$baglanti = mysqli_connect($host,$user,$pass,$db);

if(!$baglanti)
{
    die("Veritabanı bağlantı hatası");
}

?>
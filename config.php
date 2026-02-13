<?php
//Koneksi Antara PHP dan Database
$koneksi = msysqli_connect("localhost","root","ryuplastik");
if(mysqli_connect_errno()){
echo "Koneksi Gagal";
}
//else{
// echo "Koneksi Berhasil"
// }
?>
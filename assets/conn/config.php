<?php 
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'sispeka';
$conn = mysqli_connect($host, $user, $pass, $db) or die ("Tidak Terkoneksi");
// $dataJoin = mysqli_query($conn, "SELECT * FROM $table1 INNER JOIN $table2 ON $table1.id_kriteria = $table2.id_kriteria WHERE $table1.id_kriteria = $id_kriteria")[0];
?>
<?php
require 'config/database.php';
$db = getDB();

// Statistik (Bab 1)
$mhs = $db->query("SELECT COUNT(*) total FROM mahasiswa")->fetch_assoc();
$dosen = $db->query("SELECT COUNT(*) total FROM dosen")->fetch_assoc();
$mk = $db->query("SELECT COUNT(*) total FROM mata_kuliah")->fetch_assoc();
$nilai = $db->query("SELECT COUNT(*) total FROM nilai")->fetch_assoc();

echo "<h2>Dashboard</h2>";
echo "Mahasiswa: {$mhs['total']}<br>";
echo "Dosen: {$dosen['total']}<br>";
echo "Matkul: {$mk['total']}<br>";
echo "Nilai: {$nilai['total']}<br>";

// Bab 2 - SHOW TABLES
echo "<h3>Schema Database</h3>";
$tables = $db->query("SHOW TABLES");

while($t = $tables->fetch_array()){
    echo "<b>{$t[0]}</b><br>";
}
?>


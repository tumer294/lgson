<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "Melek.183";
$dbname = "deneme";

try {
    // Veritabanı bağlantısı
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        die("Bağlantı hatası: " . $conn->connect_error);
    }
    
    echo "Veritabanı bağlantısı başarılı!<br><br>";
    
    // Mevcut deneme isimlerini listele
    $sql = "SELECT DISTINCT dosya_adi FROM excel_data";
    $result = $conn->query($sql);
    
    echo "Mevcut denemeler:<br>";
    while($row = $result->fetch_assoc()) {
        echo "- " . $row['dosya_adi'] . "<br>";
    }
    
    // Örnek bir denemenin verilerini göster
    $sql = "SELECT * FROM excel_data LIMIT 1";
    $result = $conn->query($sql);
    
    echo "<br>Örnek veri yapısı:<br>";
    if ($row = $result->fetch_assoc()) {
        echo "<pre>";
        print_r($row);
        echo "</pre>";
    }
    
} catch (Exception $e) {
    echo "Hata: " . $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>

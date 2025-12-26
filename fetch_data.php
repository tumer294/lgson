<?php
$servername = "localhost";
$username = "root";
$password = "Melek.183";
$dbname = "deneme";

try {
    // MySQL bağlantısını oluştur
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verileri çek
    $stmt = $conn->prepare("SELECT * FROM excel_data");
    $stmt->execute();

    // Verileri JSON olarak döndür
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($result);
} catch (PDOException $e) {
    echo "Hata: " . $e->getMessage();
}
$conn = null;
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>





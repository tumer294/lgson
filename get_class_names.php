<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $conn = new mysqli("localhost", "root", "Melek.183", "deneme");
    
    if ($conn->connect_error) {
        throw new Exception("Veritabanı bağlantı hatası: " . $conn->connect_error);
    }
    
    mysqli_set_charset($conn, "UTF8");
    
    $selectedExam = isset($_GET['exam']) ? $_GET['exam'] : '';
    
    // Seçili denemeye ait benzersiz sınıf isimlerini al
    $sql = "SELECT DISTINCT sinif FROM excel_data WHERE dosya_adi = ? ORDER BY sinif";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selectedExam);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result) {
        throw new Exception("Sorgu hatası: " . $conn->error);
    }
    
    $classNames = [];
    while ($row = $result->fetch_assoc()) {
        $classNames[] = $row['sinif'];
    }
    
    echo json_encode($classNames);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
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
    
    // Benzersiz deneme adlarını al
    $sql = "SELECT DISTINCT dosya_adi FROM excel_data ORDER BY yuklenme_zamani DESC";
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception("Sorgu hatası: " . $conn->error);
    }
    
    $examNames = [];
    while ($row = $result->fetch_assoc()) {
        $examNames[] = $row['dosya_adi'];
    }
    
    echo json_encode($examNames);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
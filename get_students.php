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
    
    if (!isset($_GET['exam']) || empty($_GET['exam'])) {
        throw new Exception("Deneme adı belirtilmedi");
    }
    
    $stmt = $conn->prepare("SELECT sira, ogrenci_no, ogrenci_ad_soyad, sinif, toplam_net, toplam_puan 
                           FROM excel_data 
                           WHERE dosya_adi = ?
                           ORDER BY toplam_puan DESC");
    
    if (!$stmt) {
        throw new Exception("Sorgu hazırlama hatası: " . $conn->error);
    }
    
    $stmt->bind_param("s", $_GET['exam']);
    
    if (!$stmt->execute()) {
        throw new Exception("Sorgu çalıştırma hatası: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $data = [];
    
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>

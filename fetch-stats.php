<?php
  // toplam_ogrenci, ortalam net, ortalama puan gibi değerler buradan çekiliyor
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $conn = new mysqli("localhost", "root", "Melek.183", "deneme");
    
    if ($conn->connect_error) {
        throw new Exception("Veritabanı bağlantı hatası: " . $conn->connect_error);
    }
    
    mysqli_set_charset($conn, "UTF8");
    
    // Get selected exam name from GET parameter
    $selectedExam = isset($_GET['exam']) ? $_GET['exam'] : '';
    
    if (empty($selectedExam)) {
        throw new Exception("Deneme adı seçilmedi");
    }
    
    // Calculate statistics with average net score
    $sql = "SELECT 
        COUNT(DISTINCT ogrenci_no) as toplam_ogrenci,
        ROUND(AVG(toplam_puan), 0) as ortalama_puan,
        ROUND(AVG(toplam_net), 2) as ortalama_net,
        ROUND((COUNT(CASE WHEN toplam_puan >= 300 THEN 1 END) / COUNT(*)) * 100, 2) as basari_orani
        FROM excel_data 
        WHERE dosya_adi = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selectedExam);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result) {
        throw new Exception("Sorgu hatası: " . $conn->error);
    }
    
    $stats = $result->fetch_assoc();
    
    echo json_encode($stats);
    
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


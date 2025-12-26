<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $conn = new mysqli("localhost", "root", "Melek.183", "deneme");
    if ($conn->connect_error) {
        throw new Exception("Veritabanı bağlantı hatası: " . $conn->connect_error);
    }

    // Deneme adı parametresini al
    if (!isset($_GET['deneme']) || empty($_GET['deneme'])) {
        throw new Exception("Deneme adı belirtilmedi.");
    }

    $denemeAdi = $conn->real_escape_string($_GET['deneme']);

    // Ders net ortalamalarını al
    $sqlSubject = "
        SELECT 
            AVG(turkce_net) AS turkce_net,
            AVG(matematik_net) AS matematik_net,
            AVG(fen_net) AS fen_net,
            AVG(tarih_net) AS sosyal_net,
            AVG(ingilizce_net) AS ingilizce_net,
            AVG(din_net) AS din_net
        FROM excel_data
        WHERE dosya_adi = '$denemeAdi'
    ";
    $resultSubject = $conn->query($sqlSubject);
    if (!$resultSubject) {
        throw new Exception("Ders netleri sorgu hatası: " . $conn->error);
    }
    $subjectData = $resultSubject->fetch_assoc();

    // Puan dağılımını al
    $sqlScoreDist = "
        SELECT 
            SUM(CASE WHEN toplam_puan >= 450 THEN 1 ELSE 0 END) AS `450+`,
            SUM(CASE WHEN toplam_puan BETWEEN 400 AND 449.99 THEN 1 ELSE 0 END) AS `400-450`,
            SUM(CASE WHEN toplam_puan BETWEEN 350 AND 399.99 THEN 1 ELSE 0 END) AS `350-400`,
            SUM(CASE WHEN toplam_puan BETWEEN 300 AND 349.99 THEN 1 ELSE 0 END) AS `300-350`,
            SUM(CASE WHEN toplam_puan < 300 THEN 1 ELSE 0 END) AS `<300`
        FROM excel_data
        WHERE dosya_adi = '$denemeAdi'
    ";
    $resultScoreDist = $conn->query($sqlScoreDist);
    if (!$resultScoreDist) {
        throw new Exception("Puan dağılımı sorgu hatası: " . $conn->error);
    }
    $scoreDistData = $resultScoreDist->fetch_assoc();

    // Tüm verileri JSON olarak döndür
    echo json_encode([
        'subjectData' => $subjectData,
        'scoreDistData' => $scoreDistData
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>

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
    $examName = $_GET['exam'] ?? '';
    if (empty($examName)) {
        throw new Exception("Deneme adı belirtilmemiş.");
    }

    // Seçilen denemenin toplam öğrenci sayısını al
    $stmt = $conn->prepare("SELECT COUNT(id) AS ogrenci_sayisi FROM excel_data WHERE dosya_adi = ?");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $currentExam = $result->fetch_assoc();
    $currentStudents = $currentExam['ogrenci_sayisi'] ?? 0;

    // Önceki denemeyi tarih sırasına göre bul (en yakın tarihli denemeyi alıyoruz)
    $stmt = $conn->prepare("
        SELECT COUNT(id) AS ogrenci_sayisi 
        FROM excel_data 
        WHERE dosya_adi < ? 
        ORDER BY tarih_dogru DESC 
        LIMIT 1
    ");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $previousExam = $result->fetch_assoc();
    $previousStudents = $previousExam['ogrenci_sayisi'] ?? 0;

    // Katılım oranı hesaplama
    if ($previousStudents > 0) {
        $participationRate = (($currentStudents - $previousStudents) / $previousStudents) * 100;
        $participationRate = round($participationRate); // Yuvarlama
          $participationRate = '%' . $participationRate; // Yüzde işareti ekle
    } else {
        $participationRate = "0"; // İlk deneme için hesaplanamaz
    }

    // Toplam deneme sayısını hesapla
    $sql = "SELECT COUNT(DISTINCT dosya_adi) AS toplam_deneme FROM excel_data";
    $result = $conn->query($sql);
    $totalExams = $result->fetch_assoc()['toplam_deneme'] ?? 0;

    // Seçilen denemenin toplam öğrenci sayısını ve ortalama başarıyı al
    $stmt = $conn->prepare("SELECT COUNT(id) AS toplam_ogrenci, AVG(toplam_puan) AS ortalama_basari FROM excel_data WHERE dosya_adi = ?");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    // Ortalama başarıyı yuvarla
    $data['ortalama_basari'] = isset($data['ortalama_basari']) ? round($data['ortalama_basari']) : 0;

    // Sonuçları JSON olarak döndür
    $data['katilim_orani'] = $participationRate;
    $data['toplam_deneme'] = $totalExams;

    echo json_encode($data);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>

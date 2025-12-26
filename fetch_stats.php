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

    // Seçilen deneme adı
    $examName = $_GET['exam'] ?? '';
    if (empty($examName)) {
        throw new Exception("Deneme adı belirtilmemiş.");
    }

    // Seçilen denemeye katılan sınıflar
    $stmt = $conn->prepare("
        SELECT DISTINCT sinif 
        FROM excel_data 
        WHERE dosya_adi = ?
    ");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $classes = [];
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row['sinif'];
    }

    if (empty($classes)) {
        throw new Exception("Bu denemeye katılan sınıf bulunamadı.");
    }

    // Seçilen denemenin sınıflarına ait ortalama net
    $stmt = $conn->prepare("
        SELECT AVG(toplam_net) AS current_net 
        FROM excel_data 
        WHERE dosya_adi = ? AND sinif IN ('" . implode("','", $classes) . "')
    ");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $currentNet = $result->fetch_assoc()['current_net'] ?? 0;

    // Sınıfların daha önce girdikleri denemelere ait ortalama net
    $stmt = $conn->prepare("
        SELECT AVG(toplam_net) AS previous_net 
        FROM excel_data 
        WHERE dosya_adi < ? AND sinif IN ('" . implode("','", $classes) . "')
        ORDER BY dosya_adi DESC 
        LIMIT 1
    ");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $previousNet = $result->fetch_assoc()['previous_net'] ?? null;

    // Başarı artışı hesaplama
    $improvement = $previousNet !== null ? round((($currentNet - $previousNet) / $previousNet) * 100, 0) : 0;

    // Başarı oranı
    $stmt = $conn->prepare("
        SELECT (COUNT(*) * 100 / (SELECT COUNT(*) FROM excel_data WHERE dosya_adi = ?)) AS success_rate 
        FROM excel_data 
        WHERE toplam_puan > 300 AND dosya_adi = ?
    ");
    $stmt->bind_param("ss", $examName, $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $successRate = round($result->fetch_assoc()['success_rate'] ?? 0, 0);

    // JSON çıktısı
    echo json_encode([
        'success_rate' => $successRate,
        'success_improvement' => $improvement
    ]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>

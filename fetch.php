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

    // Seçilen denemenin sınıflarının ortalama neti
    $stmt = $conn->prepare("
        SELECT AVG(toplam_net) AS ortalama_net 
        FROM excel_data 
        WHERE dosya_adi = ? AND sinif IN ('" . implode("','", $classes) . "')
    ");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $currentExam = $result->fetch_assoc();
    $currentNet = $currentExam['ortalama_net'] ?? 0;

    // Sınıfların daha önce girdikleri denemelerin ortalama neti
    $stmt = $conn->prepare("
        SELECT AVG(toplam_net) AS ortalama_net 
        FROM excel_data 
        WHERE dosya_adi < ? AND sinif IN ('" . implode("','", $classes) . "')
        ORDER BY dosya_adi DESC 
        LIMIT 1
    ");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $previousExam = $result->fetch_assoc();
    $previousNet = $previousExam['ortalama_net'] ?? null;

    // Başarı artışı hesaplama
    if ($previousNet !== null) {
        $improvement = (($currentNet - $previousNet) / $previousNet) * 100;
        $improvement = round($improvement); // Küsuratsız
    } else {
        $improvement = "0";
    }

    // Diğer veriler
    $stmt = $conn->prepare("
        SELECT COUNT(id) AS toplam_ogrenci, AVG(toplam_puan) AS ortalama_puan 
        FROM excel_data 
        WHERE dosya_adi = ?
    ");
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    $data['basari_artisi'] = $improvement;
    echo json_encode($data);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>

<?php
// database.php
$servername = "localhost";
$username = "root";
$password = "Melek.183";
$dbname = "deneme";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Bağlantı hatası: " . $e->getMessage();
}

// Öğrenci verilerini getir
function getStudentData() {
    global $conn;
    $stmt = $conn->query("SELECT * FROM excel_data");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// İstatistikleri getir
function getStats() {
    global $conn;
    $stats = array();
    
    // Toplam öğrenci sayısı
    $stmt = $conn->query("SELECT COUNT(*) as total FROM excel_data");
    $stats['totalStudents'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Ortalama puan
    $stmt = $conn->query("SELECT AVG(Puan) as avgScore FROM excel_data");
    $stats['averageScore'] = round($stmt->fetch(PDO::FETCH_ASSOC)['avgScore'], 2);
    
    // Sınıf bazlı ortalamalar
    $stmt = $conn->query("SELECT Sinif, AVG(Puan) as avgScore FROM excel_data GROUP BY Sinif");
    $stats['classAverages'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $stats;
}

// Sınıf listesini getir
function getClasses() {
    global $conn;
    $stmt = $conn->query("SELECT DISTINCT Sinif FROM excel_data ORDER BY Sinif");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// AJAX istekleri için endpoint
if(isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    switch($_GET['action']) {
        case 'getStudents':
            echo json_encode(getStudentData());
            break;
        case 'getStats':
            echo json_encode(getStats());
            break;
        case 'getClasses':
            echo json_encode(getClasses());
            break;
    }
    exit;
}
?>
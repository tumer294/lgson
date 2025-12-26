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
    
    $sql = "SELECT DISTINCT sinif FROM excel_data";
    if ($selectedExam) {
        $sql .= " WHERE dosya_adi = '" . $conn->real_escape_string($selectedExam) . "'";
    }
    $sql .= " ORDER BY sinif";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception("Sorgu hatası: " . $conn->error);
    }
    
    $classes = [];
    while ($row = $result->fetch_assoc()) {
        if (!empty($row['sinif'])) {
            $classes[] = $row['sinif'];
        }
    }
    
    echo json_encode($classes);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
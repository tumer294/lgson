<?php
header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$password = 'Melek.183';
$dbname = 'deneme';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['error' => 'Veritabanı bağlantı hatası: ' . $conn->connect_error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $examName = $input['examName'] ?? '';

    if (empty($examName)) {
        echo json_encode(['error' => 'Deneme adı belirtilmedi.']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM excel_data WHERE dosya_adi = ?");
    $stmt->bind_param('s', $examName);

    if ($stmt->execute()) {
        echo json_encode(['success' => "Deneme '$examName' başarıyla silindi."]);
    } else {
        echo json_encode(['error' => 'Silme işlemi başarısız: ' . $conn->error]);
    }

    $stmt->close();
}
$conn->close();
?>

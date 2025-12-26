<?php
$host = 'localhost';
$user = 'root';
$password = 'Melek.183';
$dbname = 'deneme';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

// Son denemeler ve analizler için veriyi döndür
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $data = [];

    // Son 4 denemeyi al (grafik için)
    $query = "SELECT dosya_adi, AVG(toplam_puan) AS average FROM excel_data 
              GROUP BY dosya_adi 
              ORDER BY yuklenme_zamani DESC 
              LIMIT 4";
    $result = $conn->query($query);
    $data['chart'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['chart'][] = [
            'name' => $row['dosya_adi'],
            'average' => round($row['average'], 2)
        ];
    }

    // Son 5 denemeyi al (tablo için)
    $query = "SELECT dosya_adi, DATE(yuklenme_zamani) AS tarih, COUNT(*) AS participation, AVG(toplam_puan) AS average 
              FROM excel_data 
              GROUP BY dosya_adi 
              ORDER BY yuklenme_zamani DESC 
              LIMIT 5";
    $result = $conn->query($query);
    $data['table'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['table'][] = [
            'name' => $row['dosya_adi'],
            'date' => $row['tarih'],
            'participation' => $row['participation'],
            'average' => round($row['average'], 2)
        ];
    }

    echo json_encode($data);
}
$conn->close();
?>

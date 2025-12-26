<?php
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "Melek.183";
$dbname = "deneme";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode([
        'error' => 'Connection failed: ' . $conn->connect_error
    ]));
}

$deneme_adi = $_POST['deneme_adi'] ?? '';

if (empty($deneme_adi)) {
    die(json_encode([
        'error' => 'Deneme adı seçilmedi'
    ]));
}

try {
    // SQL sorgusuna sınıf bilgisini ekledik
    $sql = "SELECT 
        turkce_net,
        matematik_net,
        fen_net,
        tarih_net,
        din_net,
        ingilizce_net,
        toplam_puan,
        sinif
        FROM excel_data 
        WHERE dosya_adi = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("s", $deneme_adi);
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }

    $result = $stmt->get_result();

    // Ders ortalamaları için dizi
    $subject_averages = [
        'turkce' => 0,
        'matematik' => 0,
        'fen' => 0,
        'sosyal' => 0,
        'ingilizce' => 0,
        'din' => 0
    ];

    // Sınıf başarı dağılımı için diziler
    $class_scores = [];
    $class_counts = [];

    $total_students = 0;

    // Sonuçları işle
    while ($row = $result->fetch_assoc()) {
        // Ders ortalamalarını hesapla
        $subject_averages['turkce'] += floatval($row['turkce_net'])/20*100;
        $subject_averages['matematik'] += floatval($row['matematik_net'])/20*100;
        $subject_averages['fen'] += floatval($row['fen_net'])/20*100;
        $subject_averages['sosyal'] += floatval($row['tarih_net'])/10*100;
        $subject_averages['ingilizce'] += floatval($row['ingilizce_net'])/10*100;
        $subject_averages['din'] += floatval($row['din_net'])/10*100;
        
        // Sınıf başarılarını hesapla
        $sinif = $row['sinif'];
        $toplam_puan = floatval($row['toplam_puan']);
        
        if (!isset($class_scores[$sinif])) {
            $class_scores[$sinif] = 0;
            $class_counts[$sinif] = 0;
        }
        
        $class_scores[$sinif] += $toplam_puan;
        $class_counts[$sinif]++;
        
        $total_students++;
    }

    // Ders ortalamalarını hesapla
    if ($total_students > 0) {
        foreach ($subject_averages as $subject => $total) {
            $subject_averages[$subject] = round(($total / $total_students) * 1, 2);
        }
    }

    // Sınıf ortalamalarını hesapla
    $class_averages = [];
    foreach ($class_scores as $sinif => $total_score) {
        if ($class_counts[$sinif] > 0) {
            $class_averages[$sinif] = round($total_score / $class_counts[$sinif], 2);
        }
    }

    // Sınıfları sırala
    ksort($class_averages);

    $response = [
        'subject_analysis' => [
            'labels' => ['Türkçe', 'Matematik', 'Fen', 'Sosyal', 'İngilizce', 'Din Kültürü'],
            'data' => [
                $subject_averages['turkce'],
                $subject_averages['matematik'],
                $subject_averages['fen'],
                $subject_averages['sosyal'],
                $subject_averages['ingilizce'],
                $subject_averages['din']
            ]
        ],
        'class_distribution' => [
            'labels' => array_keys($class_averages),
            'data' => array_values($class_averages)
        ],
        'debug' => [
            'total_students' => $total_students,
            'class_details' => [
                'averages' => $class_averages,
                'counts' => $class_counts
            ],
            'deneme_adi' => $deneme_adi
        ]
    ];

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?>
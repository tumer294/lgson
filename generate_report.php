<?php
header('Content-Type: application/json; charset=UTF-8');
mb_internal_encoding('UTF-8');

require_once 'vendor/autoload.php';
require_once 'vendor/tecnickcom/tcpdf/tcpdf.php';

// Sabit değişkenler
define('CREATOR_NAME', 'LGS Takip Sistemi');
define('AUTHOR_NAME', 'LGS Takip');
define('CURRENT_USER', 'tumer294');
define('CURRENT_DATETIME', '2025-01-30 14:00:48');

// Veritabanı bağlantısı
$servername = "localhost";
$username = "root";
$password = "Melek.183";
$dbname = "deneme";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Veritabanı bağlantı hatası: ' . $conn->connect_error]));
}

// İstek tipini al
$type = $_GET['type'] ?? '';
$params = json_decode(file_get_contents('php://input'), true);

// İstek tipine göre işlem yap
switch($type) {
    case 'getStudents':
        getStudents($conn);
        break;
    case 'getClasses':
        getClasses($conn);
        break;
    case 'getExams':
        getExams($conn);
        break;
    case 'student':
        generateStudentReport($conn, $params['studentNo']);
        break;
    case 'class':
        generateClassReport($conn, $params['className']);
        break;
    case 'general':
        generateGeneralReport($conn, $params['examName']);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Geçersiz işlem tipi']);
}

// Öğrenci listesini getir
function getStudents($conn) {
    $sql = "SELECT DISTINCT ogrenci_no, ogrenci_ad_soyad FROM excel_data ORDER BY ogrenci_ad_soyad ASC";
    $result = $conn->query($sql);
    
    if ($result) {
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $students], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => 'Öğrenci listesi alınamadı']);
    }
}

// Sınıf listesini getir
function getClasses($conn) {
    $sql = "SELECT DISTINCT sinif FROM excel_data ORDER BY sinif ASC";
    $result = $conn->query($sql);
    
    if ($result) {
        $classes = [];
        while ($row = $result->fetch_assoc()) {
            $classes[] = $row['sinif'];
        }
        echo json_encode(['success' => true, 'data' => $classes], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => 'Sınıf listesi alınamadı']);
    }
}

// Deneme listesini getir
function getExams($conn) {
    $sql = "SELECT DISTINCT dosya_adi FROM excel_data ORDER BY yuklenme_zamani DESC";
    $result = $conn->query($sql);
    
    if ($result) {
        $exams = [];
        while ($row = $result->fetch_assoc()) {
            $exams[] = $row['dosya_adi'];
        }
        echo json_encode(['success' => true, 'data' => $exams], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => 'Deneme listesi alınamadı']);
    }
}

// Sınıf raporu oluştur
function generateClassReport($conn, $className) {
    $sql = "SELECT DISTINCT dosya_adi FROM excel_data WHERE sinif = ? ORDER BY yuklenme_zamani DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $className);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result || $result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Sınıf için deneme bulunamadı']);
        return;
    }

    $examData = [];
    while ($row = $result->fetch_assoc()) {
        $examSql = "SELECT *, 
            (SELECT COUNT(*) FROM excel_data AS ed 
             WHERE ed.dosya_adi = excel_data.dosya_adi 
             AND ed.toplam_puan >= excel_data.toplam_puan) AS sira 
            FROM excel_data 
            WHERE sinif = ? AND dosya_adi = ? 
            ORDER BY toplam_puan DESC";
        
        $examStmt = $conn->prepare($examSql);
        $examStmt->bind_param("ss", $className, $row['dosya_adi']);
        $examStmt->execute();
        $examResult = $examStmt->get_result();
        
        if ($examResult && $examResult->num_rows > 0) {
            $examData[$row['dosya_adi']] = $examResult->fetch_all(MYSQLI_ASSOC);
        }
    }
    
    if (empty($examData)) {
        echo json_encode(['success' => false, 'message' => 'Sınıf için veri bulunamadı']);
        return;
    }

    try {
        $fileName = generatePDF($examData, 'class', $className);
        echo json_encode(['success' => true, 'fileUrl' => $fileName], JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Rapor oluşturulurken hata: ' . $e->getMessage()]);
    }
}

// Öğrenci raporu oluştur
function generateStudentReport($conn, $studentNo) {
    $sql = "SELECT *, 
    (SELECT COUNT(*) FROM excel_data AS ed WHERE ed.dosya_adi = excel_data.dosya_adi AND ed.toplam_puan >= excel_data.toplam_puan) AS sira 
    FROM excel_data WHERE ogrenci_no = ? ORDER BY yuklenme_zamani DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $studentNo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $fileName = generatePDF($data, 'student');
        echo json_encode(['success' => true, 'fileUrl' => $fileName], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => 'Öğrenci bulunamadı']);
    }
}

// Genel rapor oluştur
function generateGeneralReport($conn, $examName) {
    $sql = "SELECT *, 
    (SELECT COUNT(*) FROM excel_data AS ed WHERE ed.dosya_adi = excel_data.dosya_adi AND ed.toplam_puan >= excel_data.toplam_puan) AS sira 
    FROM excel_data WHERE dosya_adi = ? ORDER BY toplam_puan DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $examName);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $fileName = generatePDF($data, 'general');
        echo json_encode(['success' => true, 'fileUrl' => $fileName], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => 'Deneme bulunamadı']);
    }
}

// Devamı bir sonraki mesajda...
// PDF oluştur
function generatePDF($data, $type, $className = '') {
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator(CREATOR_NAME);
    $pdf->SetAuthor(AUTHOR_NAME);
    $pdf->SetTitle('Rapor');
    
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(TRUE, 15);
    $pdf->SetFont('dejavusans', '', 10);

    if ($type === 'class') {
        foreach ($data as $examName => $students) {
            $pdf->AddPage();

            $html = '<h1 style="color: #2E86C1; text-align: center;">Sınıf Raporu - ' . $className . '</h1>';
            $html .= '<h2 style="color: #2E86C1; text-align: center;">Deneme: ' . $examName . '</h2>';
            
            // Sınıf ortalamaları
            $averages = calculateClassAverages($students);
            $html .= '<h3 style="color: #2E86C1;">Sınıf Ortalamaları</h3>';
            $html .= '<table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%; font-size: 11px;">
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 50%;">Ders</th>
                    <th style="width: 50%;">Ortalama Net</th>
                </tr>';
            
            foreach ($averages as $subject => $avg) {
                $html .= '<tr>
                    <td>' . ucfirst($subject) . '</td>
                    <td style="text-align: center;">' . number_format($avg, 2) . '</td>
                </tr>';
            }
            $html .= '</table><br>';
            
            // Öğrenci listesi
            $html .= '<h3 style="color: #2E86C1;">Öğrenci Listesi</h3>';
            $html .= '<table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%; font-size: 11px;">
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 10%;">Sıra</th>
                    <th style="width: 15%;">Öğrenci No</th>
                    <th style="width: 25%;">Ad Soyad</th>
                    <th style="width: 25%;">Toplam Net</th>
                    <th style="width: 25%;">Puan</th>
                </tr>';
            
            foreach ($students as $student) {
                $html .= '<tr>
                    <td style="text-align: center;">' . $student['sira'] . '</td>
                    <td style="text-align: center;">' . $student['ogrenci_no'] . '</td>
                    <td style="text-align: center;">' . $student['ogrenci_ad_soyad'] . '</td>
                    <td style="text-align: center;">' . $student['toplam_net'] . '</td>
                    <td style="text-align: center;">' . $student['toplam_puan'] . '</td>
                </tr>';
            }
            $html .= '</table>';

            // Rapor oluşturma bilgileri
            $html .= '<br><hr><div style="font-size: 8pt; color: #666;">
                <p>Oluşturan: ' . CURRENT_USER . '</p>
                <p>Oluşturma Tarihi: ' . CURRENT_DATETIME . '</p>
            </div>';

            $pdf->writeHTML($html, true, false, true, false, '');
        }
    } elseif ($type === 'student') {
        $pdf->AddPage();
        $student = $data[0];
        
        $html = '<h1 style="color: #2E86C1; text-align: center;">Öğrenci Karnesi</h1>';
        $html .= '<table border="0" cellpadding="5" style="width: 100%; font-size: 12px;">
            <tr><td style="width: 30%;"><strong>Öğrenci No:</strong></td><td>' . $student['ogrenci_no'] . '</td></tr>
            <tr><td><strong>Ad Soyad:</strong></td><td>' . $student['ogrenci_ad_soyad'] . '</td></tr>
            <tr><td><strong>Sınıf:</strong></td><td>' . $student['sinif'] . '</td></tr>
        </table><br>';

        foreach ($data as $deneme) {
            $html .= '<h3>Deneme: ' . $deneme['dosya_adi'] . '</h3>';
            $html .= '<table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%; font-size: 11px;">
                <tr style="background-color: #f8f9fa;">
                    <th style="width: 20%;">Ders</th>
                    <th style="width: 20%;">Doğru</th>
                    <th style="width: 20%;">Yanlış</th>
                    <th style="width: 20%;">Net</th>
                </tr>';

            $dersler = [
                ['Türkçe', $deneme['turkce_dogru'], $deneme['turkce_yanlis'], $deneme['turkce_net']],
                ['Matematik', $deneme['matematik_dogru'], $deneme['matematik_yanlis'], $deneme['matematik_net']],
                ['Fen', $deneme['fen_dogru'], $deneme['fen_yanlis'], $deneme['fen_net']],
                ['Sosyal', $deneme['tarih_dogru'], $deneme['tarih_yanlis'], $deneme['tarih_net']],
                ['İngilizce', $deneme['ingilizce_dogru'], $deneme['ingilizce_yanlis'], $deneme['ingilizce_net']],
                ['Din Kültürü', $deneme['din_dogru'], $deneme['din_yanlis'], $deneme['din_net']],
                ['Toplam', $deneme['toplam_dogru'], $deneme['toplam_yanlis'], $deneme['toplam_net']]
            ];

            foreach ($dersler as $ders) {
                $html .= '<tr>
                    <td>' . $ders[0] . '</td>
                    <td style="text-align: center;">' . $ders[1] . '</td>
                    <td style="text-align: center;">' . $ders[2] . '</td>
                    <td style="text-align: center;">' . $ders[3] . '</td>
                </tr>';
            }
            $html .= '</table>';
            $html .= '<p><strong>Puan:</strong> ' . $deneme['toplam_puan'] . '</p>';
            $html .= '<p><strong>Sıralama:</strong> ' . $deneme['sira'] . '</p>';
            $html .= '<hr>';
        }

        // Rapor oluşturma bilgileri
        $html .= '<br><div style="font-size: 8pt; color: #666;">
            <p>Oluşturan: ' . CURRENT_USER . '</p>
            <p>Oluşturma Tarihi: ' . CURRENT_DATETIME . '</p>
        </div>';

        $pdf->writeHTML($html, true, false, true, false, '');

    } elseif ($type === 'general') {
        $pdf->AddPage();
        $examName = $data[0]['dosya_adi'];
        
        $html = '<h1 style="color: #2E86C1; text-align: center;">Genel Deneme Raporu</h1>';
        $html .= '<h2 style="color: #2E86C1; text-align: center;">Deneme: ' . $examName . '</h2>';

        // Genel istatistikler
        $stats = calculateGeneralStats($data);
        $html .= '<h3 style="color: #2E86C1;">Genel İstatistikler</h3>';
        $html .= '<table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%; font-size: 11px;">
            <tr style="background-color: #f8f9fa;">
                <th>Toplam Öğrenci</th>
                <th>Ortalama Net</th>
                <th>Ortalama Puan</th>
            </tr>
            <tr>
                <td style="text-align: center;">' . $stats['totalStudents'] . '</td>
                <td style="text-align: center;">' . number_format($stats['avgNet'], 2) . '</td>
                <td style="text-align: center;">' . number_format($stats['avgScore'], 2) . '</td>
            </tr>
        </table><br>';

        // Öğrenci listesi
        $html .= '<h3 style="color: #2E86C1;">Öğrenci Listesi</h3>';
        $html .= '<table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%; font-size: 11px;">
            <tr style="background-color: #f8f9fa;">
                <th style="width: 10%;">Sıra</th>
                <th style="width: 15%;">Öğrenci No</th>
                <th style="width: 30%;">Ad Soyad</th>
                <th style="width: 20%;">Sınıf</th>
                <th style="width: 25%;">Puan</th>
            </tr>';

        foreach ($data as $student) {
            $html .= '<tr>
                <td style="text-align: center;">' . $student['sira'] . '</td>
                <td style="text-align: center;">' . $student['ogrenci_no'] . '</td>
                <td style="text-align: center;">' . $student['ogrenci_ad_soyad'] . '</td>
                <td style="text-align: center;">' . $student['sinif'] . '</td>
                <td style="text-align: center;">' . $student['toplam_puan'] . '</td>
            </tr>';
        }
        $html .= '</table>';

        // Rapor oluşturma bilgileri
        $html .= '<br><hr><div style="font-size: 8pt; color: #666;">
            <p>Oluşturan: ' . CURRENT_USER . '</p>
            <p>Oluşturma Tarihi: ' . CURRENT_DATETIME . '</p>
        </div>';

        $pdf->writeHTML($html, true, false, true, false, '');
    }

    $fileName = 'reports/' . $type . '_report_' . time() . '.pdf';
    $pdf->Output(__DIR__ . '/' . $fileName, 'F');
    return $fileName;
}

// Sınıf ortalamalarını hesapla
function calculateClassAverages($students) {
    $averages = [
        'turkce' => 0,
        'matematik' => 0,
        'fen' => 0,
        'sosyal' => 0,
        'ingilizce' => 0,
        'din' => 0
    ];
    
    $count = count($students);
    foreach ($students as $student) {
        $averages['turkce'] += $student['turkce_net'];
        $averages['matematik'] += $student['matematik_net'];
        $averages['fen'] += $student['fen_net'];
        $averages['sosyal'] += $student['tarih_net'];
        $averages['ingilizce'] += $student['ingilizce_net'];
        $averages['din'] += $student['din_net'];
    }
    
    foreach ($averages as &$avg) {
        $avg = $count > 0 ? $avg / $count : 0;
    }
    
    return $averages;
}

// Genel istatistikleri hesapla
function calculateGeneralStats($data) {
    $stats = [
        'totalStudents' => count($data),
        'avgNet' => 0,
        'avgScore' => 0
    ];
    
    foreach ($data as $student) {
        $stats['avgNet'] += $student['toplam_net'];
        $stats['avgScore'] += $student['toplam_puan'];
    }
    
    if ($stats['totalStudents'] > 0) {
        $stats['avgNet'] /= $stats['totalStudents'];
        $stats['avgScore'] /= $stats['totalStudents'];
    }
    
    return $stats;
}
?>
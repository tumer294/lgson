<?php
$servername = "localhost";
$username = "root";
$password = "Melek.183";
$database = "deneme";

$conn = new mysqli($servername, $username, $password, $database);<?php
// Veritabanı bağlantısını ekleyin
include('db_connection.php');

// Eğer POST isteği varsa ve dosya yüklenmişse
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file'];

    if ($file['error'] == UPLOAD_ERR_OK) {
        $fileName = $file['name'];
        $filePath = $file['tmp_name'];
        $uploadTime = date('Y-m-d H:i:s');

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray();

            // Başlık satırlarını işleyin ve verileri alın
            for ($i = 1; $i < count($data); $i++) {
                $row = $data[$i];
                $sira = $row[0] ?? 0;
                $ogrenci_no = $row[1] ?? '';
                $ogrenci_ad_soyad = $row[2] ?? '';
                $sinif = $row[3] ?? '';
                $turkce_dogru = $row[4] ?? 0;
                $turkce_yanlis = $row[5] ?? 0;
                $turkce_net = $row[6] ?? 0.0;
                $tarih_dogru = $row[7] ?? 0;
                $tarih_yanlis = $row[8] ?? 0;
                $tarih_net = $row[9] ?? 0.0;
                $din_dogru = $row[10] ?? 0;
                $din_yanlis = $row[11] ?? 0;
                $din_net = $row[12] ?? 0.0;
                $ingilizce_dogru = $row[13] ?? 0;
                $ingilizce_yanlis = $row[14] ?? 0;
                $ingilizce_net = $row[15] ?? 0.0;
                $matematik_dogru = $row[16] ?? 0;
                $matematik_yanlis = $row[17] ?? 0;
                $matematik_net = $row[18] ?? 0.0;
                $fen_dogru = $row[19] ?? 0;
                $fen_yanlis = $row[20] ?? 0;
                $fen_net = $row[21] ?? 0.0;
                $toplam_dogru = $row[22] ?? 0;
                $toplam_yanlis = $row[23] ?? 0;
                $toplam_net = $row[24] ?? 0.0;
                $toplam_puan = $row[25] ?? 0.0;
                $yuklenme_zamani = date('Y-m-d H:i:s');
                $dosya_adi = $fileName;

                // Veritabanına kaydet
                $stmt = $conn->prepare("INSERT INTO excel_data 
                (sira, ogrenci_no, ogrenci_ad_soyad, sinif, turkce_dogru, turkce_yanlis, turkce_net, tarih_dogru, tarih_yanlis, tarih_net, din_dogru, din_yanlis, din_net, ingilizce_dogru, ingilizce_yanlis, ingilizce_net, matematik_dogru, matematik_yanlis, matematik_net, fen_dogru, fen_yanlis, fen_net, toplam_dogru, toplam_yanlis, toplam_net, toplam_puan, yuklenme_zamani, dosya_adi) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                if (!$stmt) {
                    die("Sorgu hazırlanamıyor: " . $conn->error);
                }

                $stmt->bind_param(
                    "isssiiiiidiiiiidiiiiidiiiiisss",
                    $sira,                 // Sıra
                    $ogrenci_no,           // Öğrenci No
                    $ogrenci_ad_soyad,     // Öğrenci Ad Soyad
                    $sinif,                // Öğrenci Sınıfı
                    $turkce_dogru,         // Türkçe Doğru
                    $turkce_yanlis,        // Türkçe Yanlış
                    $turkce_net,           // Türkçe Net
                    $tarih_dogru,          // Tarih Doğru
                    $tarih_yanlis,         // Tarih Yanlış
                    $tarih_net,            // Tarih Net
                    $din_dogru,            // Din Doğru
                    $din_yanlis,           // Din Yanlış
                    $din_net,              // Din Net
                    $ingilizce_dogru,      // İngilizce Doğru
                    $ingilizce_yanlis,     // İngilizce Yanlış
                    $ingilizce_net,        // İngilizce Net
                    $matematik_dogru,      // Matematik Doğru
                    $matematik_yanlis,     // Matematik Yanlış
                    $matematik_net,        // Matematik Net
                    $fen_dogru,            // Fen Doğru
                    $fen_yanlis,           // Fen Yanlış
                    $fen_net,              // Fen Net
                    $toplam_dogru,         // Toplam Doğru
                    $toplam_yanlis,        // Toplam Yanlış
                    $toplam_net,           // Toplam Net
                    $toplam_puan,          // Toplam Puan
                    $yuklenme_zamani,      // Yüklenme Zamanı
                    $dosya_adi             // Dosya Adı
                );

                $stmt->execute();
            }

            echo "Veri başarıyla yüklendi.";
        } catch (Exception $e) {
            echo 'Hata: ', $e->getMessage();
        }
    } else {
        echo "Dosya yüklenirken bir hata oluştu.";
    }
}

// Veritabanından verileri çekin
$result = $conn->query("SELECT * FROM excel_data ORDER BY yuklenme_zamani DESC");
?>

<!DOCTYPE html>
<html lang='tr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Excel Verileri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .backup-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .backup-card {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 20px;
            flex: 1 1 calc(33.333% - 20px);
            box-sizing: border-box;
        }
        .backup-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .backup-header i {
            margin-right: 10px;
        }
        .backup-header h3 {
            margin: 0;
        }
        .backup-content {
            margin-top: 10px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="backup-container">
        <div class="backup-card">
            <div class="backup-header">
                <i class="fas fa-download"></i>
                <h3>Veri Yedekleme</h3>
            </div>
            <div class="backup-content">
                <p>Son yedekleme: <span id="lastBackupDate">2024-01-30 15:30</span></p>
                <button class="btn btn-primary" onclick="backupData()">
                    <i class="fas fa-download"></i> Yedek Al
                </button>
            </div>
        </div>
        <div class="backup-card">
            <div class="backup-header">
                <i class="fas fa-upload"></i>
                <h3[_{{{CITATION{{{_1{](https://github.com/slawig/bgc-ann/tree/4d24a32ed752635086de338d1d6aa93c61443193/util%2Fmetos3dutil%2Fdatabase%2FDatabaseMetos3d.py)[_{{{CITATION{{{_2{](https://github.com/slackbax/qa-platform/tree/3074cbee93fc166b44f70ff28c5c789d7762ded1/class%2FclassTecnoDivEvento.php)
?>

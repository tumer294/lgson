
<?php
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'vendor/autoload.php'; // PhpSpreadsheet kütüphanesi

use PhpOffice\PhpSpreadsheet\IOFactory;

// Veritabanı bağlantısı
$servername = "localhost";
$username = "root";
$password = "Melek.183";
$database = "deneme"; // Veritabanı adı

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Veritabanına bağlanılamadı: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file'];

    if ($file['error'] == UPLOAD_ERR_OK) {
        $fileName = $file['name'];
        $filePath = $file['tmp_name'];
        $uploadTime = date('Y-m-d H:i:s');

        try {
            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray();

            // Başlık satırlarını işleyin ve verileri alın
            for ($i = 1; $i < count($data); $i++) {
                $row = $data[$i];
                $sira = $row[0] ?? 0;
                $ogrenci_no = $row[1] ?? 0;
                $ogrenci_ad_soyad = $row[2] ?? 0;
                $sinif = $row[3] ?? 0;
                $turkce_dogru = $row[4] ?? 0;
                $turkce_yanlis  = $row[5] ?? 0;
                $turkce_net  = $row[6] ?? 0;
                $tarih_dogru  = $row[7] ?? 0;
                $tarih_yanlis  = $row[8] ?? 0;
                $tarih_net  = $row[9] ?? 0;
                $din_dogru  = $row[10] ?? 0;
                $din_yanlis  = $row[11] ?? 0;
                $din_net  = $row[12] ?? 0;
                $ingilizce_dogru  = $row[13] ?? 0;
                $ingilizce_yanlis  = $row[14] ?? 0;
                $ingilizce_net  = $row[15] ?? 0;
                $matematik_dogru  = $row[16] ?? 0;
                $matematik_yanlis  = $row[17] ?? 0;                
                $matematik_net  = $row[18] ?? 0;
                $fen_dogru  = $row[19] ?? 0;
                $fen_yanlis  = $row[20] ?? 0;
                $fen_net  = $row[21] ?? 0;
                $toplam_dogru  = $row[22] ?? 0;
                $toplam_yanlis  = $row[23] ?? 0;
                $toplam_net = $row[24] ?? 0;
                $toplam_puan  = $row[25] ?? 0;                
                $yuklenme_zamani = date('Y-m-d H:i:s');
                $dosya_adi = $fileName;


                // Veritabanına kaydet
                $stmt = $conn->prepare("INSERT INTO excel_data 
    (sira, ogrenci_no, ogrenci_ad_soyad, sinif, turkce_dogru, turkce_yanlis, turkce_net, tarih_dogru, tarih_yanlis, tarih_net, din_dogru, din_yanlis, din_net, ingilizce_dogru, ingilizce_yanlis, ingilizce_net, matematik_dogru, matematik_yanlis, matematik_net, fen_dogru, fen_yanlis, fen_net, toplam_dogru, toplam_yanlis, toplam_net, toplam_puan, yuklenme_zamani, dosya_adi) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)");

                if (!$stmt) {
    die("Sorgu hazırlanamıyor: " . $conn->error);
}

              $stmt->bind_param(
    "isssiiiiiiiiiiiiiiiiiiisssss",
    $sira,                 // Sıra
    $ogrenci_no,     // Öğrenci no
    $ogrenci_ad_soyad,     // Öğrenci Ad Soyad
    $sinif,     // Öğrenci sınıfı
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

            echo "Dosya başarıyla yüklendi ve veriler kaydedildi.";
        } catch (Exception $e) {
            echo "Hata: " . $e->getMessage();
        }
    } else {
        echo "Dosya yüklenirken bir hata oluştu.";
    }
};

?>

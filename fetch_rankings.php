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
    $selectedClass = isset($_GET['class']) ? $_GET['class'] : '';

    $sql = "
    WITH CurrentExam AS (
        SELECT * FROM excel_data WHERE dosya_adi = ?
    ), PreviousScores AS (
        SELECT c.*, (
            SELECT prev.toplam_puan
            FROM excel_data prev
            WHERE prev.ogrenci_no = c.ogrenci_no
            AND prev.yuklenme_zamani < c.yuklenme_zamani
            AND prev.dosya_adi != c.dosya_adi
            ORDER BY prev.yuklenme_zamani DESC
            LIMIT 1
        ) as prev_puan
        FROM CurrentExam c
    )
    SELECT ps.*, @row_number:=@row_number + 1 AS sira,
    CASE
        WHEN ps.prev_puan IS NULL THEN 'ilk'
        WHEN ps.toplam_puan > ps.prev_puan THEN 'yükseliş'
        WHEN ps.toplam_puan < ps.prev_puan THEN 'düşüş'
        ELSE 'sabit'
    END as degisim_yonu,
    COALESCE(ps.toplam_puan - ps.prev_puan, 0) as puan_farki
    FROM PreviousScores ps
    CROSS JOIN (SELECT @row_number:=0) AS r";

    if ($selectedClass) {
        $sql .= " WHERE ps.sinif = ?";
    }

    $sql .= " ORDER BY ps.toplam_puan DESC";

    $stmt = $conn->prepare($sql);
    if ($selectedClass) {
        $stmt->bind_param("ss", $selectedExam, $selectedClass);
    } else {
        $stmt->bind_param("s", $selectedExam);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if (!$result) {
        throw new Exception("Sorgu hatası: " . $conn->error);
    }
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data, JSON_NUMERIC_CHECK);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>

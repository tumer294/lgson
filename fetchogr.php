
<?php
$servername = "localhost";
$username = "root";
$password = "Melek.183";
$dbname = "deneme";

// Veritabanına bağlantı
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Deneme verilerini çek
if (isset($_GET['exam'])) {
    $exam = $_GET['exam'];

    $sql = "SELECT * FROM excel_data WHERE dosya_adi = '$exam'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $students = [];
        $classes = [];
        $previousExams = [];
        $classAverages = [];

        while ($row = $result->fetch_assoc()) {
            $students[] = $row;

            if (!in_array($row['sinif'], $classes)) {
                $classes[] = $row['sinif'];
            }
        }

        foreach ($classes as $class) {
            $sql = "SELECT DISTINCT dosya_adi FROM excel_data WHERE sinif = '$class'";
            $classResult = $conn->query($sql);

            if ($classResult->num_rows > 0) {
                while ($row = $classResult->fetch_assoc()) {
                    if (!in_array($row['dosya_adi'], $previousExams)) {
                        $previousExams[] = $row['dosya_adi'];
                    }
                }
            }
        }

        foreach ($previousExams as $prevExam) {
            foreach ($classes as $class) {
                $sql = "SELECT AVG(toplam_puan) AS avg_score 
                        FROM excel_data 
                        WHERE dosya_adi = '$prevExam' AND sinif = '$class'";
                $avgResult = $conn->query($sql);
                $avgRow = $avgResult->fetch_assoc();

                $classAverages[$prevExam][$class] = $avgRow['avg_score'] ?? 0;
            }
        }

        echo json_encode([
            'students' => $students,
            'classes' => $classes,
            'previousExams' => $previousExams,
            'classAverages' => $classAverages
        ]);
    } else {
        echo json_encode(['error' => 'No data found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}

$conn->close();

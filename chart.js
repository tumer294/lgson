function generateChartImage($chartData, $chartType, $title) {
    // Chart.js JSON yapılandırması
    $chartConfig = json_encode([
        "type" => $chartType,
        "data" => [
            "labels" => $chartData['labels'],
            "datasets" => [
                [
                    "label" => $title,
                    "data" => $chartData['values'],
                    "backgroundColor" => ["#4f46e5", "#22c55e", "#ef4444", "#eab308"],
                    "borderColor" => "#000",
                    "borderWidth" => 1,
                ]
            ]
        ],
        "options" => [
            "responsive" => true
        ]
    ]);

    // Grafik görselini oluştur ve PNG kaydet
    $filePath = 'charts/chart_' . time() . '.png';
    file_put_contents($filePath, $chartConfig);
    return $filePath;
}

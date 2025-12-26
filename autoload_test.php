<?php
header('Content-Type: text/plain; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "PHP ÇALIŞIYOR ✅\n";
echo "Dosya: " . __FILE__ . "\n";
echo "Klasör: " . __DIR__ . "\n\n";

$autoload = __DIR__ . '/vendor/autoload.php';
echo "autoload yolu: $autoload\n";
echo "autoload var mı? => ";
var_dump(file_exists($autoload));

if (file_exists($autoload)) {
    require_once $autoload;
    echo "autoload.php dahil edildi ✅\n";
} else {
    echo "autoload.php bulunamadı ❌\n";
}

echo "IOFactory class var mı? => ";
var_dump(class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class));

echo "\nBİTTİ.\n";

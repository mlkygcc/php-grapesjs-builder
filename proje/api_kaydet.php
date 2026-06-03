<?php
// api_kaydet.php
header('Content-Type: application/json');

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if ($data) {
    $html_icerik = isset($data['gjs-html']) ? $data['gjs-html'] : '';
    $css_icerik  = isset($data['gjs-css']) ? $data['gjs-css'] : '';

    $dosya_icerigi = "<!DOCTYPE html>\n<html lang='tr'>\n<head>\n<meta charset='UTF-8'>\n<title>Satır Arası - Güncel</title>\n";
    $dosya_icerigi .= "<link rel='stylesheet' href='style.css'>\n";
    $dosya_icerigi .= "<style>\n" . $css_icerik . "\n</style>\n</head>\n<body>\n";
    $dosya_icerigi .= $html_icerik . "\n</body>\n</html>";
    
    file_put_contents('guncel_index.html', $dosya_icerigi);

    $host = 'db';
    $dbname = 'grape'; 
    $kullanici = 'root';
    $sifre = 'root'; 

    try {
        $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $kullanici, $sifre);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $db->exec("CREATE TABLE IF NOT EXISTS `tasarimlar` (
            `id` int(11) NOT NULL AUTO_INCREMENT,   
            `html` longtext,
            `css` longtext,
            PRIMARY KEY (`id`)
        )");

        $sorgu = $db->prepare("INSERT INTO tasarimlar (html, css) VALUES (:html, :css)");

        $sorgu->execute([
            ':html' => $html_icerik,
            ':css'  => $css_icerik
        ]);

        echo json_encode(["status" => "success"]);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Veritabanı Hatası: " . $e->getMessage()]);
    }

} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "GrapesJS'ten veri gelmedi."]);
}
?>
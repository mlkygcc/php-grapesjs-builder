<?php
$html_icerik = file_get_contents('index.html');

if($html_icerik === false) {
    $html_icerik = "<h1>HATA: index.html bulunamadı!</h1>";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Satır Arası - Sayfa Düzenleyici</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/grapesjs/0.21.2/css/grapes.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/grapesjs/0.21.2/grapes.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/grapesjs-preset-webpage/1.0.2/grapesjs-preset-webpage.min.js"></script>

    <style>
        body, html { margin: 0; height: 100%; overflow: hidden; }
        
        #super-kaydet-btn {
            position: fixed;
            bottom: 30px; 
            right: 30px;
            z-index: 999999; 
            background-color: black;
            color: white;
            font-family: Arial, sans-serif;
            font-weight: bold;
            font-size: 16px;
            padding: 15px 30px;
            border: 2px solid white;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            transition: transform 0.2s, background-color 0.2s;
        }
        #super-kaydet-btn:hover {
            background-color: white;
            border: 2px solid black;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <button id="super-kaydet-btn" onclick="tasarimiKaydet()">KAYDET</button>

    <div id="gjs">
        <?php echo $html_icerik; ?>
    </div>

    <script>
        const editor = grapesjs.init({
            container: '#gjs',
            fromElement: true, 
            height: '100vh',
            width: 'auto',
            plugins: ['gjs-preset-webpage'],
            
            canvas: {
                styles: ['style.css'] 
            },

            storageManager: false 
        });

        function tasarimiKaydet() {
            const guncelHtml = editor.getHtml();
            const guncelCss = editor.getCss();

            const btn = document.getElementById('super-kaydet-btn');
            btn.innerHTML = ' Kaydediliyor...';
            btn.style.backgroundColor = '#ffc107';

            fetch('api_kaydet.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    'gjs-html': guncelHtml,
                    'gjs-css': guncelCss
                })
            })
            .then(response => response.text()) 
            .then(text => {
                btn.innerHTML = 'KAYDET';
                btn.style.backgroundColor = '#28a745';

                try {
                    const data = JSON.parse(text);
                    if(data.status === 'success') {
                        alert('Tasarım başarıyla veritabanına ve klasöre (guncel_index.html) kaydedildi!');
                    } else {
                        alert(' Sunucu Hatası: \n' + data.message);
                    }
                } catch(e) {
                    alert(' PHP Tarafında Bir Sorun Var. Sunucu Yanıtı:\n' + text);
                }
            })
            .catch(err => {
                btn.innerHTML = ' KAYDET';
                btn.style.backgroundColor = '#28a745';
                alert(' Bağlantı Hatası:\n' + err);
            });
        }
    </script>
</body>
</html>
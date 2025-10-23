<html>
<head>
</head>
<body>
    <h2>Keranjang Belanja</h2>
    <?php
    $beliNovel = 0; 
    if (isset($_COOKIE['beliNovel'])) {
        $beliNovel = $_COOKIE['beliNovel'];
    }
    $beliBuku = 0; 
    if (isset($_COOKIE['beliBuku'])) {
        $beliBuku = $_COOKIE['beliBuku'];
    }
    
    echo "Jumlah Novel:" . $beliNovel . "<br>";
    echo "Jumlah Buku :" . $beliBuku;
    ?>
</body>
</html>
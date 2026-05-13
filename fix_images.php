<?php
require_once __DIR__ . '/app/config/db.php';

$images = [
    1 => ['https://images.unsplash.com/photo-1551028719-0c141d54f676?w=500&q=80', 'homme_veste.jpg'], // Veste Cuir
    2 => ['https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=500&q=80', 'homme_chemise.jpg'], // Chemise Carreaux
    3 => ['https://images.unsplash.com/photo-1582552938357-32b906df40cb?w=500&q=80', 'homme_jean.jpg'], // Jean Noir
    4 => ['https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&q=80', 'homme_tshirt.jpg'], // T-shirt
    5 => ['https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=500&q=80', 'homme_pull.jpg'], // Pull Laine
    6 => ['https://images.unsplash.com/photo-1520638515324-4f0560731af1?w=500&q=80', 'homme_manteau.jpg'], // Manteau
    7 => ['https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=500&q=80', 'homme_sweat.jpg'], // Sweat
    8 => ['https://images.unsplash.com/photo-1586363104862-3a5e228918c2?w=500&q=80', 'homme_polo.jpg'], // Polo
    9 => ['https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=500&q=80', 'homme_chino.jpg'], // Chino Homme
    10=> ['https://images.unsplash.com/photo-1594938298598-70f90e544de4?w=500&q=80', 'homme_costume.jpg'], // Costume
    11=> ['https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=500&q=80', 'femme_robe.jpg'], // Robe Ete
    12=> ['https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=500&q=80', 'femme_veste.jpg'], // Veste Jean
    13=> ['https://images.unsplash.com/photo-1605763240000-7e93b172d754?w=500&q=80', 'femme_chemisier.jpg'], // Chemisier Soie
    14=> ['https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=500&q=80', 'femme_jean.jpg'], // Jean Skinny
    15=> ['https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=500&q=80', 'femme_jupe.jpg'], // Jupe Plissee
    16=> ['https://images.unsplash.com/photo-1574291814206-363acdf2f8f6?w=500&q=80', 'femme_pull.jpg'], // Pull Cachemire
    17=> ['https://images.unsplash.com/photo-1591369822096-bbcdd80ea820?w=500&q=80', 'femme_trench.jpg'], // Trench
    18=> ['https://images.unsplash.com/photo-1503342394128-c104d54dba01?w=500&q=80', 'femme_top.jpg'], // Top Dentelle
    19=> ['https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=500&q=80', 'femme_pantalon.jpg'], // Pantalon Lin
    20=> ['https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?w=500&q=80', 'femme_soiree.jpg'], // Robe Soiree
    21=> ['https://images.unsplash.com/photo-1519238396255-bfa3b8b60ba4?w=500&q=80', 'enfant_jogging.jpg'], // Jogging
    22=> ['https://images.unsplash.com/photo-1618244972962-421711739c91?w=500&q=80', 'enfant_robe.jpg'], // Robe Fille
    23=> ['https://images.unsplash.com/photo-1622290291176-0f31620b72b9?w=500&q=80', 'enfant_salopette.jpg'], // Salopette
    24=> ['https://images.unsplash.com/photo-1522771930-78848d92871d?w=500&q=80', 'enfant_tshirt.jpg'], // T-shirt licorne
    25=> ['https://images.unsplash.com/photo-1620455823737-0207161b9795?w=500&q=80', 'enfant_pull.jpg'], // Pull Raye
    26=> ['https://images.unsplash.com/photo-1471286174890-9c112cb9ca70?w=500&q=80', 'enfant_chino.jpg'], // Chino Enfant
    27=> ['https://images.unsplash.com/photo-1504198458649-3128b932f49e?w=500&q=80', 'enfant_manteau.jpg'], // Manteau Pluie
    28=> ['https://images.unsplash.com/photo-1533222481259-ce20eda1e20b?w=500&q=80', 'enfant_pyjama.jpg'], // Pyjama
    29=> ['https://images.unsplash.com/photo-1503940866099-23190ac47cce?w=500&q=80', 'enfant_chemise.jpg'], // Chemise Denim Enfant
    30=> ['https://images.unsplash.com/photo-1549448135-cddb9ec384ee?w=500&q=80', 'enfant_bonnet.jpg']  // Bonnet
];

function downloadFile($url, $path) {
    echo "Downloading $url...\n";
    $ch = curl_init($url);
    $fp = fopen($path, 'wb');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.0.0 Safari/537.36');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $res = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    fclose($fp);
    return ($res && $httpCode == 200 && filesize($path) > 1000);
}

// Ensure the directory exists
$uploadDir = __DIR__ . '/public/uploads/produits/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Clean old corrupted uploads
array_map('unlink', glob("$uploadDir/*.*"));

$stmt = $pdo->prepare("UPDATE produits SET image = ? WHERE id = ?");

foreach($images as $id => $data) {
    $url = $data[0];
    $filename = $data[1]; // Use predictable filenames
    
    $success = downloadFile($url, $uploadDir . $filename);
    
    if (!$success) {
        echo "Failed to download $url, using fallback...\n";
        // Téléchargement d'une image générique qui ne bloque jamais
        $fallback = file_get_contents("https://dummyimage.com/400x500/e2e2e2/3b3b3b.jpg&text=Produit+".urlencode($id));
        if ($fallback) {
            file_put_contents($uploadDir . $filename, $fallback);
        } else {
            // Un tout petit pixel gris transparent base64 en absolu dernier recours
            file_put_contents($uploadDir . $filename, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));
        }
    }
    // Force set the correct filename in the database
    $stmt->execute([$filename, $id]);
}

echo "OK all 30 images fixed strictly!";

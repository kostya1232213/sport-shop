<?php
// generate_images.php - ГЕНЕРАЦИЯ ЗАГЛУШЕК ДЛЯ ТОВАРОВ

$images = [
    'whey_gold_1kg.jpg' => 'Протеин Whey Gold',
    'gold_standard_2kg.jpg' => 'Gold Standard 2кг',
    'lean_protein.jpg' => 'Lean Protein',
    'protein_bar.jpg' => 'Протеиновый батончик',
    'bcaa_300.jpg' => 'BCAA 300 капс',
    'bcaa_1000.jpg' => 'BCAA 1000 капс',
    'creatine.jpg' => 'Креатин',
    'preworkout.jpg' => 'Предтреник',
    'mass_gainer.jpg' => 'Гейнер',
    'l_carnitine.jpg' => 'L-Карнитин',
    'multisport.jpg' => 'Витамины',
    'omega3.jpg' => 'Омега-3'
];

foreach ($images as $filename => $text) {
    // Создаём изображение 300x300
    $img = imagecreatetruecolor(300, 300);
    
    // Фон - оранжевый
    $bg = imagecolorallocate($img, 255, 87, 34);
    imagefill($img, 0, 0, $bg);
    
    // Текст - белый
    $textColor = imagecolorallocate($img, 255, 255, 255);
    
    // Добавляем текст
    imagestring($img, 5, 50, 140, $text, $textColor);
    
    // Сохраняем файл
    imagejpeg($img, 'uploads/' . $filename);
    imagedestroy($img);
    
    echo "Создан файл: " . $filename . "<br>";
}

echo "<br>Готово! Все заглушки созданы.";
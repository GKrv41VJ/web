<?php
echo '<pre>';
echo "Загруженные модули\n\n";

$extensions = get_loaded_extensions();
$total = 0;

foreach ($extensions as $ext) {
    echo $ext . "\n\n";
    $funcs = get_extension_funcs($ext);
    
    if (is_array($funcs)) {
        print_r($funcs);
        $total += count($funcs);
    }
}

echo "\nВсего " . $total . " функций.";
echo '</pre>';

<?php
/**
 * Gera o index.html estático a partir do index.php (pro GitHub Pages, que não roda PHP).
 * Uso: php build.php
 */
ob_start();
require __DIR__ . '/index.php';
$html = ob_get_clean();
file_put_contents(__DIR__ . '/index.html', $html);
echo 'index.html gerado (' . strlen($html) . " bytes)\n";

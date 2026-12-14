<?php
// PHP Script to minify styles and scripts for production without Node/NPM dependencies

function minifyCss(string $inputPath, string $outputPath): void
{
    if (!file_exists($inputPath)) {
        echo "CSS File not found: $inputPath\n";
        return;
    }

    $css = file_get_contents($inputPath);
    
    // Remove comments
    $css = preg_replace('!/\*[^*]*\*+([^/*][^*]*\*+)*/!', '', $css);
    
    // Remove space after colons
    $css = str_replace(': ', ':', $css);
    
    // Remove space before/after braces and commas
    $css = preg_replace('/\s*([\{\};,])\s*/', '$1', $css);
    
    // Remove extra spaces, newlines, tabs
    $css = preg_replace('/\s+/', ' ', $css);
    
    // Trim
    $css = trim($css);

    file_put_contents($outputPath, $css);
    echo "Minified CSS: " . basename($inputPath) . " -> " . basename($outputPath) . " (" . strlen($css) . " bytes)\n";
}

function minifyJs(string $inputPath, string $outputPath): void
{
    if (!file_exists($inputPath)) {
        echo "JS File not found: $inputPath\n";
        return;
    }

    $js = file_get_contents($inputPath);

    // Simple safe JS minification
    // Strip multi-line comments
    $js = preg_replace('!/\*[^*]*\*+([^/*][^*]*\*+)*/!', '', $js);
    
    // Process line by line to strip single-line comments safely
    $lines = explode("\n", $js);
    $compressedLines = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        // Skip comment lines
        if (strpos($trimmed, '//') === 0) {
            continue;
        }
        if ($trimmed === '') {
            continue;
        }
        $compressedLines[] = $trimmed;
    }
    
    // Join with newlines to ensure no semicolon-insertion issues break the JS
    $jsCompressed = implode("\n", $compressedLines);

    file_put_contents($outputPath, $jsCompressed);
    echo "Minified JS: " . basename($inputPath) . " -> " . basename($outputPath) . " (" . strlen($jsCompressed) . " bytes)\n";
}

// Run minification
$baseDir = dirname(__DIR__);

echo "Starting asset compilation...\n";

// Style assets
minifyCss($baseDir . '/public/assets/css/style.css', $baseDir . '/public/assets/css/style.min.css');
minifyCss($baseDir . '/public/assets/css/admin.css', $baseDir . '/public/assets/css/admin.min.css');

// Script assets
minifyJs($baseDir . '/public/assets/js/app.js', $baseDir . '/public/assets/js/app.min.js');
minifyJs($baseDir . '/public/assets/js/admin_products.js', $baseDir . '/public/assets/js/admin_products.min.js');

echo "Asset compilation completed successfully.\n";

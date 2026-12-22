<?php
/**
 * Font loader script for DomPDF
 * This script loads a TTF font into DomPDF's font directory
 */

require __DIR__ . '/vendor/autoload.php';

use FontLib\Font;

if ($argc < 3) {
    echo "Usage: php load_font.php \"Font Name\" /path/to/font.ttf\n";
    exit(1);
}

$fontName = $argv[1];
$fontFile = $argv[2];

if (!file_exists($fontFile)) {
    echo "Error: Font file not found: {$fontFile}\n";
    exit(1);
}

$fontDir = __DIR__ . '/storage/fonts';
if (!is_dir($fontDir)) {
    mkdir($fontDir, 0755, true);
}

// Copy font to storage/fonts
$fontFileName = basename($fontFile);
$targetFontPath = $fontDir . '/' . $fontFileName;

if ($fontFile !== $targetFontPath) {
    copy($fontFile, $targetFontPath);
    echo "Copied font to: {$targetFontPath}\n";
}

// Load and parse the font
$font = Font::load($targetFontPath);
if (!$font) {
    echo "Error: Failed to load font file\n";
    exit(1);
}

$font->parse();

// Generate UFM file
$ufmPath = $fontDir . '/' . pathinfo($fontFileName, PATHINFO_FILENAME) . '.ufm';
$font->saveAdobeFontMetrics($ufmPath);

if (!file_exists($ufmPath)) {
    echo "Error: Failed to generate UFM file\n";
    exit(1);
}

echo "Generated UFM file: {$ufmPath}\n";

// Register font in DomPDF's font families
$fontFamiliesFile = $fontDir . '/installed-fonts.json';
$fontFamilies = [];

if (file_exists($fontFamiliesFile)) {
    $fontFamilies = json_decode(file_get_contents($fontFamiliesFile), true) ?: [];
}

// Register the font
$fontFamilies[$fontName] = [
    'normal' => $fontFileName,
    'bold' => $fontFileName,
    'italic' => $fontFileName,
    'bold_italic' => $fontFileName,
];

file_put_contents($fontFamiliesFile, json_encode($fontFamilies, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo "✓ Font '{$fontName}' loaded successfully!\n";
echo "You can now use '{$fontName}' in your PDF templates.\n";
echo "Example CSS: font-family: '{$fontName}', 'DejaVu Sans', sans-serif;\n";

$font->close();


<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class LoadPdfFont extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pdf:load-font 
                            {font-name : The name of the font (e.g., "Noto Sans Bengali" or "Kalpurush")}
                            {font-file : Path to the .ttf font file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Load a custom font into DomPDF for Bengali/Bangla support';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fontName = $this->argument('font-name');
        $fontFile = $this->argument('font-file');

        // Check if font file exists
        if (!File::exists($fontFile)) {
            $this->error("Font file not found: {$fontFile}");
            return 1;
        }

        // Check if it's a .ttf file
        if (!str_ends_with(strtolower($fontFile), '.ttf')) {
            $this->error("Font file must be a .ttf file");
            return 1;
        }

        // Get public fonts directory (matching dompdf config)
        $fontsDir = public_path('fonts');
        if (!File::isDirectory($fontsDir)) {
            File::makeDirectory($fontsDir, 0755, true);
            $this->info("Created fonts directory: {$fontsDir}");
        }

        // Copy font to public/fonts if it's not already there
        $fontFileName = basename($fontFile);
        $targetFontPath = $fontsDir . '/' . $fontFileName;
        
        if ($fontFile !== $targetFontPath) {
            File::copy($fontFile, $targetFontPath);
            $this->info("Copied font file to: {$targetFontPath}");
        }

        // Load font using php-font-lib
        $this->info("Loading font into DomPDF...");
        
        try {
            $font = \FontLib\Font::load($targetFontPath);
            if (!$font) {
                $this->error("Failed to load font file");
                return 1;
            }

            $font->parse();

            // Generate UFM file
            $ufmPath = $fontsDir . '/' . pathinfo($fontFileName, PATHINFO_FILENAME) . '.ufm';
            $font->saveAdobeFontMetrics($ufmPath);

            if (!File::exists($ufmPath)) {
                $this->error("Failed to generate UFM file");
                return 1;
            }

            $this->info("Generated UFM file: {$ufmPath}");

            // Register font in DomPDF's font families (in public/fonts)
            $fontFamiliesFile = $fontsDir . '/installed-fonts.json';
            $fontFamilies = [];

            if (File::exists($fontFamiliesFile)) {
                $fontFamilies = json_decode(File::get($fontFamiliesFile), true) ?: [];
            }

            // Register the font
            $fontFamilies[$fontName] = [
                'normal' => $fontFileName,
                'bold' => $fontFileName,
                'italic' => $fontFileName,
                'bold_italic' => $fontFileName,
            ];

            File::put($fontFamiliesFile, json_encode($fontFamilies, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            $font->close();

            $this->info("✓ Font '{$fontName}' loaded successfully!");
            $this->info("You can now use '{$fontName}' in your PDF templates.");
            $this->newLine();
            $this->info("Example CSS:");
            $this->line("font-family: '{$fontName}', 'DejaVu Sans', sans-serif;");
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to load font: " . $e->getMessage());
            return 1;
        }
    }
}


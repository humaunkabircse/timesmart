# Bengali Font Setup for PDF Generation

This directory contains custom fonts for DomPDF to support Bengali/Bangla text in PDF invoices.

## Quick Setup

### Option 1: Using Noto Sans Bengali (Recommended)

1. **Download Noto Sans Bengali:**
   - Visit: https://fonts.google.com/noto/specimen/Noto+Sans+Bengali
   - Download the Regular weight (.ttf file)
   - Save it to this directory as `NotoSansBengali-Regular.ttf`

2. **Load the font:**
   ```bash
   php artisan pdf:load-font "Noto Sans Bengali" storage/fonts/NotoSansBengali-Regular.ttf
   ```

### Option 2: Using Kalpurush

1. **Download Kalpurush:**
   - Visit: https://www.omicronlab.com/bangla-fonts/kalpurush.html
   - Download the font file (.ttf)
   - Save it to this directory as `kalpurush.ttf`

2. **Load the font:**
   ```bash
   php artisan pdf:load-font "Kalpurush" storage/fonts/kalpurush.ttf
   ```

### Option 3: Using SolaimanLipi

1. **Download SolaimanLipi:**
   - Visit: https://www.omicronlab.com/bangla-fonts/solaimanlipi.html
   - Download the font file (.ttf)
   - Save it to this directory

2. **Load the font:**
   ```bash
   php artisan pdf:load-font "SolaimanLipi" storage/fonts/solaimanlipi.ttf
   ```

## Manual Font Loading

If you prefer to load fonts manually, use the DomPDF font loader directly:

```bash
php vendor/dompdf/dompdf/src/FontMetrics/load_font.php "Font Name" storage/fonts/font-file.ttf
```

## Verification

After loading a font, you can verify it's working by:

1. Generating a test invoice with Bengali text
2. Checking that Bengali characters display correctly in the PDF

## Font Usage in Templates

The invoice template (`resources/views/student/invoice.blade.php`) is already configured to use Bengali fonts. The font-family is set to:

```css
font-family: 'Noto Sans Bengali', 'Kalpurush', 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
```

Make sure the font name in your CSS matches exactly the name you used when loading the font.

## Troubleshooting

### Font not displaying correctly

1. **Check font name:** The font name in CSS must match exactly the name used when loading
2. **Clear font cache:** Delete `.ufm` files in `storage/fonts/` and reload the font
3. **Check file permissions:** Ensure `storage/fonts/` is writable

### Font loader command not found

If the artisan command doesn't work, use the manual method:

```bash
php vendor/dompdf/dompdf/src/FontMetrics/load_font.php "Font Name" storage/fonts/font-file.ttf
```

## Notes

- Font subsetting is enabled in `config/dompdf.php` to reduce PDF file size
- Only `.ttf` font files are supported
- Fonts are loaded into `storage/fonts/` directory
- The font name is case-sensitive and must match exactly in CSS


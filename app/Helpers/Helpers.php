<?php
if (!function_exists('generateSubjectShortName')) {
    function generateSubjectShortName(string $name): string
    {
        $name = trim($name);
        // Drop trailing " – Version" / " - Version" from course book titles
        $name = preg_replace('/\s*[–—-]\s*(English|Bangla|Print|Soft).*book.*$/iu', '', $name) ?? $name;
        $name = trim($name);
        $parts = [];

        /**
         * 1️⃣ Leading subject code only when pattern is "102 - Title" (not a plain word)
         */
        if (preg_match('/^([A-Z0-9]+)\s*[-–—]/i', $name, $startMatch)) {
            $parts[] = strtoupper($startMatch[1]);
        }

        /**
         * 2️⃣ Extract all bracket contents
         */
        preg_match_all('/\(([^)]+)\)/', $name, $brackets);
        $bracketContents = $brackets[1] ?? [];

        /**
         * 3️⃣ If first bracket exists → use it
         *     Else → generate acronym from title
         */
        if (!empty($bracketContents)) {
            $parts[] = trim($bracketContents[0]);
        } else {
            // Remove numbers and special characters
            $clean = preg_replace('/[^a-zA-Z\s]/', '', $name);
            $words = preg_split('/\s+/', trim($clean));

            $acronym = '';
            foreach ($words as $word) {
                if ($word === '') {
                    continue;
                }
                $acronym .= strtoupper($word[0]);
            }

            $parts[] = $acronym;
        }

        /**
         * 4️⃣ Append remaining bracket contents (English book, etc.)
         */
        if (count($bracketContents) > 1) {
            foreach (array_slice($bracketContents, 1) as $extra) {
                $parts[] = '('.trim($extra).')';
            }
        }

        return implode(' ', $parts);
    }
}
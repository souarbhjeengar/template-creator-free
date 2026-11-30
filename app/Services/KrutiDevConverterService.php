<?php

namespace App\Services;

class KrutiDevConverterService
{
    /**
     * Multi-character and single-character mappings from Kruti Dev 010 to Unicode Devanagari.
     * Ordered by length descending so multi-char tokens are replaced first.
     *
     * @var list<array{0: string, 1: string}>
     */
    protected static array $krutiToUnicodeMap = [
        ['vksEk', 'ॐ'],
        ['vkS', 'औ'],
        ['vks', 'ओ'],
        ['vk', 'आ'],
        ['bZ', 'ई'],
        ['/ks', 'धे'],
        ['/kS', 'धै'],
        ['[ks', 'खे'],
        ['[kS', 'खै'],
        ['?ks', 'घे'],
        ['?kS', 'घै'],
        ['.ks', 'णे'],
        ['.kS', 'णै'],
        ['Fks', 'थे'],
        ['FkS', 'थै'],
        ['Hks', 'भे'],
        ['HkS', 'भै'],
        ['\'ks', 'शे'],
        ['\'kS', 'शै'],
        ['"ks', 'षे'],
        ['"kS', 'षै'],
        ['kS', 'ौ'],
        ['ks', 'ो'],
        ['iz', 'प्र'],
        ['dz', 'क्र'],
        ['xz', 'ग्र'],
        ['Hkz', 'भ्र'],
        ['ez', 'म्र'],
        ['oz', 'व्र'],
        ['lz', 'स्र'],
        ['nz', 'द्र'],
        ['Vª', 'ट्र'],
        ['Mª', 'ड्र'],
        ['<ª', 'ढ्र'],
        ['Bª', 'ठ्र'],
        ['Nª', 'छ्र'],
        ['Dr', 'क्त'],
        ['Rr', 'त्त'],
        ['à', 'ह्न'],
        ['á', 'ह्म'],
        ['â', 'ह्य'],
        ['ã', 'ह्र'],
        ['ä', 'ह्ल'],
        ['å', 'ह्व'],
        [')k', 'द्ध'],
        ['|', 'द्य'],
        ['}k', 'द्व'],
        ['ê', 'ट्ट'],
        ['ë', 'ट्ठ'],
        ['ì', 'ड्ड'],
        ['í', 'ड्ढ'],
        ['n`', 'दृ'],
        ['d`', 'कृ'],
        ['g`', 'हृ'],
        ['i`', 'पृ'],
        ['e`', 'मृ'],
        ['o`', 'वृ'],
        ['r`', 'तृ'],
        ['l`', 'सृ'],
        ['[k', 'ख'],
        ['?k', 'घ'],
        ['.k', 'ण'],
        ['Fk', 'थ'],
        ['/k', 'ध'],
        ['Hk', 'भ'],
        ['\'k', 'श'],
        ['"k', 'ष'],
        ['AA', '॥'],
        ['J', 'श्र'],
        ['K', 'ज्ञ'],
        ['=', 'त्र'],
        ['{k', 'क्ष'],
        ['v', 'अ'],
        ['b', 'इ'],
        ['m', 'उ'],
        ['Å', 'ऊ'],
        ['P', 'च्'],
        ['_', 'ऋ'],
        ['D', 'क्'],
        ['[', 'ख्'],
        ['X', 'ग्'],
        ['?', 'घ्'],
        ['T', 'ज्'],
        ['.', 'ण्'],
        ['R', 'त्'],
        ['F', 'थ्'],
        ['/', 'ध्'],
        ['U', 'न्'],
        ['I', 'प्'],
        ['¶', 'फ्'],
        ['C', 'ब्'],
        ['H', 'भ्'],
        ['E', 'म्'],
        ['Y', 'य्'],
        ['O', 'व्'],
        ['\'', 'श्'],
        ['"', 'ष्'],
        ['L', 'स्'],
        ['d', 'क'],
        ['x', 'ग'],
        ['³', 'ङ'],
        ['p', 'च'],
        ['N', 'छ'],
        ['t', 'ज'],
        ['÷', 'झ'],
        ['¥', 'ञ'],
        ['V', 'ट'],
        ['B', 'ठ'],
        ['M', 'ड'],
        ['<', 'ढ'],
        ['r', 'त'],
        ['n', 'द'],
        ['u', 'न'],
        ['i', 'प'],
        ['Q', 'फ'],
        ['c', 'ब'],
        ['e', 'म'],
        [';', 'य'],
        ['j', 'र'],
        ['y', 'ल'],
        ['o', 'व'],
        ['l', 'स'],
        ['g', 'ह'],
        ['k', 'ा'],
        ['h', 'ी'],
        ['q', 'ु'],
        ['w', 'ू'],
        ['`', 'ृ'],
        ['s', 'े'],
        ['S', 'ै'],
        ['a', 'ं'],
        ['¡', 'ँ'],
        ['%', 'ः'],
        ['~', '्'],
        ['A', '।'],
        ['z', '्र'],
        [']', ','],
    ];

    /**
     * Multi-character and single-character mappings from Unicode Devanagari to Kruti Dev 010.
     * Ordered by length descending.
     *
     * @var list<array{0: string, 1: string}>
     */
    protected static array $unicodeToKrutiMap = [
        ['ॐ', 'vksEk'],
        ['क्त', 'Dr'],
        ['त्त', 'Rr'],
        ['त्र', '='],
        ['ज्ञ', 'K'],
        ['श्र', 'J'],
        ['क्ष', '{k'],
        ['ट्र', 'Vª'],
        ['ड्र', 'Mª'],
        ['ढ्र', '<ª'],
        ['ठ्र', 'Bª'],
        ['छ्र', 'Nª'],
        ['प्र', 'iz'],
        ['क्र', 'dz'],
        ['ग्र', 'xz'],
        ['भ्र', 'Hkz'],
        ['म्र', 'ez'],
        ['व्र', 'oz'],
        ['स्र', 'lz'],
        ['द्र', 'nz'],
        ['दृ', 'n`'],
        ['कृ', 'd`'],
        ['हृ', 'g`'],
        ['पृ', 'i`'],
        ['मृ', 'e`'],
        ['वृ', 'o`'],
        ['तृ', 'r`'],
        ['सृ', 'l`'],
        ['औ', 'vkS'],
        ['ओ', 'vks'],
        ['आ', 'vk'],
        ['ई', 'bZ'],
        ['ऐ', 'S'],
        ['ऊ', 'Å'],
        ['ऋ', '_'],
        ['अ', 'v'],
        ['इ', 'b'],
        ['उ', 'm'],
        ['ए', 'P'],
        ['क्', 'D'],
        ['ख्', '['],
        ['ग्', 'X'],
        ['घ्', '?'],
        ['च्', 'P'],
        ['ज्', 'T'],
        ['ण्', '.'],
        ['त्', 'R'],
        ['थ्', 'F'],
        ['ध्', '/'],
        ['न्', 'U'],
        ['प्', 'I'],
        ['फ्', '¶'],
        ['ब्', 'C'],
        ['भ्', 'H'],
        ['म्', 'E'],
        ['य्', 'Y'],
        ['व्', 'O'],
        ['श्', '\''],
        ['ष्', '"'],
        ['स्', 'L'],
        ['क', 'd'],
        ['ख', '[k'],
        ['ग', 'x'],
        ['घ', '?k'],
        ['ङ', '³'],
        ['च', 'p'],
        ['छ', 'N'],
        ['ज', 't'],
        ['झ', '÷'],
        ['ञ', '¥'],
        ['ट', 'V'],
        ['ठ', 'B'],
        ['ड', 'M'],
        ['ढ', '<'],
        ['ण', '.k'],
        ['त', 'r'],
        ['थ', 'Fk'],
        ['द', 'n'],
        ['ध', '/k'],
        ['न', 'u'],
        ['प', 'i'],
        ['फ', 'Q'],
        ['ब', 'c'],
        ['भ', 'Hk'],
        ['म', 'e'],
        ['य', ';'],
        ['र', 'j'],
        ['ल', 'y'],
        ['व', 'o'],
        ['श', '\'k'],
        ['ष', '"k'],
        ['स', 'l'],
        ['ह', 'g'],
        ['ा', 'k'],
        ['ी', 'h'],
        ['ु', 'q'],
        ['ू', 'w'],
        ['ृ', '`'],
        ['े', 's'],
        ['ै', 'S'],
        ['ो', 'ks'],
        ['ौ', 'kS'],
        ['ं', 'a'],
        ['ँ', '¡'],
        ['ः', '%'],
        ['्', '~'],
        ['़', '+'],
        ['क़', 'd+'],
        ['ख़', '[k+'],
        ['ग़', 'x+'],
        ['ज़', 't+'],
        ['ड़', 'M+'],
        ['ढ़', '<+'],
        ['फ़', 'Q+'],
        ['क़', 'd+'],
        ['ख़', '[k+'],
        ['ग़', 'x+'],
        ['ज़', 't+'],
        ['ड़', 'M+'],
        ['ढ़', '<+'],
        ['फ़', 'Q+'],
        ['।', 'A'],
        ['॥', 'AA'],
    ];

    /**
     * Detect if text is written in Kruti Dev 010 Remington encoding.
     */
    public static function isKrutiDev(string $text): bool
    {
        $trimmed = trim($text);
        if ($trimmed === '') {
            return false;
        }

        // If string is already predominantly Unicode Devanagari, it is not Kruti Dev
        $devanagariCount = preg_match_all('/[\x{0900}-\x{097F}]/u', $trimmed);
        if ($devanagariCount > 0 && ($devanagariCount / mb_strlen($trimmed)) > 0.3) {
            return false;
        }

        // Ignore common English acronyms with slashes: M/S, S/O, D/O, W/O, C/O, N/A, B/O, A/C
        $cleaned = preg_replace('/\b(?:M\/S|S\/O|D\/O|W\/O|C\/O|N\/A|B\/O|A\/C)\b/i', '', $trimmed);

        // Punctuation inside letters: ';', ''', '=', '[', '~' or Kruti digraph '/k' (ध)
        if (preg_match('/[a-zA-Z][\';=\[\]~][a-zA-Z]/', $cleaned)) {
            return true;
        }
        if (preg_match('/\/k/i', $cleaned)) {
            return true;
        }

        // Reph Z at word end or after consonant: 'kekZ, okMZ
        if (preg_match('/[a-zA-Z]Z\b/', $cleaned)) {
            return true;
        }

        // Purna viram A after lowercase
        if (preg_match('/[a-z]A(?:\s|$)/', $cleaned)) {
            return true;
        }

        // Common Remington tokens / words
        if (preg_match('/\b(ckcw|yky|uacj|jksM|jksMk|chdkusj|uks\[kk|pkSd|lnj|cktkj|rhu|yk\[k|jqi;s|ek=|iq=|irk|ftyk|xzke|okMZ|lkjLor|jk\/ks|\'kekZ|iapkfj;k)\b/i', $cleaned)) {
            return true;
        }

        $patterns = [
            '/\b(vkosnd|izca\/kd|Hkkjrh;|cSad|vuqlkj|olwyh|fnukad|ekU;oj|LVsV|d`f"k|vf\/kfu;e|Lohd`r)\b/i',
            '/[\'\"&;]+kk\[kk/i',
            '/\b(ifj|fuj|fLFk|fgr|fof\/k|fu;e|LVs|izr|xzke|ftyk)\w+/i',
            '/\w+(saA|gSA|FkkA|kA|hA|nsaA|djsaA)\b/',
            '/\b(iq=|irk&|fnukad%|lsok\s*esa)\b/i',
            '/\b(d`i;k|lwpuk|U;k;ky;)\b/i',
            '/\b(fof\/kd|fof\/k|uksfVI|uksfVl|fMekaM|vafre|Lej\.k)\b/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $cleaned)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Convert Kruti Dev 010 Remington text to Unicode Devanagari text.
     * Digits and numeric punctuation (amounts, dates, account numbers, phone numbers)
     * are strictly preserved as English digits 0-9.
     */
    public static function krutiToUnicode(string $kruti): string
    {
        if (trim($kruti) === '') {
            return $kruti;
        }

        // 1. Normalize any Devanagari digits to English digits
        $text = str_replace(
            ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $kruti
        );

        // Common Remington typist typo: capital I typed instead of lowercase l (स) in uksfVI (नोटिस)
        $text = str_replace(['uksfVI', 'uksfvI'], ['uksfVl', 'uksfvl'], $text);

        // 2. Protect numbers, dates, amounts, phone numbers, and codes from punctuation corruption
        // (Prevents '.' becoming 'ण्', ',' becoming 'ए', and '/' becoming 'ध्')
        $numericTokens = [];
        $tokenIdx = 0;
        $text = preg_replace_callback('/(?<![a-zA-Z])\d+(?:[.,\/\-]\d+)*(?:\/\-|\.(?=\s|$))?(?![a-zA-Z])/u', function ($m) use (&$numericTokens, &$tokenIdx) {
            $key = "\x01" . $tokenIdx . "\x02";
            $numericTokens[$key] = $m[0];
            $tokenIdx++;
            return $key;
        }, $text);

        foreach (self::$krutiToUnicodeMap as [$kru, $uni]) {
            $text = str_replace($kru, $uni, $text);
        }

        // Chhoti 'i' matra: in Kruti 'f' precedes consonant/cluster -> in Unicode it follows consonant
        $text = preg_replace('/f([क-हक़-य़]\x{094D}[क-हक़-य़])/u', '$1' . "\u{093F}", $text);
        $text = preg_replace('/f([क-हक़-य़])/u', '$1' . "\u{093F}", $text);

        // Reph 'Z': sits after consonant/matra in Kruti, moves before it as र्
        $text = preg_replace('/([क-हक़-य़][ाीुूृेैोौंँ]?)Z/u', "\u{0930}\u{094D}" . '$1', $text);
        $text = preg_replace('/([क-हक़-य़])Z/u', "\u{0930}\u{094D}" . '$1', $text);

        // 3. Restore numeric tokens
        foreach ($numericTokens as $placeholder => $original) {
            $text = str_replace($placeholder, $original, $text);
        }

        // 4. Final safety guarantee: clean Remington numbers, commas, dots, slashes, and stray braces
        return \App\Models\LegalTemplate::cleanNumbersAndRemington($text);
    }

    /**
     * Convert Unicode Devanagari text to Kruti Dev 010 Remington text.
     * Digits are strictly preserved as standard English digits 0-9.
     */
    public static function unicodeToKruti(string $unicode): string
    {
        if (trim($unicode) === '') {
            return $unicode;
        }

        // 1. Normalize any Devanagari digits to English digits
        $text = str_replace(
            ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $unicode
        );

        // 2. Protect numbers, dates, amounts, phone numbers, and codes from punctuation corruption
        $numericTokens = [];
        $tokenIdx = 0;
        $text = preg_replace_callback('/(?<![a-zA-Z])\d+(?:[.,\/\-]\d+)*(?:\/\-|\.(?=\s|$))?(?![a-zA-Z])/u', function ($m) use (&$numericTokens, &$tokenIdx) {
            $key = "\x01" . $tokenIdx . "\x02";
            $numericTokens[$key] = $m[0];
            $tokenIdx++;
            return $key;
        }, $text);

        // 1. Reph: in Unicode र् + consonant + optional matra -> in Kruti consonant + optional matra + Z
        $text = preg_replace('/(\x{0930}\x{094D})([क-हक़-य़])([ाीुूृेैोौंँ]?)/u', '$2$3Z', $text);

        // 2. Chhoti 'i' matra: in Unicode consonant + ि -> in Kruti f + consonant
        $text = preg_replace('/([क-हक़-य़]\x{094D}[क-हक़-य़])\x{093F}/u', 'f$1', $text);
        $text = preg_replace('/([क-हक़-य़])\x{093F}/u', 'f$1', $text);

        foreach (self::$unicodeToKrutiMap as [$uni, $kru]) {
            $text = str_replace($uni, $kru, $text);
        }

        // 3. Comma handling: in Kruti Dev font, key ']' renders glyph ',' (comma), whereas ASCII ',' renders glyph 'ए'.
        $text = preg_replace('/\s*,\s*/u', '] ', $text);

        // 4. Restore numeric tokens
        foreach ($numericTokens as $placeholder => $original) {
            $text = str_replace($placeholder, $original, $text);
        }

        return $text;
    }
}

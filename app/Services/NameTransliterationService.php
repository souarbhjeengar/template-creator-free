<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Throwable;

class NameTransliterationService
{
    /**
     * In-memory cache for transliterated strings to eliminate redundant API requests.
     *
     * @var array<string, string>
     */
    protected array $cache = [];

    protected ?GoogleTranslate $translator = null;

    protected const DICTIONARY = [
        'state bank of india' => 'भारतीय स्टेट बैंक',
        'sbi' => 'भारतीय स्टेट बैंक',
        'punjab national bank' => 'पंजाब नेशनल बैंक',
        'pnb' => 'पंजाब नेशनल बैंक',
        'bank of baroda' => 'बैंक ऑफ बड़ौदा',
        'bob' => 'बैंक ऑफ बड़ौदा',
        'canara bank' => 'केनरा बैंक',
        'union bank of india' => 'यूनियन बैंक ऑफ इंडिया',
        'central bank of india' => 'सेंट्रल बैंक ऑफ इंडिया',
        'bank of india' => 'बैंक ऑफ इंडिया',
        'indian bank' => 'इंडियन बैंक',
        'hpyallgo' => 'एचपीवाई ऑल गो',
        'bikaner' => 'बीकानेर',
        'jaipur' => 'जयपुर',
        'jodhpur' => 'जोधपुर',
        'nokha' => 'नोखा',
        'ajmer' => 'अजमेर',
        'kota' => 'कोटा',
        'udaipur' => 'उदयपुर',
        'delhi' => 'दिल्ली',
        'mumbai' => 'मुंबई',
        'rajasthan' => 'राजस्थान',
        'tehsil' => 'तहसील',
        'district' => 'जिला',
        'village' => 'ग्राम',
        'post' => 'पोस्ट',
        'vpo' => 'ग्राम व पोस्ट',
        'ward' => 'वार्ड',
        'wrad' => 'वार्ड',
        'adb' => 'एडीबी',
        'sbbj' => 'एसबीबीजे',
    ];

    public function __construct()
    {
        try {
            $this->translator = new GoogleTranslate('hi');
            $this->translator->setSource('en');
        } catch (Throwable $e) {
            Log::warning('NameTransliterationService initialization failed: ' . $e->getMessage());
        }
    }

    /**
     * Transliterate / translate an English string into Hindi (Devanagari script), cached.
     */
    public function transliterateCached(?string $text): string
    {
        $text = trim((string) $text);
        if ($text === '') {
            return '';
        }

        // If the string is already in Hindi / Devanagari script, preserve it as-is
        if (preg_match('/[\x{0900}-\x{097F}]/u', $text)) {
            return $text;
        }

        // Normalize common address typos and acronyms before translation
        $text = preg_replace('/\bwrad\b/ui', 'Ward', $text);
        $text = preg_replace('/\bh\.?\s*no\.?\s*(?=\d)/ui', 'House No. ', $text);
        $text = preg_replace('/\bw\.?\s*no\.?\s*(?=\d)/ui', 'Ward No. ', $text);
        $text = preg_replace('/\bsbbj\b/ui', 'एसबीबीजे', $text);
        $text = preg_replace('/\badb\b/ui', 'एडीबी', $text);

        $lower = mb_strtolower($text);
        if (isset(self::DICTIONARY[$lower])) {
            return self::DICTIONARY[$lower];
        }

        return \Illuminate\Support\Facades\Cache::rememberForever('translit_hi_' . md5($lower), function () use ($text) {
            return $this->transliterate($text);
        });
    }

    /**
     * Transliterate / translate an English name into Hindi (Devanagari script).
     */
    public function transliterate(?string $text): string
    {
        $text = trim((string) $text);
        if ($text === '') {
            return '';
        }

        // If the string is already in Hindi / Devanagari script, preserve it as-is
        if (preg_match('/[\x{0900}-\x{097F}]/u', $text)) {
            return $text;
        }

        // Normalize common address typos and acronyms before translation
        $text = preg_replace('/\bwrad\b/ui', 'Ward', $text);
        $text = preg_replace('/\bh\.?\s*no\.?\s*(?=\d)/ui', 'House No. ', $text);
        $text = preg_replace('/\bw\.?\s*no\.?\s*(?=\d)/ui', 'Ward No. ', $text);
        $text = preg_replace('/\bsbbj\b/ui', 'एसबीबीजे', $text);
        $text = preg_replace('/\badb\b/ui', 'एडीबी', $text);

        $lower = mb_strtolower($text);
        if (isset(self::DICTIONARY[$lower])) {
            return self::DICTIONARY[$lower];
        }

        if (isset($this->cache[$lower])) {
            return $this->cache[$lower];
        }

        // Protect commas: translate segment-by-segment so commas are NEVER corrupted into Hindi words or tokens
        if (str_contains($text, ',')) {
            $segments = array_map('trim', explode(',', $text));
            $translatedSegments = [];
            foreach ($segments as $seg) {
                if ($seg === '') {
                    continue;
                }
                $translatedSegments[] = $this->transliterateCached($seg);
            }
            $joined = implode(', ', $translatedSegments);
            $this->cache[$lower] = $joined;

            return $joined;
        }

        try {
            if (! $this->translator) {
                $this->translator = new GoogleTranslate('hi');
                $this->translator->setSource('en');
            }

            // Protect remaining symbols (hyphens, slashes, colons) with unique tokens before translation
            $hasSymbols = (bool) preg_match('/[-:\/]/', $text);
            $translationInput = $text;
            if ($hasSymbols) {
                $translationInput = preg_replace('/\s*-\s*/u', ' DSHHYPHEN ', $translationInput);
                $translationInput = preg_replace('/\s*\/\s*/u', ' SLHASLASH ', $translationInput);
                $translationInput = preg_replace('/\s*:\s*/u', ' CLNCOLON ', $translationInput);
            }

            $translated = (string) $this->translator->translate($translationInput);
            $translated = trim($translated);

            // Restore symbols from both English tokens and their Hindi translated letter variations
            if ($hasSymbols || preg_match('/(?:CMMCOMMA|सीएमएम|DSHHYPHEN|हाइफ़न|SLHASLASH|स्लैश|CLNCOLON|कोलन)/ui', $translated)) {
                $translated = preg_replace('/(?:\s*__\s*(?:CMM_TOKEN|सीएमएम_टोकन|सीएमएम टोकन|सीएमएम|कोमाटोकन|CMMCOMMA|सीएमएमकोमा)\s*__\s*|\b(?:CMMCOMMA|सीएमएम\s*कोमा|सीएमएम_टोकन|सीएमएम\s*टोकन)\b)/ui', ', ', $translated);
                $translated = preg_replace('/(?:\s*__\s*(?:DSHHYPHEN|डीएसएच\s*हाइफ़न|डैशटोकन|हाइफ़नटोकन|हाइफ़न|डैश)\s*__\s*|\b(?:DSHHYPHEN|डीएसएच\s*हाइफ़न|डैशटोकन|हाइफ़नटोकन)\b)/ui', ' - ', $translated);
                $translated = preg_replace('/(?:\s*__\s*(?:SLHASLASH|एसएलएच\s*स्लैश|स्लैशटोकन|स्लैश)\s*__\s*|\b(?:SLHASLASH|एसएलएच\s*स्लैश|स्लैशटोकन)\b)/ui', ' / ', $translated);
                $translated = preg_replace('/(?:\s*__\s*(?:CLNCOLON|सीएलएन\s*कोलन|कोलनटोकन|कोलन)\s*__\s*|\b(?:CLNCOLON|सीएलएन\s*कोलन|कोलनटोकन)\b)/ui', ': ', $translated);
                $translated = preg_replace('/[ \t]{2,}/u', ' ', $translated);
            }

            // Digits must strictly remain English digits (0-9) across all Hindi translations
            $translated = str_replace(
                ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'],
                ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                $translated
            );

            $this->cache[$lower] = $translated;

            return $translated;
        } catch (Throwable $e) {
            Log::warning("Name transliteration failed for '{$text}': " . $e->getMessage());

            // If API fails or throttles, fallback gracefully to original string or empty
            return $text;
        }
    }

    /**
     * Transliterate a batch of names, deduplicating inputs to minimize HTTP calls.
     *
     * @param  array<int, string|null>  $names
     * @return array<string, string> Map of original name to Hindi transliteration
     */
    public function transliterateBatch(array $names): array
    {
        $unique = [];
        foreach ($names as $name) {
            $cleaned = trim((string) $name);
            if ($cleaned !== '') {
                $unique[$cleaned] = true;
            }
        }

        $results = [];
        foreach (array_keys($unique) as $name) {
            $results[$name] = $this->transliterate($name);
        }

        return $results;
    }
}

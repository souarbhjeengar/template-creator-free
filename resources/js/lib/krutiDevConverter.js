/**
 * Comprehensive Kruti Dev 010 <-> Unicode Devanagari Hindi Converter & Utilities.
 * Standard Remington layout mappings used across Indian banking, judiciary, and government typing.
 */

// Remington Key Reference Map (Kruti Dev 010)
export const REMINGTON_KEY_MAP = [
    { key: 'd', char: 'क', label: 'क (d)' },
    { key: '[k', char: 'ख', label: 'ख ([k)' },
    { key: 'x', char: 'ग', label: 'ग (x)' },
    { key: '?k', char: 'घ', label: 'घ (?k)' },
    { key: 'p', char: 'च', label: 'च (p)' },
    { key: 'N', char: 'छ', label: 'छ (N)' },
    { key: 't', char: 'ज', label: 'ज (t)' },
    { key: '>', char: 'झ', label: 'झ (>)' },
    { key: 'V', char: 'ट', label: 'ट (V)' },
    { key: 'B', char: 'ठ', label: 'ठ (B)' },
    { key: 'M', char: 'ड', label: 'ड (M)' },
    { key: '<', char: 'ढ', label: 'ढ (<)' },
    { key: '.k', char: 'ण', label: 'ण (.k)' },
    { key: 'r', char: 'त', label: 'त (r)' },
    { key: 'Fk', char: 'थ', label: 'थ (Fk)' },
    { key: 'n', char: 'द', label: 'द (n)' },
    { key: '/k', char: 'ध', label: 'ध (/k)' },
    { key: 'u', char: 'न', label: 'न (u)' },
    { key: 'i', char: 'प', label: 'प (i)' },
    { key: 'Q', char: 'फ', label: 'फ (Q)' },
    { key: 'c', char: 'ब', label: 'ब (c)' },
    { key: 'Hk', char: 'भ', label: 'भ (Hk)' },
    { key: 'e', char: 'म', label: 'म (e)' },
    { key: ';', char: 'य', label: 'य (;)' },
    { key: 'j', char: 'र', label: 'र (j)' },
    { key: 'y', char: 'ल', label: 'ल (y)' },
    { key: 'o', char: 'व', label: 'व (o)' },
    { key: "'k", char: 'श', label: "श ('k)" },
    { key: '"k', char: 'ष', label: 'ष ("k)' },
    { key: 'l', char: 'स', label: 'स (l)' },
    { key: 'g', char: 'ह', label: 'ह (g)' },
    { key: 'k', char: 'ा (मात्रा)', label: 'ा (k)' },
    { key: 'f', char: 'ि (मात्रा)', label: 'ि (f)' },
    { key: 'h', char: 'ी (मात्रा)', label: 'ी (h)' },
    { key: 'q', char: 'ु (मात्रा)', label: 'ु (q)' },
    { key: 'w', char: 'ू (मात्रा)', label: 'ू (w)' },
    { key: 's', char: 'े (मात्रा)', label: 'े (s)' },
    { key: 'S', char: 'ै (मात्रा)', label: 'ै (S)' },
    { key: 'a', char: 'ं (बिंदु)', label: 'ं (a)' },
    { key: 'A', char: '। (पूर्ण विराम)', label: '। (A)' },
    { key: 'v', char: 'अ', label: 'अ (v)' },
    { key: 'vk', char: 'आ', label: 'आ (vk)' },
    { key: 'b', char: 'इ', label: 'इ (b)' },
    { key: 'm', char: 'उ', label: 'उ (m)' },
    { key: 'P', char: 'ए', label: 'ए (P)' },
    { key: 'S', char: 'ऐ', label: 'ऐ (S)' },
];

// ---------------------------------------------------------------------------
// Internal Helpers & Precompiled Single-Pass Maps
// ---------------------------------------------------------------------------

const DEVANAGARI_DIGIT_RE = /[\u0966-\u096F]/g;

// Protects numbers, dates, amounts, decimals, and numbered-list periods (e.g., "1. ", "15,000/-", "06/11/2026")
const NUMERIC_TOKEN_RE = /(?<![a-zA-Z])\d+(?:[.,/-]\d+)*(?:\/-|\.(?=\s|$))?(?![a-zA-Z])/g;

// Matches a Devanagari consonant with optional nukta (supports both NFC precomposed and NFD decomposed forms)
const CONSONANT = '(?:[क-ह\\u0958-\\u095F]\\u093C?)';
const CLUSTER = `(?:${CONSONANT}\\u094D)*${CONSONANT}`;
const MATRAS_AND_SIGNS = '[\\u093E-\\u094C\\u0901-\\u0903]*';

const UNICODE_REPH_RE = new RegExp(`\\u0930\\u094D(${CLUSTER}${MATRAS_AND_SIGNS})`, 'g');
const UNICODE_CHHOTI_I_RE = new RegExp(`(${CLUSTER})\\u093F`, 'g');
const KRUTI_CHHOTI_I_RE = new RegExp(`f(${CLUSTER})`, 'g');
const KRUTI_REPH_RE = new RegExp(`(${CLUSTER}${MATRAS_AND_SIGNS})Z`, 'g');

const PRECOMPOSED_NUKTA_MAP = {
    '\u0958': 'क\u093C', // क़
    '\u0959': 'ख\u093C', // ख़
    '\u095A': 'ग\u093C', // ग़
    '\u095B': 'ज\u093C', // ज़
    '\u095C': 'ड\u093C', // ड़
    '\u095D': 'ढ\u093C', // ढ़
    '\u095E': 'फ\u093C', // फ़
    '\u095F': 'य\u093C', // य़
};
const PRECOMPOSED_NUKTA_RE = /[\u0958-\u095F]/g;

function normalizeDevanagariDigits(str) {
    return str.replace(DEVANAGARI_DIGIT_RE, (d) => String(d.charCodeAt(0) - 0x0966));
}

function escapeRegExp(str) {
    return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function compileSinglePass(entries) {
    const lookup = new Map();
    for (const [from, to] of entries) {
        if (!lookup.has(from)) {
            lookup.set(from, to);
        }
    }
    const pattern = Array.from(lookup.keys())
        .sort((a, b) => b.length - a.length)
        .map(escapeRegExp)
        .join('|');
    return {
        regex: new RegExp(pattern, 'g'),
        lookup,
    };
}

function protectNumericTokens(text) {
    const tokens = [];
    const masked = text.replace(NUMERIC_TOKEN_RE, (match) => {
        const idx = tokens.length;
        tokens.push(match);
        return `\x01${idx}\x02`;
    });
    return { masked, tokens };
}

function restoreNumericTokens(text, tokens) {
    if (tokens.length === 0) return text;
    return text.replace(/\x01(\d+)\x02/g, (_, idx) => tokens[Number(idx)]);
}

const UNICODE_TO_KRUTI_ENTRIES = [
    // Multi-codepoint conjuncts (longest-first compilation guarantees priority over halves/singles)
    ['क्ष्', '{'],
    ['क्ष', '{k'],
    ['श्र', 'J'],
    ['ज्ञ', 'K'],
    ['त्र', '='],
    ['प्र', 'iz'],
    ['क्र', 'dz'],
    ['ग्र', 'xz'],
    ['भ्र', 'Hkz'],
    ['म्र', 'ez'],
    ['व्र', 'oz'],
    ['स्र', 'lz'],
    ['द्र', 'nz'],
    ['ट्र', 'Vª'],
    ['ड्र', 'Mª'],
    ['ढ्र', '<ª'],
    ['ठ्र', 'Bª'],
    ['छ्र', 'Nª'],
    ['द्ध', ')'],
    ['द्य', '|'],
    ['द्व', '}'],
    ['ट्ट', 'ê'],
    ['ट्ठ', 'ë'],
    ['ड्ड', 'ì'],
    ['ड्ढ', 'í'],
    ['क्त', 'Dr'],
    ['त्त', 'Rr'],
    ['ह्न', 'à'],
    ['ह्म', 'á'],
    ['ह्य', 'â'],
    ['ह्र', 'ã'],
    ['ह्ल', 'ä'],
    ['ह्व', 'å'],
    ['रु', '#'],
    ['ॐ', 'vkse~'],

    // Independent vowels
    ['ऑ', 'vkW'],
    ['ॲ', 'vW'],
    ['ऍ', 'W'],
    ['औ', 'vkS'],
    ['ओ', 'vks'],
    ['आ', 'vk'],
    ['ई', 'bZ'],
    ['ऐ', 'S'],
    ['ए', 'P'],
    ['ऊ', 'Å'],
    ['ऋ', '_'],
    ['अ', 'v'],
    ['इ', 'b'],
    ['उ', 'm'],

    // Half consonants (consonant + virama)
    ['क्', 'D'],
    ['ख्', '['],
    ['ग्', 'X'],
    ['घ्', '?'],
    ['च्', 'P'],
    ['ज्', 'T'],
    ['झ्', '>~'],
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
    ['य्', ';~'],
    ['ल्', 'Y'],
    ['व्', 'O'],
    ['श्', "'"],
    ['ष्', '"'],
    ['स्', 'L'],
    ['ह्', 'g~'],

    // Full consonants
    ['क', 'd'],
    ['ख', '[k'],
    ['ग', 'x'],
    ['घ', '?k'],
    ['ङ', '³'],
    ['च', 'p'],
    ['छ', 'N'],
    ['ज', 't'],
    ['झ', '>'],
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
    ['श', "'k"],
    ['ष', '"k'],
    ['स', 'l'],
    ['ह', 'g'],

    // Matras & signs
    ['ॉ', 'kW'],
    ['ॅ', 'W'],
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
    ['॥', 'AA'],
    ['।', 'A'],
    ['ऽ', '·'],
];

const KRUTI_TO_UNICODE_ENTRIES = [
    // Multi-char vowels & signs
    ['vkS', 'औ'],
    ['vks', 'ओ'],
    ['vkW', 'ऑ'],
    ['v‚', 'ऑ'],
    ['vW', 'ॲ'],
    ['vk', 'आ'],
    ['bZ', 'ई'],
    [',s', 'ऐ'],
    [',W', 'ऍ'],
    ['AA', '॥'],

    // Two-char consonants & conjuncts (single-pass left-to-right regex prevents ks/kS stealing trailing 'k')
    ['Hkz', 'भ्र'],
    ['[k', 'ख'],
    ['?k', 'घ'],
    ['.k', 'ण'],
    ['Fk', 'थ'],
    ['/k', 'ध'],
    ['Hk', 'भ'],
    ["'k", 'श'],
    ['"k', 'ष'],
    ['{k', 'क्ष'],
    ['iz', 'प्र'],
    ['dz', 'क्र'],
    ['xz', 'ग्र'],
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

    // Two-char matras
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
    ["'ks", 'शे'],
    ["'kS", 'शै'],
    ['"ks', 'षे'],
    ['"kS', 'षै'],
    ['kW', 'ॉ'],
    ['kS', 'ौ'],
    ['ks', 'ो'],

    // Single-char conjuncts & special glyphs
    ['J', 'श्र'],
    ['K', 'ज्ञ'],
    ['=', 'त्र'],
    [')', 'द्ध'],
    ['|', 'द्य'],
    ['}', 'द्व'],
    ['ê', 'ट्ट'],
    ['ë', 'ट्ठ'],
    ['ì', 'ड्ड'],
    ['í', 'ड्ढ'],
    ['à', 'ह्न'],
    ['á', 'ह्म'],
    ['â', 'ह्य'],
    ['ã', 'ह्र'],
    ['ä', 'ह्ल'],
    ['å', 'ह्व'],
    ['#', 'रु'],

    // Independent vowels
    ['v', 'अ'],
    ['b', 'इ'],
    ['m', 'उ'],
    ['Å', 'ऊ'],
    ['_', 'ऋ'],

    // Half consonants
    ['D', 'क्'],
    ['[', 'ख्'],
    ['X', 'ग्'],
    ['?', 'घ्'],
    ['P', 'च्'],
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
    ['Y', 'ल्'],
    ['O', 'व्'],
    ["'", 'श्'],
    ['"', 'ष्'],
    ['L', 'स्'],
    ['{', 'क्ष्'],

    // Full consonants
    ['d', 'क'],
    ['x', 'ग'],
    ['³', 'ङ'],
    ['p', 'च'],
    ['N', 'छ'],
    ['t', 'ज'],
    ['>', 'झ'],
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

    // Matras & signs
    ['k', 'ा'],
    ['h', 'ी'],
    ['q', 'ु'],
    ['w', 'ू'],
    ['`', 'ृ'],
    ['s', 'े'],
    ['S', 'ै'],
    ['W', 'ॅ'],
    ['‚', 'ॉ'],
    ['a', 'ं'],
    ['¡', 'ँ'],
    ['%', 'ः'],
    ['~', '्'],
    ['+', '़'],
    ['A', '।'],
    ['z', '्र'],
    ['ª', '्र'],
    ['·', 'ऽ'],
    [']', ','],
];

const UNICODE_TO_KRUTI = compileSinglePass(UNICODE_TO_KRUTI_ENTRIES);
const KRUTI_TO_UNICODE = compileSinglePass(KRUTI_TO_UNICODE_ENTRIES);

// ---------------------------------------------------------------------------
// Kruti Dev Detection Patterns (strictly case-sensitive)
// ---------------------------------------------------------------------------

// High-confidence banking/legal/official Kruti Dev words and Hindi sentence endings
const KRUTI_HIGH_CONFIDENCE_PATTERNS = [
    /(?<![a-zA-Z0-9])(?:vkosnd|izca\/kd|Hkkjrh;|cSad|'kk\[kk|\[krs|\[kkrk|fLFkfr|nLrkost|uksfV[Il]|fof\/kd|fof\/k|lwfpr|Kkr|vUrxZr|_\.k|vf\/kfu;e|lUnHkZ|jkf'k|deZpkjh|egksn;|fnukad|gLrk{kj|dk;kZy;|izfrfyfi|fuosnu)(?![a-zA-Z0-9])/,
    /(?<![a-zA-Z])(?:gSA|gSaA|FkkA|FkhA|FksA)(?![a-zA-Z])/,
    /[a-z]+(?:sa|sxk|sxh|x;k|xbZ|rk|rh|rs)A(?![a-zA-Z])/,
];

// Structural Kruti Dev n-grams that rarely appear in English (weighted scoring)
const KRUTI_STRONG_MARKERS_RE = /(?:\[k|\?k|\.k|\/k|Hk|'k|"k|\{k|(?<![a-zA-Z])(?:gS|gSa|ugha|vkSj|rFkk|fd;k|x;k|esjk|vkidk|,d|dks|esa)(?![a-zA-Z]))/g;
const KRUTI_WEAK_MARKERS_RE = /(?<![a-zA-Z])(?:Fk|dh|ds|dk|ls|ij|tkrk|gksrk|gks)(?![a-zA-Z])/g;

/**
 * Detect if a string is Kruti Dev 010 typewriter text.
 * Uses strictly case-sensitive matching and structural scoring to avoid English false positives.
 */
export function isKrutiDev(text) {
    if (!text || typeof text !== 'string') return false;
    const str = text.trim();
    if (str.length < 3) return false;
    if (/kruti/i.test(str)) return true;

    // Reject strings that are already predominantly Unicode Devanagari
    const nonSpace = str.replace(/\s+/g, '');
    const devanagariMatches = nonSpace.match(/[\u0900-\u097F]/g);
    if (devanagariMatches && devanagariMatches.length / nonSpace.length > 0.3) {
        return false;
    }

    // Ignore common English acronyms with slashes: M/S, S/O, D/O, W/O, C/O, N/A, B/O, A/C
    const cleaned = str.replace(/\b(?:M\/S|S\/O|D\/O|W\/O|C\/O|N\/A|B\/O|A\/C)\b/gi, '');

    // Punctuation inside letters: ';', ''', '=', '[', '~' or Kruti digraph '/k' (ध)
    if (/[a-zA-Z][';=\[\]~][a-zA-Z]/.test(cleaned)) return true;
    if (/\/k/i.test(cleaned)) return true;

    // Reph Z at word end: 'kekZ, okMZ
    if (/[a-zA-Z]Z\b/.test(cleaned)) return true;

    // Purna viram A after lowercase
    if (/[a-z]A(?:\s|$)/.test(cleaned)) return true;

    // Common Remington tokens / words
    if (/\b(?:ckcw|yky|uacj|jksM|jksMk|chdkusj|uks\[kk|pkSd|lnj|cktkj|rhu|yk\[k|jqi;s|ek=|iq=|irk|ftyk|xzke|okMZ|lkjLor|jk\/ks|'kekZ|iapkfj;k)\b/i.test(cleaned)) return true;

    for (const pattern of KRUTI_HIGH_CONFIDENCE_PATTERNS) {
        if (pattern.test(cleaned)) return true;
    }

    const strongHits = cleaned.match(KRUTI_STRONG_MARKERS_RE)?.length ?? 0;
    const weakHits = cleaned.match(KRUTI_WEAK_MARKERS_RE)?.length ?? 0;

    return strongHits * 2 + weakHits >= 3;
}

/**
 * Convert Unicode Devanagari text to Kruti Dev 010 Remington text.
 */
export function unicodeToKruti(unicode) {
    if (!unicode || typeof unicode !== 'string') return '';

    // 1. Normalize Devanagari digits to ASCII 0-9 and decompose precomposed nukta letters
    let text = normalizeDevanagariDigits(unicode).replace(
        PRECOMPOSED_NUKTA_RE,
        (ch) => PRECOMPOSED_NUKTA_MAP[ch]
    );

    // 2. Protect numbers, dates, amounts, and numbered-list markers
    const { masked, tokens } = protectNumericTokens(text);
    text = masked;

    // 3. Reorder Reph BEFORE Chhoti 'i' so syllables like "धार्मिक" become धा + fम + Z + क (/kkfeZd)
    text = text.replace(UNICODE_REPH_RE, '$1Z');

    // 4. Reorder Chhoti 'i' matra before its full consonant cluster (supports 2+ consonant clusters & nukta)
    text = text.replace(UNICODE_CHHOTI_I_RE, 'f$1');

    // 5. Single-pass longest-first substitution
    text = text.replace(UNICODE_TO_KRUTI.regex, (m) => UNICODE_TO_KRUTI.lookup.get(m));

    // 5b. Comma handling: in Kruti Dev font, key ']' renders glyph ',' (comma), whereas ASCII ',' renders glyph 'ए'.
    text = text.replace(/\s*,\s*/gu, '] ');

    // 6. Restore numeric tokens
    return restoreNumericTokens(text, tokens);
}

/**
 * Convert Kruti Dev 010 Remington text to Unicode Devanagari text.
 * Digits and numeric punctuation (amounts, dates, account numbers) are preserved as ASCII 0-9.
 */
export function krutiToUnicode(kruti) {
    if (!kruti || typeof kruti !== 'string') return '';

    // 1. Normalize any Devanagari digits to ASCII 0-9
    let text = normalizeDevanagariDigits(kruti);

    // Fix common banking-notice typo where capital I was typed for lowercase l (स) in uksfVI (नोटिस)
    text = text.replace(/uksfVI/g, 'uksfVl');

    // 2. Protect numbers, dates, amounts, and numbered-list markers
    const { masked, tokens } = protectNumericTokens(text);
    text = masked;

    // 3. Single-pass longest-first substitution
    text = text.replace(KRUTI_TO_UNICODE.regex, (m) => KRUTI_TO_UNICODE.lookup.get(m));

    // 4. Move Chhoti 'i' matra ('f') after its consonant cluster
    text = text.replace(KRUTI_CHHOTI_I_RE, '$1\u093F');

    // 5. Move Reph ('Z') before the entire syllable cluster (consonants + matras) as र्
    text = text.replace(KRUTI_REPH_RE, '\u0930\u094D$1');

    // 6. Restore numeric tokens
    text = restoreNumericTokens(text, tokens);

    // 7. Clean and normalize Remington numeric artifacts
    return cleanNumbersAndRemington(text);
}

/**
 * Clean and normalize numbers, amounts, dates, and Remington typewriter artifacts:
 * - Remington commas ('ए' between digits, e.g. 15ए000 -> 15,000)
 * - Remington dots ('ण्'/'ण' between digits, e.g. 000ण्00 -> 000.00, 06ण्11ण्2026 -> 06.11.2026)
 * - Remington slashes ('ध्' in dates/amounts, e.g. 06ध्11ध्2026 -> 06/11/2026, 15,000ध्- -> 15,000/-)
 * - Stray Remington opening/closing braces stuck to digits (e.g. क्ष38598249261 -> 38598249261)
 * - Devanagari numerals (०-९ -> 0-9)
 * - Duplicate currency symbols causing missing-glyph boxes (e.g. 'रू. ₹' -> 'रू. ')
 */
export function cleanNumbersAndRemington(text) {
    if (!text || typeof text !== 'string') return '';
    let result = text;

    // 0. Strip missing glyph boxes (□, white squares, replacement chars) directly before digits or amounts
    result = result.replace(/[□\u25A0-\u25FF\uFFF0-\uFFFF]+\s*(?=\d)/gu, '');
    result = result.replace(/(रू\.|रु\.|रुपये)\s*[□\u25A0-\u25FF\uFFF0-\uFFFF]+\s*/gu, '$1 ');

    // 1. Remove empty spans that only wrap stray '{' or '[' before other spans or digits:
    // e.g. <span style="font-family: krutidev-010;">{</span><span style="font-family: Arial;">40883047988</span>
    result = result.replace(
        /<span\b[^>]*>\s*[\[{]+\s*<\/span>(?:\s*|&nbsp;)*(?=<[^>]+>|\d)/gui,
        ''
    );

    // 1a. Strip stray Remington opening braces ('क्ष', 'क्ष्', '[', '{') glued directly to digits OR across HTML tags/spaces
    result = result.replace(/(?:क्ष[्]?)+(\d+)/gu, '$1');
    result = result.replace(/[\[{]+(?:\s*|&nbsp;)*(<[^>]+>)*\s*(\d+)/gu, '$1$2');
    result = result.replace(/([:：—\-–\s]+)[\[{]+(?:\s*|&nbsp;)*(<[^>]+>)*\s*(\d+)/gu, '$1$2$3');
    result = result.replace(/[\[{]+(\d+)/gu, '$1');
    result = result.replace(
        /(संख्या|सं\.|नं\.|नम्बर|नंबर|No\.?|Account)([\s:：—\-–]*)[\[{]+(?:\s*|&nbsp;)*(<[^>]+>)*\s*(\d+)/gui,
        '$1$2$3$4'
    );
    // Strip HTML-entity &amp; or raw & left by Remington '{' before digits
    result = result.replace(/(^|[\s:：—\-–])(?:&amp;|&)+(?:\s*|&nbsp;)*(<[^>]+>)*\s*(\d+)/gu, '$1$2$3');

    // 2. Strip stray Remington closing braces ('द्व', 'द्व्') or closing brackets directly attached or across closing tags
    result = result.replace(/(\d+)(?:द्व[्]?)+/gu, '$1');
    result = result.replace(/(\d+)\s*(<\/[^>]+>)*(?:\s*|&nbsp;)*[\]}]+/gu, '$1$2');
    result = result.replace(/(\d+)[\]}]+/gu, '$1');

    // 3. Deduplicate Rupee markers and remove stray ₹/रुपये when preceded by रू./रु.
    result = result.replace(/(रू\.|रु\.|रुपये)\s*(?:₹|रुपये)\s*/gu, '$1 ');
    result = result.replace(/₹\s*/gu, '');

    // 4. Normalize Devanagari numerals to ASCII 0-9
    result = normalizeDevanagariDigits(result);

    // 5. Fix Remington-typed comma ('ए') between digits, after numbers, and after words
    while (/(\d)ए(\d)/u.test(result)) {
        result = result.replace(/(\d)ए(\d)/gu, '$1,$2');
    }
    result = result.replace(/(\d+)ए(?=\s|[\d\-]|$|\b|<|[.,;:—–\r\n])/gu, '$1,');
    result = result.replace(/(?:[\u0905-\u0939\u0958-\u0961][\u093E-\u094C\u0902\u0903\u094D]*)+ए(?=\s|[\r\n<\.,;:—\-–]|$|\b)/gu, (word) => {
        if (/(?:आ|ग|खा|दि|हु|चाहि|लि|न|भ|पि|कि|सो|रो|धो|लगा|बना|बता|पा|जा|ला|करा|दिखा|सुना|उठा|घटा|पहुंचा|पहना|चुका|लौटा|भुगता|बढ़ा|समझा|रखा|भेजा|स्वीकारा|दे|ले|रुप|रूप|मिला|भरा|दिखवा|बिका|कमा)ए$/u.test(word)) {
            return word;
        }
        return word.slice(0, -1) + ',';
    });

    // 6. Fix Remington-typed dot ('ण्' or bare 'ण') between digits (e.g. 06ण्11ण्2026 -> 06.11.2026, 845ण00 -> 845.00)
    while (/(\d)ण[्]?(\d)/u.test(result)) {
        result = result.replace(/(\d)ण[्]?(\d)/gu, '$1.$2');
    }

    // 7. Fix Remington-typed slash ('ध्' or bare 'ध') in dates or amounts (e.g. 06ध्11ध्2026 -> 06/11/2026, 05ध्12ध्2015 -> 05/12/2015, 15,000ध्- -> 15,000/-)
    while (/(\d)ध[्]?(\d)/u.test(result)) {
        result = result.replace(/(\d)ध[्]?(\d)/gu, '$1/$2');
    }
    result = result.replace(/(\d+)ध[्]?-/gu, '$1/-');
    result = result.replace(/(\d+)\/[–—]/gu, '$1/-');

    // 8. Fix trailing dot-dash or decimals (e.g. 15,000ण्00 -> 15,000.00, 300,000ण00 -> 300,000.00)
    result = result.replace(/(\d+)ण[्]?(00|-|\/-)/gu, '$1.$2');

    // 9. Fix "छह।", "छ।" / "छ" (Kruti Dev for "NA") after labels or before dates/loans
    result = result.replace(
        /(मोबाईल|मोबाइल|फ़ोन|फोन|सम्पर्क|संपर्क|Phone|Mobile)(?:[ \t]+(नं\.|नम्बर|नंबर|no\.|number))?[ \t]*[:：—\-–ः]+[ \t]*(?:छह|छ)[ध्\/\\]?[।.-]?[ \t]*/gui,
        (_, label, sub) => `${label}${sub ? ` ${sub}` : ''}:— N/A `
    );
    result = result.replace(/([:：—\-–ः]+)[ \t]*(?:छह|छ)[ध्\/\\]?[।.-]/gu, '$1 N/A');
    result = result.replace(/(?<=\s)(?:छह|छ)[ध्\/\\][।.-](?=\s)/gu, 'N/A');
    result = result.replace(/(से\s*)(?:छह|छ)[।.-]?(\s*ऋण)/gu, '$1N/A$2');
    result = result.replace(/(दिनांक\s*)(?:छह|छ)[।.-]?(\s*(?:को|तक|\/|\b))/gu, '$1N/A$2');

    // 10. Clean Remington corrupted branch acronym '।डब्ध' (AMC/k -> ADB)
    result = result.replace(/।डब्ध/gu, 'एडीबी');

    // 11. Clean stray 'कृ', empty district dashes, and dashes directly before pincodes or digits
    result = result.replace(/((?:जिला|state|city|dist|district)\s*)?कृ\s*(?=\d)/gui, (m, p) => p ? p : ' ');
    result = result.replace(/कृ\s*(?=\d)/gu, ' ');
    result = result.replace(/((?:जिला|state|city|dist|district)\s*)[—\-–]+\s*(?=\d)/gui, '$1');
    result = result.replace(/(^|[\s—\-–])[—\-–]+\s*(?=\d{6}\b)/gu, '$1');
    result = result.replace(/[—\-–]+\s*(?=\d{6}\b)/gu, '');

    // 12. Clean standalone blank placeholder 'कृ' / 'क्ष्कृ' while preserving words and abbreviations like 'कृ.'
    result = result.replace(/(?<=[:：—–-])(?:क्ष्)?कृ(?![\u0915-\u0939\u0902-\u0903\u094D.।\d])/gu, ' N/A');
    result = result.replace(
        /(?:क्ष्)?(?<![\u0915-\u0939\u0905-\u0914\u093E-\u094C\u0902])कृ(?![\u0915-\u0939\u0902-\u0903\u094D.।\d])/gu,
        'N/A'
    );

    // 13. Clean placeholder em-dashes and hyphens appearing where data was missing/blank
    result = result.replace(/(मोबाईल|मोबाइल|फ़ोन|फोन|सम्पर्क|संपर्क|Phone|Mobile)\s*(नं\.|नम्बर|नंबर|no\.|number)?\s*([:：]+[-—–]?)\s+[-—–]+(?![\s]*\d)\s*/gui, '$1 $2$3 N/A ');
    result = result.replace(/(रू\.\s*)[-—–]+(?=\s*(?:\/-|-|\b))/gu, '$1N/A');
    result = result.replace(/(दिनांक\s*)[-—–]+(?=\s*(?:को|तक|\/|\b))/gu, '$1N/A');
    result = result.replace(/(\(अखरे\s*)[-—–]+(?=\s*\))/gu, '$1N/A');
    result = result.replace(/(से\s*)[-—–]+(?=\s*ऋण)/gu, '$1N/A');
    result = result.replace(/((?:खाता\s*संख्या|खाता)\s*[:：]+[-—–]?)\s+[-—–]+(?![\s]*\d)\s*/gu, '$1 N/A ');
    result = result.replace(/—{2,}/gu, '—');

    // 14. Fix Remington typewriter ordinal corruption: 2दक -> 2nd
    result = result.replace(/(\d+)दक(?=[\s\r\n.,;:—–<>]|$)/gu, '$1nd');

    // 15. Fix Remington typewriter house number corruption: च्च च्न -> मकान नं.
    result = result.replace(/च्च\s*च्न(?:\s*नं\.?|\s*\.|\s*(?=\d)|\b)/gu, 'मकान नं. ');

    // 16. Ensure space between Hindi word and 6-digit pincode (e.g. बीकानेर334001 -> बीकानेर 334001)
    result = result.replace(/([\u0900-\u097F])(\d{6})(?=[^\d]|$)/gu, '$1 $2');

    // 17. Clean duplicate spaces before 6-digit pincode
    result = result.replace(/[ \t]{2,}(?=\d{6}\b)/gu, ' ');

    // 18. Fix common address typos: Wrad / ब्रद -> वार्ड
    result = result.replace(/(^|[\s—\-–])(?:Wrad|wrad|ब्रद)\s*(?=नं\.|नम्बर|नंबर|no\.)/gui, '$1वार्ड ');

    // 19. Fix female recipient relation when template has hardcoded 'पुत्र' after female honorifics
    result = result.replace(
        /((?:श्रीमती|Mrs\.?|Smt\.?|Wife)\s+[\u0900-\u097F\w]+(?:\s+[\u0900-\u097F\w]+)?\s+)पुत्र(?=\s+[\u0900-\u097F\w]+)/gu,
        '$1पत्नी'
    );
    result = result.replace(
        /((?:सुश्री|कुमारी|Miss|Ms\.?)\s+[\u0900-\u097F\w]+(?:\s+[\u0900-\u097F\w]+)?\s+)पुत्र(?=\s+[\u0900-\u097F\w]+)/gu,
        '$1पुत्री'
    );

    // 20. Clean any translated token variations that might leak into the final string
    result = result.replace(/(?:\s*__\s*(?:CMM_TOKEN|सीएमएम_टोकन|सीएमएम टोकन|सीएमएम|कोमाटोकन|CMMCOMMA|सीएमएमकोमा)\s*__\s*|\b(?:CMMCOMMA|सीएमएमकोमा|सीएमएम_टोकन|सीएमएम टोकन)\b)/gui, ', ');
    result = result.replace(/(?:\s*__\s*(?:DSHHYPHEN|डीएसएचहाइफ़न|डैशटोकन|हाइफ़नटोकन)\s*__\s*|\b(?:DSHHYPHEN|डीएसएचहाइफ़न|डैशटोकन|हाइफ़नटोकन)\b)/gui, ' - ');
    result = result.replace(/(?:\s*__\s*(?:SLHASLASH|एसएलएचस्लैश|स्लैशटोकन)\s*__\s*|\b(?:SLHASLASH|एसएलएचस्लैश|स्लैशटोकन)\b)/gui, ' / ');
    result = result.replace(/(?:\s*__\s*(?:CLNCOLON|सीएलएनकोलन|कोलनटोकन)\s*__\s*|\b(?:CLNCOLON|सीएलएनकोलन|कोलनटोकन)\b)/gui, ': ');

    return result;
}

/**
 * Shield numbers, amounts, dates, and account numbers with sans-serif font
 * ONLY in HTML text nodes, NEVER corrupting HTML tags or attributes (e.g. font-family: krutidev-010).
 */
export function shieldHtmlNumbers(html) {
    if (!html || typeof html !== 'string') return '';
    const parts = html.split(/(<[^>]+>)/g);
    for (let i = 0; i < parts.length; i += 2) {
        parts[i] = parts[i].replace(
            /(?<![a-zA-Z0-9])(?:\d+(?:[.,/-]\d+)*(?:\/-)?|N\/A|NA)(?![a-zA-Z0-9])/gu,
            '<span class="num-shield" style="font-family: sans-serif, Arial !important;">$&</span>'
        );
    }
    return parts.join('');
}
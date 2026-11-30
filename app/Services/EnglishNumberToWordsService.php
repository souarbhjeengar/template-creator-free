<?php

namespace App\Services;

class EnglishNumberToWordsService
{
    protected const ONES = [
        0 => 'Zero',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
    ];

    protected const TENS = [
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety',
    ];

    /**
     * Convert an amount into Indian English currency words (e.g. "Rupees Five Lakh Only").
     */
    public function convert(mixed $amount, bool $withSuffix = true): string
    {
        if ($amount === null || trim((string) $amount) === '') {
            return '—';
        }

        $cleanAmount = (string) $amount;
        $cleanAmount = str_replace([',', ' ', '₹', '$'], '', $cleanAmount);

        if (! is_numeric($cleanAmount)) {
            return '—';
        }

        $floatVal = (float) $cleanAmount;
        if ($floatVal < 0) {
            return '—';
        }

        $parts = explode('.', number_format($floatVal, 2, '.', ''));
        $rupees = (int) $parts[0];
        $paise = isset($parts[1]) ? (int) $parts[1] : 0;

        if ($rupees === 0 && $paise === 0) {
            return $withSuffix ? 'Zero Rupees Only' : 'Zero';
        }

        $rupeeWords = $rupees > 0 ? $this->integerToWords($rupees) : '';
        $paiseWords = $paise > 0 ? $this->integerToWords($paise) : '';

        if (! $withSuffix) {
            $resultParts = [];
            if ($rupeeWords !== '') {
                $resultParts[] = $rupeeWords;
            }
            if ($paiseWords !== '') {
                $resultParts[] = "and {$paiseWords} Paise";
            }
            return implode(' ', $resultParts);
        }

        $result = '';
        if ($rupees === 1) {
            $result = "Rupee One";
        } elseif ($rupees > 1) {
            $result = "Rupees {$rupeeWords}";
        }

        if ($paise > 0) {
            $paiseUnit = $paise === 1 ? 'Paisa' : 'Paise';
            if ($result !== '') {
                $result .= " and {$paiseWords} {$paiseUnit}";
            } else {
                $result = "{$paiseWords} {$paiseUnit}";
            }
        }

        return "{$result} Only";
    }

    /**
     * Convert an integer using the Indian numbering system (Crore, Lakh, Thousand, Hundred).
     */
    public function integerToWords(int $number): string
    {
        if ($number === 0) {
            return self::ONES[0];
        }

        if ($number < 20) {
            return self::ONES[$number];
        }

        if ($number < 100) {
            $ten = (int) ($number / 10) * 10;
            $rem = $number % 10;
            return self::TENS[$ten] . ($rem > 0 ? ' ' . self::ONES[$rem] : '');
        }

        $words = [];

        // Arab: 100,00,00,000 (10^9)
        if ($number >= 1000000000) {
            $arab = (int) ($number / 1000000000);
            $words[] = $this->integerToWords($arab) . ' Arab';
            $number %= 1000000000;
        }

        // Crore: 1,00,00,000 (10^7)
        if ($number >= 10000000) {
            $crore = (int) ($number / 10000000);
            $words[] = $this->integerToWords($crore) . ' Crore';
            $number %= 10000000;
        }

        // Lakh: 1,00,000 (10^5)
        if ($number >= 100000) {
            $lakh = (int) ($number / 100000);
            $words[] = $this->integerToWords($lakh) . ' Lakh';
            $number %= 100000;
        }

        // Thousand: 1,000 (10^3)
        if ($number >= 1000) {
            $thousand = (int) ($number / 1000);
            $words[] = $this->integerToWords($thousand) . ' Thousand';
            $number %= 1000;
        }

        // Hundred: 100 (10^2)
        if ($number >= 100) {
            $hundred = (int) ($number / 100);
            $words[] = self::ONES[$hundred] . ' Hundred';
            $number %= 100;
        }

        // Remainder: 1 to 99
        if ($number > 0) {
            if ($number < 20) {
                $words[] = self::ONES[$number];
            } else {
                $ten = (int) ($number / 10) * 10;
                $rem = $number % 10;
                $words[] = self::TENS[$ten] . ($rem > 0 ? ' ' . self::ONES[$rem] : '');
            }
        }

        return implode(' ', $words);
    }
}

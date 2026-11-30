<?php

namespace app\components\helpers;

use NumberFormatter;
use Numbers_Words;
use Yii;

class CurrencyHelper
{
    public static function format($value, $currency = null)
    {
        return Yii::$app->formatter->asCurrency($value, $currency, [
            NumberFormatter::MIN_FRACTION_DIGITS => 0,
            NumberFormatter::MAX_FRACTION_DIGITS => 0,
        ]);
    }

    public static function formatAsString($value)
    {
        $numberWords = new Numbers_Words();
        return $numberWords->toCurrency($value, 'ru') . (strpos($value, '.') === false ? ' 00 копеек' : '');
    }

    public static  function moneyToWords(float $amount, string $currency = 'RUB'): string
    {
        $currencies = [
            'RUB' => [
                'int'  => ['рубль', 'рубля', 'рублей'],
                'frac' => ['копейка', 'копейки', 'копеек'],
                'fracFeminine' => true,
            ],
            'USD' => [
                'int'  => ['доллар', 'доллара', 'долларов'],
                'frac' => ['цент', 'цента', 'центов'],
                'fracFeminine' => false,
            ],
            'EUR' => [
                'int'  => ['евро', 'евро', 'евро'],
                'frac' => ['цент', 'цента', 'центов'],
                'fracFeminine' => false,
            ],
        ];

        $curr = $currencies[$currency] ?? $currencies['RUB'];

        // Разделяем рубли и копейки
        $amount   = round($amount, 2);
        $intPart  = (int) $amount;
        $fracPart = (int) round(($amount - $intPart) * 100);

        $ones = ['', 'один', 'два', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять',
            'десять', 'одиннадцать', 'двенадцать', 'тринадцать', 'четырнадцать', 'пятнадцать',
            'шестнадцать', 'семнадцать', 'восемнадцать', 'девятнадцать'];

        $onesFem = ['', 'одна', 'две', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять',
            'десять', 'одиннадцать', 'двенадцать', 'тринадцать', 'четырнадцать', 'пятнадцать',
            'шестнадцать', 'семнадцать', 'восемнадцать', 'девятнадцать'];

        $tens = ['', '', 'двадцать', 'тридцать', 'сорок', 'пятьдесят',
            'шестьдесят', 'семьдесят', 'восемьдесят', 'девяносто'];

        $hundreds = ['', 'сто', 'двести', 'триста', 'четыреста', 'пятьсот',
            'шестьсот', 'семьсот', 'восемьсот', 'девятьсот'];

        $groups = [
            [['', '', ''],                         false],  // единицы
            [['тысяча', 'тысячи', 'тысяч'],        true],   // тысячи (жен. род)
            [['миллион', 'миллиона', 'миллионов'], false],  // миллионы
            [['миллиард', 'миллиарда', 'миллиардов'], false], // миллиарды
            [['триллион', 'триллиона', 'триллионов'], false], // триллионы
        ];

        $pluralForm = function (int $n, array $forms): string {
            $n  = abs($n) % 100;
            $n1 = $n % 10;
            if ($n > 10 && $n < 20) return $forms[2];
            if ($n1 === 1)           return $forms[0];
            if ($n1 >= 2 && $n1 <= 4) return $forms[1];
            return $forms[2];
        };

        $chunkToWords = function (int $chunk, bool $feminine) use ($ones, $onesFem, $tens, $hundreds): string {
            $parts = [];
            $h    = intdiv($chunk, 100);
            $rest = $chunk % 100;
            $t    = intdiv($rest, 10);
            $o    = $rest % 10;

            if ($h) $parts[] = $hundreds[$h];

            if ($rest < 20) {
                $word = $feminine ? $onesFem[$rest] : $ones[$rest];
                if ($word) $parts[] = $word;
            } else {
                if ($t) $parts[] = $tens[$t];
                if ($o) $parts[] = $feminine ? $onesFem[$o] : $ones[$o];
            }

            return implode(' ', $parts);
        };

        $numberToWords = function (int $number, bool $feminine) use ($groups, $chunkToWords, $pluralForm): string {
            if ($number === 0) return 'ноль';

            $chunks = [];
            $tmp = $number;
            while ($tmp > 0) {
                $chunks[] = $tmp % 1000;
                $tmp = intdiv($tmp, 1000);
            }

            $parts = [];
            foreach (array_reverse($chunks, true) as $i => $chunk) {
                if ($chunk === 0) continue;
                [$unitForms, $isFeminine] = $groups[$i];

                // На нулевой группе используем род самого числа (для копеек)
                $useFeminine = ($i === 0) ? $feminine : $isFeminine;
                $words = $chunkToWords($chunk, $useFeminine);

                if ($i > 0) {
                    $unit    = $pluralForm($chunk, $unitForms);
                    $parts[] = trim("$words $unit");
                } else {
                    $parts[] = $words;
                }
            }

            return implode(' ', $parts);
        };

        // Формируем строку
        $intWords  = $numberToWords($intPart, false);              // рубли — мужской род
        $intUnit   = $pluralForm($intPart, $curr['int']);

        $fracWords = $numberToWords($fracPart, $curr['fracFeminine']); // копейки — женский
        $fracUnit  = $pluralForm($fracPart, $curr['frac']);

        $fracStr   = sprintf('%02d', $fracPart);                   // всегда две цифры

        return ucfirst("$intWords $intUnit $fracStr $fracUnit");
    }

    public static function formatAsCurrency($number, $decimals = 2, $decimalSeparator = '.', $thousandsSeparator = ' ')
    {
        return number_format($number, $decimals, $decimalSeparator, $thousandsSeparator);
    }
}
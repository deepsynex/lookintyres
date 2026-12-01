<?php

namespace App\Feed;

/**
 * Finds a tyre size in free search text, however it is typed: 205/55R16, 205/55/16, 205\55\16,
 * 205\5516, 205-55-16, 205 55 16, 205 5516, 20555R16, 2055516, 205/55 ZR16 ... and returns it as
 * "205/55R16" (for filter[size]) plus the rest of the text (still searched as words).
 * Width 120–399, ratio 20–95 in steps of 5, rim 10–24 (optionally .5), so item codes are not taken
 * for sizes (no item code has exactly 7 digits).
 */
final class SizeSearch
{
    private const PATTERN = '~(?<![\d.])(1[2-9]\d|[23]\d\d)\s*[/\\\\\-\s]?\s*([2-9][05])\s*(?:Z?R|[/\\\\\-\s])?\s*((?:1\d|2[0-4])(?:\.5)?)(?![\d.])~i';

    /** @return array{0: ?string, 1: string} [size like "205/55R16" or null, the remaining text] */
    public static function split(string $text): array
    {
        if (! preg_match(self::PATTERN, $text, $m, PREG_OFFSET_CAPTURE)) {
            return [null, trim($text)];
        }

        $size = $m[1][0].'/'.$m[2][0].'R'.$m[3][0];
        $rest = substr($text, 0, $m[0][1]).' '.substr($text, $m[0][1] + strlen($m[0][0]));

        return [$size, trim(preg_replace('/\s+/', ' ', $rest))];
    }
}

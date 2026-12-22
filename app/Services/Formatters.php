<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use DateTimeInterface;

class Formatters
{
    private const CARD_MONTH_ABBR = [
        1 => 'Jan.',
        2 => 'Feb.',
        3 => 'Mar.',
        4 => 'Apr.',
        5 => 'May',
        6 => 'Jun.',
        7 => 'Jul.',
        8 => 'Aug.',
        9 => 'Sep.',
        10 => 'Oct.',
        11 => 'Nov.',
        12 => 'Dec.',
    ];

    /**
     * Return [cleaned_input, zero_padded_code] for flexible iHOMIS lookup.
     *
     * @return array{0: string, 1: string}
     */
    public static function normalizeHospitalNumber(string $raw, int $padLength = 15): array
    {
        $cleaned = trim($raw);
        if ($cleaned === '') {
            return ['', ''];
        }

        $digitsOnly = ltrim($cleaned, '0');
        if ($digitsOnly === '') {
            $digitsOnly = '0';
        }

        if (ctype_digit($cleaned) && strlen($cleaned) < $padLength) {
            $padded = str_pad($cleaned, $padLength, '0', STR_PAD_LEFT);
        } elseif (ctype_digit($digitsOnly) && strlen($digitsOnly) <= $padLength) {
            $padded = str_pad($digitsOnly, $padLength, '0', STR_PAD_LEFT);
        } else {
            $padded = $cleaned;
        }

        return [$cleaned, $padded];
    }

    /**
     * Parse YYYY-MM-DD, MM/DD/YYYY, YYYY/MM/DD, or DateTimeInterface into a date.
     */
    public static function parseIsoDate(string|DateTimeInterface|null $value): ?CarbonImmutable
    {
        if ($value === null) {
            return null;
        }
        if ($value instanceof DateTimeInterface) {
            return CarbonImmutable::instance($value)->startOfDay();
        }

        $text = trim($value);
        if ($text === '') {
            return null;
        }

        $prefix = substr($text, 0, 10);
        foreach (['Y-m-d', 'm/d/Y', 'Y/m/d'] as $fmt) {
            try {
                $parsed = CarbonImmutable::createFromFormat("!{$fmt}", $prefix);
                if ($parsed !== false && $parsed->format($fmt) === $prefix) {
                    return $parsed->startOfDay();
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }

    /**
     * Compute integer years and display string such as '11 Y/O', '6 M/O', or '12 D/O'.
     *
     * @return array{0: int|null, 1: string}
     */
    public static function computeAgeParts(
        string|DateTimeInterface|null $birthDateVal,
        ?CarbonImmutable $refDate = null,
    ): array {
        $bdate = self::parseIsoDate($birthDateVal);
        if ($bdate === null) {
            return [null, ''];
        }

        $today = ($refDate ?? CarbonImmutable::today())->startOfDay();
        if ($bdate->greaterThan($today)) {
            return [0, '0 D/O'];
        }

        $years = $today->year - $bdate->year
            - (($today->month < $bdate->month || ($today->month === $bdate->month && $today->day < $bdate->day)) ? 1 : 0);

        if ($years >= 1) {
            return [$years, "{$years} Y/O"];
        }

        $months = ($today->year - $bdate->year) * 12 + ($today->month - $bdate->month);
        if ($today->day < $bdate->day) {
            $months -= 1;
        }
        if ($months >= 1) {
            return [0, "{$months} M/O"];
        }

        $days = (int) $bdate->diffInDays($today);

        return [0, "{$days} D/O"];
    }

    /**
     * Format 'DELA CRUZ, JR.' when suffix is present, otherwise 'DELA CRUZ'.
     */
    public static function formatLastNameWithSuffix(string $last, string $suffix = ''): string
    {
        $l = mb_strtoupper(trim($last));
        $s = mb_strtoupper(trim($suffix));

        if ($l !== '' && $s !== '') {
            return "{$l}, {$s}";
        }

        return $l !== '' ? $l : $s;
    }

    /**
     * Format 'JEE ANTONETTE B. JOSEPH' or 'JUAN S. DELA CRUZ, JR.' for inline consent/agreement text.
     */
    public static function formatFullNameInline(
        string $first,
        string $middle = '',
        string $last = '',
        string $suffix = '',
    ): string {
        $f = mb_strtoupper(trim($first));
        $m = mb_strtoupper(trim($middle));
        $lastPart = self::formatLastNameWithSuffix($last, $suffix);

        $parts = [];
        if ($f !== '') {
            $parts[] = $f;
        }
        if ($m !== '') {
            $parts[] = mb_substr($m, 0, 1).'.';
        }
        if ($lastPart !== '') {
            $parts[] = $lastPart;
        }

        return implode(' ', $parts);
    }

    /**
     * Format patient name for RMH-ADS-F02 Hospital Card.
     */
    public static function formatCardName(
        string $first,
        string $middle = '',
        string $last = '',
        string $suffix = '',
    ): string {
        $f = trim($first);
        $m = trim($middle);
        $l = trim($last);
        $s = trim($suffix);

        $lastPart = ($l !== '' && $s !== '') ? "{$l}, {$s}" : ($l !== '' ? $l : $s);

        $parts = [];
        if ($f !== '') {
            $parts[] = $f;
        }
        if ($m !== '') {
            $parts[] = mb_strtoupper(mb_substr($m, 0, 1)).'.';
        }
        if ($lastPart !== '') {
            $parts[] = $lastPart;
        }

        return mb_convert_case(implode(' ', $parts), MB_CASE_TITLE, 'UTF-8');
    }

    /**
     * Format a date like 'Feb. 14, 1996' or 'Dec. 02, 2026' for RMH-ADS-F02.
     */
    public static function formatCardDate(string|DateTimeInterface|null $value): string
    {
        $d = self::parseIsoDate($value);
        if ($d === null) {
            return '';
        }

        $abbr = self::CARD_MONTH_ABBR[$d->month];

        return sprintf('%s %02d, %d', $abbr, $d->day, $d->year);
    }

    /**
     * Return uppercase ordinal day like '1ST', '2ND', '3RD', '11TH', '22ND'.
     */
    public static function formatOrdinalDay(int $day): string
    {
        $mod100 = $day % 100;
        if ($mod100 >= 11 && $mod100 <= 13) {
            $suffix = 'TH';
        } else {
            $suffix = match ($day % 10) {
                1 => 'ST',
                2 => 'ND',
                3 => 'RD',
                default => 'TH',
            };
        }

        return "{$day}{$suffix}";
    }

    /**
     * Return formatted date components for all 6 forms.
     *
     * @return array{iso: string, month: string, day: string, year: string, mmddyyyy: string, card_date: string}
     */
    public static function formatAdmissionDateParts(?string $dateStr = null): array
    {
        $parsed = self::parseIsoDate($dateStr) ?? CarbonImmutable::today();

        return [
            'iso' => $parsed->format('Y-m-d'),
            'month' => strtoupper($parsed->format('F')),
            'day' => self::formatOrdinalDay($parsed->day),
            'year' => $parsed->format('Y'),
            'mmddyyyy' => $parsed->format('m/d/Y'),
            'card_date' => self::formatCardDate($parsed),
        ];
    }

    /**
     * Combine ward/room fields cleanly without redundant separators.
     */
    public static function formatWardRoom(
        ?string $wardCode = null,
        ?string $wardName = null,
        ?string $roomName = null,
    ): string {
        $code = mb_strtoupper(trim((string) $wardCode));
        $name = mb_strtoupper(trim((string) $wardName));
        $room = mb_strtoupper(trim((string) $roomName));

        $primary = $code !== '' ? $code : $name;
        if ($primary !== '' && $room !== '' && $room !== $primary) {
            return "{$primary} / {$room}";
        }

        return $primary !== '' ? $primary : $room;
    }
}

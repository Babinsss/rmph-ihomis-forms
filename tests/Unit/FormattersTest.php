<?php

namespace Tests\Unit;

use App\Services\Formatters;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class FormattersTest extends TestCase
{
    public function test_normalize_hospital_number(): void
    {
        $this->assertSame(['131506', '000000000131506'], Formatters::normalizeHospitalNumber('131506', 15));
        $this->assertSame(['000000000131506', '000000000131506'], Formatters::normalizeHospitalNumber('000000000131506', 15));
        $this->assertSame(['', ''], Formatters::normalizeHospitalNumber('  ', 15));
    }

    public function test_compute_age_parts(): void
    {
        $ref = CarbonImmutable::create(2026, 12, 2);
        $this->assertSame([11, '11 Y/O'], Formatters::computeAgeParts('2015-05-10', $ref));
        $this->assertSame([0, '8 M/O'], Formatters::computeAgeParts('2026-04-01', $ref));
        $this->assertSame([0, '12 D/O'], Formatters::computeAgeParts('2026-11-20', $ref));
    }

    public function test_name_and_date_formatting(): void
    {
        $this->assertSame('JEE ANTONETTE B. JOSEPH', Formatters::formatFullNameInline('jee antonette', 'burgos', 'joseph'));
        $this->assertSame('JUAN S. DELA CRUZ, JR.', Formatters::formatFullNameInline('juan', 'santos', 'dela cruz', 'jr.'));
        $this->assertSame('DELA CRUZ, JR.', Formatters::formatLastNameWithSuffix('dela cruz', 'jr.'));
        $this->assertSame('DELA CRUZ', Formatters::formatLastNameWithSuffix('dela cruz', ''));
        $this->assertSame('JAMES LEBRON', Formatters::formatFullNameInline('james', '', 'lebron'));
        $this->assertSame('James Lebron', Formatters::formatCardName('james', '', 'lebron'));
        $this->assertSame('Juan S. Dela Cruz, Jr.', Formatters::formatCardName('juan', 'santos', 'dela cruz', 'jr.'));
        $this->assertSame('Feb. 14, 1996', Formatters::formatCardDate('1996-02-14'));
        $this->assertSame('1ST', Formatters::formatOrdinalDay(1));
        $this->assertSame('2ND', Formatters::formatOrdinalDay(2));
        $this->assertSame('3RD', Formatters::formatOrdinalDay(3));
        $this->assertSame('11TH', Formatters::formatOrdinalDay(11));
        $this->assertSame('22ND', Formatters::formatOrdinalDay(22));

        $parts = Formatters::formatAdmissionDateParts('2026-12-02');
        $this->assertSame('DECEMBER', $parts['month']);
        $this->assertSame('2ND', $parts['day']);
        $this->assertSame('2026', $parts['year']);
        $this->assertSame('12/02/2026', $parts['mmddyyyy']);
        $this->assertSame('Dec. 02, 2026', $parts['card_date']);
    }

    public function test_format_ward_room(): void
    {
        $this->assertSame('PW', Formatters::formatWardRoom('PW', 'PEDIATRIC WARD', ''));
        $this->assertSame('MW / BED 4', Formatters::formatWardRoom('MW', 'MEDICAL WARD', 'BED 4'));
    }
}

<?php

namespace Tests\Unit;

use App\Services\IhomisClient;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class IhomisClientTest extends TestCase
{
    public function test_validate_readonly_sql_allows_select(): void
    {
        IhomisClient::validateReadonlySql('SELECT hpercode FROM hperson WHERE hpercode = ?');
        $this->assertTrue(true);
    }

    #[DataProvider('forbiddenSqlProvider')]
    public function test_validate_readonly_sql_blocks_mutations(string $badSql): void
    {
        $this->expectException(InvalidArgumentException::class);
        IhomisClient::validateReadonlySql($badSql);
    }

    /**
     * @return array<int, array{0: string}>
     */
    public static function forbiddenSqlProvider(): array
    {
        return [
            ["UPDATE hperson SET patlast = 'X'"],
            ['DELETE FROM hperson'],
            ["INSERT INTO hperson VALUES ('1')"],
            ['SELECT * FROM hperson; DROP TABLE hperson'],
            ["SELECT * FROM hperson INTO OUTFILE '/tmp/x'"],
        ];
    }

    public function test_demo_patient_lookup_with_and_without_leading_zeros(): void
    {
        config(['ihomis.db_mode' => 'demo']);
        $client = new IhomisClient();

        $pShort = $client->findPatient('131506');
        $pFull = $client->findPatient('000000000131506');

        $this->assertNotNull($pShort);
        $this->assertNotNull($pFull);
        $this->assertSame('000000000131506', $pShort['hospital_number']);
        $this->assertSame('JOSEPH', $pShort['last_name']);
        $this->assertSame('JEE ANTONETTE', $pShort['first_name']);
        $this->assertSame('BURGOS', $pShort['middle_name']);
        $this->assertSame('FEMALE', $pShort['sex']);
        $this->assertSame('CHILD', $pShort['civil_status']);
        $this->assertSame('PW', $pShort['ward_room']);
        $this->assertSame('2026-011842', $pShort['case_number']);
        $this->assertSame('FILIPINO', $pShort['nationality']);
        $this->assertSame('ROMAN CATHOLIC', $pShort['religion']);
        $this->assertSame('ANTONIO JOSEPH', $pShort['father_name']);
        $this->assertSame('MARIA BURGOS', $pShort['mother_name']);

        $pCard = $client->findPatient('121425');
        $this->assertNotNull($pCard);
        $this->assertSame('James Lebron', $pCard['card_name']);
        $this->assertSame('Panay', $pCard['permanent_address']);
        $this->assertSame('Feb. 14, 1996', $pCard['birth_date_card']);

        $this->assertNull($client->findPatient('999999999'));
    }
}

<?php

namespace Tests\Unit;

use App\Services\ExcelExporter;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class ExcelExporterTest extends TestCase
{
    public function test_build_filled_workbook_contains_all_sheets_and_logos(): void
    {
        $exporter = new ExcelExporter();
        $payload = [
            'hospital_number' => '000000000131506',
            'case_number' => '2026-011842',
            'last_name' => 'JOSEPH',
            'first_name' => 'JEE ANTONETTE',
            'middle_name' => 'BURGOS',
            'suffix' => 'JR.',
            'age' => '11 Y/O',
            'sex' => 'FEMALE',
            'civil_status' => 'CHILD',
            'ward_room' => 'PW',
            'birth_date' => '2015-05-10',
            'birth_date_card' => 'May 10, 2015',
            'birth_place' => 'ROXAS CITY, CAPIZ',
            'nationality' => 'FILIPINO',
            'religion' => 'ROMAN CATHOLIC',
            'father_name' => 'ANTONIO JOSEPH',
            'father_address' => 'Roxas City, Capiz',
            'mother_name' => 'MARIA BURGOS',
            'mother_address' => 'Roxas City, Capiz',
            'address_street' => '',
            'address_barangay' => '',
            'address_city' => 'Roxas City',
            'address_province' => 'Capiz',
            'permanent_address' => 'Roxas City, Capiz',
            'admitting_staff' => 'MARY ROSE A. ALEJAGA',
            'admission_date' => '2026-12-02',
            'stretcher_location' => 'STRETCHER/BENCH',
            'hospital_address' => 'RMPH',
            'guardian' => '',
        ];

        $xlsxBytes = $exporter->buildFilledWorkbook($payload, public_path('assets'));
        $this->assertGreaterThan(5000, strlen($xlsxBytes));

        $tmpFile = tempnam(sys_get_temp_dir(), 'rmph_test_');
        $this->assertNotFalse($tmpFile);
        $xlsxPath = $tmpFile.'.xlsx';
        @unlink($tmpFile);
        file_put_contents($xlsxPath, $xlsxBytes);

        try {
            $spreadsheet = IOFactory::load($xlsxPath);
            $expectedSheets = [
                'INPUT',
                'RMH-ADS-F01',
                'GENERAL-CONSENT',
                'RMH-ADS-F04',
                'RMH-ADS-F05',
                'RMH-ADS-F06',
                'RMH-ADS-F07',
                'RMH-ADS-F11',
                'RMH-ADS-F02',
            ];
            $this->assertSame($expectedSheets, $spreadsheet->getSheetNames());

            $wsIn = $spreadsheet->getSheetByName('INPUT');
            $this->assertNotNull($wsIn);
            $this->assertSame('JOSEPH', $wsIn->getCell('B2')->getValue());
            $this->assertSame('JEE ANTONETTE', $wsIn->getCell('B3')->getValue());
            $this->assertSame('BURGOS', $wsIn->getCell('B4')->getValue());
            $this->assertSame('11 Y/O', $wsIn->getCell('B5')->getValue());
            $this->assertSame('FEMALE', $wsIn->getCell('B6')->getValue());
            $this->assertSame('CHILD', $wsIn->getCell('B7')->getValue());
            $this->assertSame('PW', $wsIn->getCell('B8')->getValue());
            $this->assertSame('000000000131506', $wsIn->getCell('B9')->getValue());
            $this->assertSame('JEE ANTONETTE B. JOSEPH, JR.', $wsIn->getCell('B10')->getValue());
            $this->assertSame('Jee Antonette B. Joseph, Jr.', $wsIn->getCell('B21')->getValue());
            $this->assertSame('2026-011842', $wsIn->getCell('B23')->getValue());
            $this->assertSame('FILIPINO', $wsIn->getCell('B29')->getValue());
            $this->assertSame('ROMAN CATHOLIC', $wsIn->getCell('B30')->getValue());
            $this->assertEmpty($wsIn->getCell('B43')->getValue());
            $this->assertEmpty($wsIn->getCell('B47')->getValue());
            $this->assertSame('05/10/2015', $wsIn->getCell('B55')->getValue());
            $this->assertEmpty($wsIn->getCell('B56')->getValue());
            $this->assertSame('JR.', $wsIn->getCell('B57')->getValue());

            $wsGc = $spreadsheet->getSheetByName('GENERAL-CONSENT');
            $this->assertNotNull($wsGc);
            $this->assertSame('INFORMATION REGISTRATION AND GENERAL CONSENT', $wsGc->getCell('A5')->getValue());
            $this->assertEmpty($wsGc->getCell('C9')->getValue());
            $this->assertSame('=INPUT!B56', $wsGc->getCell('G9')->getValue());
            $this->assertSame('=IF(TRIM(INPUT!B57)="",INPUT!B2,IF(TRIM(INPUT!B2)="",INPUT!B57,INPUT!B2&", "&INPUT!B57))', $wsGc->getCell('C10')->getValue());
            $this->assertSame('JOSEPH, JR.', $wsGc->getCell('C10')->getCalculatedValue());
            $this->assertSame('=INPUT!B55', $wsGc->getCell('C12')->getValue());
            $this->assertSame('=INPUT!B36', $wsGc->getCell('H12')->getValue());

            $wsF01 = $spreadsheet->getSheetByName('RMH-ADS-F01');
            $this->assertNotNull($wsF01);
            $this->assertSame("Rev No\n01", $wsF01->getCell('H1')->getValue());
            $this->assertSame('Case No: ', $wsF01->getCell('G5')->getValue());
            $this->assertSame('=IF(TRIM(INPUT!B57)="",INPUT!B2,IF(TRIM(INPUT!B2)="",INPUT!B57,INPUT!B2&", "&INPUT!B57))', $wsF01->getCell('A7')->getValue());
            $this->assertSame('JOSEPH, JR.', $wsF01->getCell('A7')->getCalculatedValue());
            $this->assertSame('Relation to Patient', $wsF01->getCell('D19')->getValue());
            $this->assertSame('Address', $wsF01->getCell('F19')->getValue());
            $this->assertSame('Signature', $wsF01->getCell('H19')->getValue());
            $this->assertSame('Patient Information Verified and Updated (if necessary) by:', $wsF01->getCell('A20')->getValue());
            $this->assertSame('Admitting Clerk', $wsF01->getCell('A21')->getValue());
            $this->assertSame('=INPUT!B11', $wsF01->getCell('A22')->getValue());
            $this->assertEmpty($wsF01->getCell('G22')->getValue());
            $this->assertSame('Signature over Printed Name', $wsF01->getCell('A23')->getValue());
            $this->assertSame('Date and Time', $wsF01->getCell('G23')->getValue());
            $this->assertSame('FOR ADMISSION:', $wsF01->getCell('A25')->getValue());
            $this->assertSame('ER Nurse on Duty:', $wsF01->getCell('F37')->getValue());

            foreach (array_slice($expectedSheets, 1) as $sheetName) {
                $ws = $spreadsheet->getSheetByName($sheetName);
                $this->assertNotNull($ws);
                $this->assertCount(2, $ws->getDrawingCollection());
            }
        } finally {
            @unlink($xlsxPath);
        }
    }
}

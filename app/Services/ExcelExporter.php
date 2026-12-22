<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelExporter
{
    private const F05_ITEMS = [
        [
            '1. You have the right to receive considerate, respectful and compassionate health care in a safe setting regardless of your age, sex, gender, religion, ethnicity, political affiliation, disability or capacity to pay free from all forms of abuse, neglect, or ill treatment.',
            'May ara ka sang kinamatarong nga makabaton sang konsiderasyon, respeto kag mapinalanggaon nga pag bulong sa hilway nga pasilidad sang ikaayong lawas bisan ano pa ang imo edad, babaye kaman ukon lalaki, ano man ang imo relihiyon kag lahi, partido-politikal, pisikal nga kondisyon kag kapasidad nga mag bayad kag hilway sa nanari-sari nga pag-abuso, pagpabaya kag malain nga pangtrato.',
        ],
        [
            '2. You have the right to be assigned to a competent doctor/resident physician and be told of the names of all health care team members who are qualified to provide diagnosis, treatment and medical advice. Likewise, you have the right to know your hospital and physician fees and receive information about the possibility of financial assistance.',
            'May ara ka kinamatarong nga ma tugyan sa masaligan nga doktor kag mahibaloan ang mga pangalan sang tanan nga miyembro sang mga ga serbisyo para sa ikaayong lawas nga kwalipikado nga mag diagnose, magbulong kag maghatag sang medical nga impormasyon. Kasubong man, may ara ka sang kinamatarong para mabalan ang imo nga balayran sa ospital kag sa doktor kag makabaton sang impormasyon parti sa posibilidad sang pinansyal nga bulig.',
        ],
        [
            '3. You have the right to notify a family member or person of your choice and your chosen doctor of your admission to the hospital.',
            'May ara ka sang kinamatarong para pahibaluon ang imo pamilya ukon ang imo ginasaligan nga tawo o kakilala kag ang imo nga ginpili nga doktor sa imo pagpa-admit sa ospital.',
        ],
        [
            "4. You have the right to have someone remain with you during your hospital stay unless it compromises your or others' rights, safety or health.",
            'May ara ka sang kinamatarong nga updan sa tion sang imo pagka-ospital maluwas lamang kong ini maka kompromiso sa imo, sa kinamatarong sang iban nga pasyente kag sa ikaayong lawas.',
        ],
        [
            '5. You have the right to exercise your spiritual and cultural beliefs within the capacity and rules of the hospital/medical center.',
            'May ara ka sang kinamatarong nga ipabutyag kag padayunon ang imo ispiritwal kag kultural nga pagtu-o nga nagakaigo sa kapasidad kag patakaran sang ospital.',
        ],
        [
            '6. You have the right to be informed and give consent before any non-emergency procedure or research/experiment or to refuse such.',
            'May kinamatarong ka nga pahibaluon kag mag hatag sang pahanugot antis mapaidalom sa indi insigida nga proseso, pagpanalawsaw ukon eksperemento, ukon mag balibad.',
        ],
        [
            '7. You have the right to privacy and confidentiality of your medical records according to laws, as well as in care discussions, examinations, and treatments and the right to see or get a copy of your medical records except those records restricted by law.',
            'May ara ka sang kinamatarong pang pribado para sa imo mga medical-rekord nga nahisuno sa layi, amo man sa mga pag-istorya sa maid-id na pagtatap, eksaminasyon kag pagbulong kag ang kinamatarong nga makakuha sang kopya sang imo medikal-rekord maluwas sa rekord nga naga lapas sa layi.',
        ],
        [
            '8. You may request for an escort during physical examinations.',
            'Pwede ikaw ka pangabay sang kaupod sa ti-on sang pisikal nga eksaminasyon.',
        ],
        [
            '9. You have the right to be represented by someone (assignee) to decide on your behalf when the circumstances warrant.',
            'May kinamatarong ka nga masagal-ihan sang iban para mag-desisyon para sa imo kaugalingon kung kinahanglanon.',
        ],
        [
            '10. You have the right to ask about and be informed of the process and express grievances without fear of recrimination or reprisal. You are encouraged to speak directly to the health care provider involved in your care.',
            'May ara ka sang kinamatarong para pahibaluon kag mag pamangkot na hanungod sang proseso kag mag pautwas sang reklamo nga wala kahadlok nga akusahan kag pwersahon. Gina palig-on ikaw nga mag istorya diretso sa naga hatag sang serbisyo sa imo pagpabulong.',
        ],
    ];

    private const F06_ITEMS = [
        [
            '1. Provide accurate and complete information which the health professionals require pertaining to my health.',
            'Magahatag sang husto kag kumpleto nga impormasyon nga kinahanglan sang mga nagaserbisyo para sa ika-ayong lawas kag sang iban pa nga otoridad.',
        ],
        [
            '2. Ensure that I fully understand all procedures and treatments before deciding on it.',
            'Magasigurado nga na intidihan ko ang tanan nga pamaagi, maid-id nga paglantaw kag pagbulong nga gin pahibalo sang mga naga serbisyo para sa ika-ayong lawas antis mag desisyon nga batunon ini.',
        ],
        [
            '3. Accept all the consequences that have been properly explained to me.',
            'Magabaton sang tanan nga pwede nga matabo tungod sang akon mga desisyon pagkatapos nga mapa athag ini sang maayo sang mga naga serbisyo para sa ikaayong-lawas.',
        ],
        [
            '4. Follow the prescribed and agreed treatment plan and conscientiously comply with all instructions for my benefit.',
            'Maga sunod sa gin plastar kag gin kasugtan nga pag-bulong kag sundon ang tanan nga patakaran para akon nga kaayuhan.',
        ],
        [
            "5. Give consideration for the rights of other patients and healthcare providers by following all hospital rules and regulation concerning ethical and respect to other's privacy.",
            'Magahatag sang importansya sa mga kinamatarong sa akon kapareho nga mga pasyente kag sa ila manugtatap paagi sa pagsunod sa tanan nga mga patakaran may kaangtanan sa kinamatarong sang pasyente.',
        ],
        [
            '6. Inform the attending physician should I desire to seek second opinion or to consult other physician.',
            'Maga pahibalo sa manogbulong nga doktor kong may plano ako nga magkuha sang ikaduha nga opinyon sa iban nga doktor antis mag desisyon sa akon kahimtangan.',
        ],
        [
            '7. Ensure the integrity and authenticity of my medical records. I know and understand that any false information is a criminal act under the revised Penal Code.',
            'Maga panigurado nga matuod kag husto ang nakabutang sa akon nga medikal rekord. Naintindihan ko gid nga ang paghatag sang sala nga impormasyon naga lapas sa layi kag may ara sang nagakaigo nga pinalidad.',
        ],
        [
            '8. Ensure that my financial obligations to my health care are fulfilled/settled (as provided for by the Contract of Confinement).',
            'Maga panigurado nga sundon ko ang akon pinansyal nga obligyason sa ospital suno sa kontrata nga gin pirmahan ko.',
        ],
        [
            '9. Fully understand the coverage (Scope and Limitations) of my PhilHealth/medical benefits, if there is any.',
            'Nakaintindi sang kabilugan nga benepisyo sang PhilHealth kag iban pa nga benepisyo pang-medikal kung may ara gid man.',
        ],
        [
            '10. Respect the right for privacy of healthcare provider.',
            'Maga respeto sa pribado nga kinamatarung sang mga otoridad kag katawhan sang ospital.',
        ],
        [
            '11. Immediately inform the hospital staff if I believe that any of my rights have been violated.',
            'Magapahibalo insigida sa otoridad ukon katawhan sang ospital sa ti-on nga gin lapas ang akon kinamatarung bilang isa ka pasyente.',
        ],
        [
            '12. Submit grievances to the proper channel provided for by the hospital management and not to resort to unwarranted publicity.',
            'Maga pasa sang reklamo sa nagakaigo nga otoridad sang ospital para insigida nga maasikaso ini kag likawan ang indi husto nga mga pamaagi nga makapalain sa ngalan sang ospital.',
        ],
    ];

    /**
     * Build and return the filled Excel (.xlsx) workbook binary string.
     *
     * @param  array<string, mixed>  $payload
     */
    public function buildFilledWorkbook(array $payload, string $assetsDir): string
    {
        $spreadsheet = new Spreadsheet();

        $this->buildInputSheet($spreadsheet, $payload);
        $this->buildF01Sheet($spreadsheet, $assetsDir);
        $this->buildGeneralConsentSheet($spreadsheet, $assetsDir);
        $this->buildF04Sheet($spreadsheet, $assetsDir);
        $this->buildBilingualListSheet(
            $spreadsheet,
            $assetsDir,
            'RMH-ADS-F05',
            "PATIENT'S RIGHT",
            'RMH-ADS-F05',
            'KINAMATARONG SANG PASYENTE',
            self::F05_ITEMS,
            "Being sound of mind, I fully understand the Patient's Rights translated and explained to me/ to my patient and a copy was provided for my reference.",
        );
        $this->buildBilingualListSheet(
            $spreadsheet,
            $assetsDir,
            'RMH-ADS-F06',
            "PATIENT'S RESPONSIBILITIES",
            'RMH-ADS-F06',
            'MGA RESPONSIBILIDAD SANG PASYENTE UKON LEGAL NGA MANUGTATAP',
            self::F06_ITEMS,
            "Being sound of mind, I fully understand the Patient's Responsibilities translated and explained to me/ to my patient and a copy was provided for my reference.",
        );
        $this->buildF07Sheet($spreadsheet, $assetsDir);
        $this->buildF11Sheet($spreadsheet, $assetsDir);
        $this->buildF02Sheet($spreadsheet, $assetsDir);

        $writer = new Xlsx($spreadsheet);
        $stream = fopen('php://temp', 'r+b');
        if ($stream === false) {
            throw new \RuntimeException('Unable to open temporary stream for Excel export.');
        }
        $writer->save($stream);
        rewind($stream);
        $bytes = stream_get_contents($stream);
        fclose($stream);

        return $bytes === false ? '' : $bytes;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function buildInputSheet(Spreadsheet $spreadsheet, array $payload): void
    {
        $ws = $spreadsheet->getActiveSheet();
        $ws->setTitle('INPUT');
        $ws->getColumnDimension('A')->setWidth(24);
        $ws->getColumnDimension('B')->setWidth(38);

        $lastName = (string) ($payload['last_name'] ?? '');
        $firstName = (string) ($payload['first_name'] ?? '');
        $middleName = (string) ($payload['middle_name'] ?? '');
        $suffix = (string) ($payload['suffix'] ?? '');
        $age = (string) ($payload['age'] ?? '');
        $sex = (string) ($payload['sex'] ?? '');
        $civilStatus = (string) ($payload['civil_status'] ?? '');
        $wardRoom = (string) ($payload['ward_room'] ?? '');
        $hospitalNumber = (string) ($payload['hospital_number'] ?? '');
        $admittingStaff = (string) ($payload['admitting_staff'] ?? '');
        $admissionDate = (string) ($payload['admission_date'] ?? '');
        $stretcher = (string) ($payload['stretcher_location'] ?? 'STRETCHER/BENCH');
        $hospAddress = (string) ($payload['hospital_address'] ?? 'RMPH');
        $birthDateCard = (string) ($payload['birth_date_card'] ?? '');
        $birthDateSlash = Formatters::parseIsoDate((string) ($payload['birth_date'] ?? ''))?->format('m/d/Y') ?? '';
        $permanentAddress = (string) ($payload['permanent_address'] ?? '');
        $guardian = (string) ($payload['guardian'] ?? '');

        $dateParts = Formatters::formatAdmissionDateParts($admissionDate);
        $inlineName = Formatters::formatFullNameInline($firstName, $middleName, $lastName, $suffix);
        $cardName = Formatters::formatCardName($firstName, $middleName, $lastName, $suffix);

        $ws->setCellValue('A1', 'FIELD');
        $ws->setCellValue('B1', 'VALUE (AUTO-FILLED FROM iHOMIS / ADMITTING DESK)');
        $ws->getStyle('A1:B1')->applyFromArray([
            'borders' => $this->boxBorder(),
            'font' => $this->fontLabel(),
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F1F5F9'],
            ],
        ]);

        $rows = [
            ['LAST NAME', mb_strtoupper($lastName)],
            ['FIRST NAME', mb_strtoupper($firstName)],
            ['MIDDLE NAME', mb_strtoupper($middleName)],
            ['AGE', mb_strtoupper($age)],
            ['SEX', mb_strtoupper($sex)],
            ['CIVIL STATUS', mb_strtoupper($civilStatus)],
            ['WARD/ROOM', mb_strtoupper($wardRoom)],
            ['HOSP. NO', $hospitalNumber],
            ["PATIENT'S NAME", $inlineName],
            ['ADMITTING STAFF', mb_strtoupper($admittingStaff)],
            ['MONTH', $dateParts['month']],
            ['DAY', $dateParts['day']],
            ['YEAR', $dateParts['year']],
            ['DATE', $dateParts['mmddyyyy']],
            ['STRETCHER', mb_strtoupper($stretcher)],
            ['ADDRESS-RMPH', mb_strtoupper($hospAddress)],
            ['BIRTH DATE', $birthDateCard],
            ['PERMANENT ADDRESS', $permanentAddress],
            ['GUARDIAN', $guardian],
            ['CARD NAME', $cardName],
            ['CARD DATE', $dateParts['card_date']],
            ['CASE NO', mb_strtoupper((string) ($payload['case_number'] ?? ''))],
            ['STREET', mb_strtoupper((string) ($payload['address_street'] ?? ''))],
            ['BARANGAY', mb_strtoupper((string) ($payload['address_barangay'] ?? ''))],
            ['CITY / MUNICIPALITY', mb_strtoupper((string) ($payload['address_city'] ?? ''))],
            ['PROVINCE', mb_strtoupper((string) ($payload['address_province'] ?? ''))],
            ['BIRTH PLACE', mb_strtoupper((string) ($payload['birth_place'] ?? ''))],
            ['NATIONALITY', mb_strtoupper((string) ($payload['nationality'] ?? ''))],
            ['RELIGION', mb_strtoupper((string) ($payload['religion'] ?? ''))],
            ['SPOUSE IF MARRIED', mb_strtoupper((string) ($payload['spouse_name'] ?? ''))],
            ["FATHER'S NAME", mb_strtoupper((string) ($payload['father_name'] ?? ''))],
            ["FATHER'S ADDRESS", mb_strtoupper((string) ($payload['father_address'] ?? ''))],
            ["MOTHER'S MAIDEN NAME", mb_strtoupper((string) ($payload['mother_name'] ?? ''))],
            ["MOTHER'S ADDRESS", mb_strtoupper((string) ($payload['mother_address'] ?? ''))],
            ['CONTACT NUMBER', (string) ($payload['contact_number'] ?? '')],
            ['OCCUPATION', mb_strtoupper((string) ($payload['occupation'] ?? ''))],
            ['EMPLOYER', mb_strtoupper((string) ($payload['employer_name'] ?? ''))],
            ['EMPLOYER ADDRESS', mb_strtoupper((string) ($payload['employer_address'] ?? ''))],
            ['EMPLOYER CONTACT', (string) ($payload['employer_contact'] ?? '')],
            ["FATHER'S OCCUPATION", mb_strtoupper((string) ($payload['father_occupation'] ?? ''))],
            ["MOTHER'S OCCUPATION", mb_strtoupper((string) ($payload['mother_occupation'] ?? ''))],
            ['HEALTH INSURANCE', mb_strtoupper((string) ($payload['health_insurance'] ?? ''))],
            ['INFORMANT', mb_strtoupper((string) ($payload['informant_name'] ?? ''))],
            ['INFORMANT RELATION', mb_strtoupper((string) ($payload['informant_relation'] ?? ''))],
            ['INFORMANT ADDRESS', mb_strtoupper((string) ($payload['informant_address'] ?? ''))],
            ['FOR ADM DATE', mb_strtoupper((string) ($payload['for_admission_date'] ?? ''))],
            ['FOR ADM TIME', mb_strtoupper((string) ($payload['for_admission_time'] ?? ''))],
            ['FOR ADM WARD', mb_strtoupper((string) ($payload['for_admission_ward'] ?? ''))],
            ['FOR ADM REMARKS', mb_strtoupper((string) ($payload['for_admission_remarks'] ?? ''))],
            ['FOR ADM DIAGNOSIS', mb_strtoupper((string) ($payload['for_admission_diagnosis'] ?? ''))],
            ['FOR ADM ROD', mb_strtoupper((string) ($payload['for_admission_rod'] ?? ''))],
            ['FOR ADM CONSULTANT', mb_strtoupper((string) ($payload['for_admission_consultant'] ?? ''))],
            ['FOR ADM ER NURSE', mb_strtoupper((string) ($payload['for_admission_er_nurse'] ?? ''))],
            ['BIRTH DATE SLASH', $birthDateSlash],
            ['ID PRESENTED', mb_strtoupper((string) ($payload['id_presented'] ?? ''))],
            ['SUFFIX', mb_strtoupper($suffix)],
        ];

        foreach ($rows as $index => [$label, $val]) {
            $rowNum = $index + 2;
            $ws->setCellValue("A{$rowNum}", $label);
            $ws->getStyle("A{$rowNum}")->applyFromArray([
                'font' => $this->fontLabel(),
                'borders' => $this->boxBorder(),
            ]);

            $ws->setCellValue("B{$rowNum}", $val);
            $ws->getStyle("B{$rowNum}")->applyFromArray([
                'font' => $this->fontValue(),
                'borders' => $this->boxBorder(),
            ]);
        }
    }

    private function buildF01Sheet(Spreadsheet $spreadsheet, string $assetsDir): void
    {
        $ws = $spreadsheet->createSheet();
        $ws->setTitle('RMH-ADS-F01');
        $this->addStandardHeader($ws, $assetsDir, 'PATIENT INFORMATION SHEET', 'RMH-ADS-F01', '01');

        // Row 5: Black banner + Hospital No + Case No
        $ws->getRowDimension(5)->setRowHeight(22);
        $ws->mergeCells('A5:C5');
        $ws->mergeCells('D5:F5');
        $ws->mergeCells('G5:I5');
        $ws->getStyle('A5:I5')->applyFromArray(['borders' => $this->boxBorder()]);
        $ws->setCellValue('A5', 'PATIENT INFORMATION SHEET');
        $ws->getStyle('A5')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 10, 'bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '000000']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $ws->setCellValue('D5', '="Hospital No: " & INPUT!B9');
        $ws->setCellValue('G5', 'Case No: ');
        foreach (['D5', 'G5'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontValue(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // Rows 6-8: PATIENT NAME
        $ws->getRowDimension(6)->setRowHeight(14);
        $ws->getRowDimension(7)->setRowHeight(19);
        $ws->getRowDimension(8)->setRowHeight(14);
        $ws->mergeCells('A6:I6');
        $ws->mergeCells('A7:C7');
        $ws->mergeCells('D7:F7');
        $ws->mergeCells('G7:I7');
        $ws->mergeCells('A8:C8');
        $ws->mergeCells('D8:F8');
        $ws->mergeCells('G8:I8');
        $ws->getStyle('A6:I8')->applyFromArray(['borders' => $this->boxBorder()]);
        $ws->setCellValue('A6', 'PATIENT NAME:');
        $ws->getStyle('A6')->applyFromArray(['font' => $this->fontLabel()]);
        $ws->setCellValue('A7', '=IF(TRIM(INPUT!B57)="",INPUT!B2,IF(TRIM(INPUT!B2)="",INPUT!B57,INPUT!B2&", "&INPUT!B57))');
        $ws->setCellValue('D7', '=INPUT!B3');
        $ws->setCellValue('G7', '=INPUT!B4');
        foreach (['A7', 'D7', 'G7'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontValue(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }
        $ws->setCellValue('A8', 'Last Name');
        $ws->setCellValue('D8', 'First Name');
        $ws->setCellValue('G8', 'Middle Name');
        foreach (['A8', 'D8', 'G8'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontSmall(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // Rows 9-11: PERMANENT ADDRESS
        $ws->getRowDimension(9)->setRowHeight(14);
        $ws->getRowDimension(10)->setRowHeight(20);
        $ws->getRowDimension(11)->setRowHeight(14);
        $ws->mergeCells('A9:I9');
        $ws->mergeCells('A10:B10');
        $ws->mergeCells('C10:D10');
        $ws->mergeCells('E10:G10');
        $ws->mergeCells('H10:I10');
        $ws->mergeCells('A11:B11');
        $ws->mergeCells('C11:D11');
        $ws->mergeCells('E11:G11');
        $ws->mergeCells('H11:I11');
        $ws->getStyle('A9:I11')->applyFromArray(['borders' => $this->boxBorder()]);
        $ws->setCellValue('A9', 'PERMANENT ADDRESS:');
        $ws->getStyle('A9')->applyFromArray(['font' => $this->fontLabel()]);
        $ws->setCellValue('A10', '=INPUT!B24');
        $ws->setCellValue('C10', '=INPUT!B25');
        $ws->setCellValue('E10', '=INPUT!B26');
        $ws->setCellValue('H10', '=INPUT!B27');
        foreach (['A10', 'C10', 'E10', 'H10'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontValue(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);
        }
        $ws->setCellValue('A11', 'Street');
        $ws->setCellValue('C11', 'Barangay');
        $ws->setCellValue('E11', 'City/ Municipality');
        $ws->setCellValue('H11', 'Province');
        foreach (['A11', 'C11', 'E11', 'H11'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontSmall(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // Row 12: Contact Number | Sex | Civil Status | Spouse if Married
        $ws->getRowDimension(12)->setRowHeight(24);
        $ws->mergeCells('A12:B12');
        $ws->mergeCells('D12:E12');
        $ws->mergeCells('F12:I12');
        $ws->getStyle('A12:I12')->applyFromArray(['borders' => $this->boxBorder()]);
        $ws->setCellValue('A12', '="Contact Number: " & INPUT!B36');
        $ws->setCellValue('C12', '="Sex: " & INPUT!B6');
        $ws->setCellValue('D12', '="Civil Status: " & INPUT!B7');
        $ws->setCellValue('F12', '="Spouse if Married: " & INPUT!B31');
        foreach (['A12', 'C12', 'D12', 'F12'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontLabel(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);
        }

        // Row 13: Birth Date | Age | Birth Place | Nationality | Religion | Occupation
        $ws->getRowDimension(13)->setRowHeight(28);
        $ws->mergeCells('A13:B13');
        $ws->mergeCells('D13:E13');
        $ws->mergeCells('H13:I13');
        $ws->getStyle('A13:I13')->applyFromArray(['borders' => $this->boxBorder()]);
        $ws->setCellValue('A13', '="Birth Date: " & INPUT!B18');
        $ws->setCellValue('C13', '="Age: " & INPUT!B5');
        $ws->setCellValue('D13', '="Birth Place: " & INPUT!B28');
        $ws->setCellValue('F13', '="Nationality: " & INPUT!B29');
        $ws->setCellValue('G13', '="Religion: " & INPUT!B30');
        $ws->setCellValue('H13', '="Occupation: " & INPUT!B37');
        foreach (['A13', 'C13', 'D13', 'F13', 'G13', 'H13'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontLabel(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);
        }

        // Rows 14-16: Employer, Father, Mother
        $triRows = [
            [14, '="Employer: " & INPUT!B38', '="Address: " & INPUT!B39', '="Contact No.: " & INPUT!B40'],
            [15, '="Father\'s Name: " & INPUT!B32', '="Address: " & INPUT!B33', '="Occupation: " & INPUT!B41'],
            [16, '="Mother\'s Maiden Name: " & INPUT!B34', '="Address: " & INPUT!B35', '="Occupation: " & INPUT!B42'],
        ];
        foreach ($triRows as [$rNum, $c1, $c2, $c3]) {
            $ws->getRowDimension($rNum)->setRowHeight(26);
            $ws->mergeCells("A{$rNum}:C{$rNum}");
            $ws->mergeCells("D{$rNum}:G{$rNum}");
            $ws->mergeCells("H{$rNum}:I{$rNum}");
            $ws->getStyle("A{$rNum}:I{$rNum}")->applyFromArray(['borders' => $this->boxBorder()]);
            $ws->setCellValue("A{$rNum}", $c1);
            $ws->setCellValue("D{$rNum}", $c2);
            $ws->setCellValue("H{$rNum}", $c3);
            foreach (["A{$rNum}", "D{$rNum}", "H{$rNum}"] as $ref) {
                $ws->getStyle($ref)->applyFromArray([
                    'font' => $this->fontLabel(),
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);
            }
        }

        // Row 17: Health Insurance
        $ws->getRowDimension(17)->setRowHeight(22);
        $ws->mergeCells('A17:I17');
        $ws->getStyle('A17:I17')->applyFromArray(['borders' => $this->boxBorder()]);
        $ws->setCellValue(
            'A17',
            '="Health Insurance:          " & IF(INPUT!B43="PHILHEALTH","(✓) Philhealth","(  ) Philhealth") & "          " & IF(INPUT!B43="NON-PHILHEALTH","(✓) Non- Philhealth","(  ) Non- Philhealth")',
        );
        $ws->getStyle('A17')->applyFromArray([
            'font' => $this->fontLabel(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Rows 18-19: Data Furnished by
        $ws->getRowDimension(18)->setRowHeight(26);
        $ws->getRowDimension(19)->setRowHeight(16);
        $ws->mergeCells('B18:C18');
        $ws->mergeCells('D18:E18');
        $ws->mergeCells('F18:G18');
        $ws->mergeCells('H18:I18');
        $ws->mergeCells('B19:C19');
        $ws->mergeCells('D19:E19');
        $ws->mergeCells('F19:G19');
        $ws->mergeCells('H19:I19');
        $ws->getStyle('A18:I19')->applyFromArray([
            'borders' => [
                'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ]);
        $ws->setCellValue('A18', 'Data Furnished by:');
        $ws->getStyle('A18')->applyFromArray(['font' => $this->fontLabel(), 'alignment' => ['vertical' => Alignment::VERTICAL_TOP]]);
        $ws->setCellValue('B18', '=INPUT!B44');
        $ws->setCellValue('D18', '=INPUT!B45');
        $ws->setCellValue('F18', '=INPUT!B46');
        $ws->setCellValue('H18', '');
        foreach (['B18', 'D18', 'F18', 'H18'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontValue(),
                'borders' => $this->bottomLine(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_BOTTOM],
            ]);
        }
        $ws->setCellValue('B19', 'Informant');
        $ws->setCellValue('D19', 'Relation to Patient');
        $ws->setCellValue('F19', 'Address');
        $ws->setCellValue('H19', 'Signature');
        foreach (['B19', 'D19', 'F19', 'H19'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontSmall(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP],
            ]);
        }

        // Rows 20-23: Patient Information Verified and Updated (if necessary) by
        $ws->getRowDimension(20)->setRowHeight(16);
        $ws->mergeCells('A20:I20');
        $ws->setCellValue('A20', 'Patient Information Verified and Updated (if necessary) by:');
        $ws->getStyle('A20')->applyFromArray([
            'font' => $this->fontLabel(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $ws->getRowDimension(21)->setRowHeight(14);
        $ws->mergeCells('A21:E21');
        $ws->setCellValue('A21', 'Admitting Clerk');
        $ws->getStyle('A21')->applyFromArray([
            'font' => $this->fontSmall(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_BOTTOM],
        ]);

        $ws->getRowDimension(22)->setRowHeight(22);
        $ws->mergeCells('A22:E22');
        $ws->mergeCells('G22:I22');
        $ws->setCellValue('A22', '=INPUT!B11');
        $ws->setCellValue('G22', '');
        foreach (['A22:E22', 'G22:I22'] as $rng) {
            $ws->getStyle($rng)->applyFromArray([
                'font' => $this->fontValue(),
                'borders' => $this->bottomLine(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_BOTTOM],
            ]);
        }

        $ws->getRowDimension(23)->setRowHeight(15);
        $ws->mergeCells('A23:E23');
        $ws->mergeCells('G23:I23');
        $ws->setCellValue('A23', 'Signature over Printed Name');
        $ws->setCellValue('G23', 'Date and Time');
        foreach (['A23', 'G23'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontSmall(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP],
            ]);
        }

        $ws->getStyle('A20:I23')->applyFromArray([
            'borders' => [
                'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ]);

        // Rows 25-39: FOR ADMISSION manual section
        $ws->getRowDimension(24)->setRowHeight(10);
        $ws->getRowDimension(25)->setRowHeight(22);
        $ws->mergeCells('A25:I25');
        $ws->setCellValue('A25', 'FOR ADMISSION:');
        $ws->getStyle('A25')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 10, 'bold' => true, 'underline' => true],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $ws->getRowDimension(26)->setRowHeight(22);
        $ws->mergeCells('A26:D26');
        $ws->mergeCells('E26:I26');
        $ws->setCellValue('A26', '="Date of Admission: " & INPUT!B47');
        $ws->setCellValue('E26', '="Time of Admission: " & INPUT!B48');
        foreach (['A26:D26', 'E26:I26'] as $rng) {
            $ws->getStyle($rng)->applyFromArray([
                'font' => $this->fontLabel(),
                'borders' => $this->bottomLine(),
                'alignment' => ['vertical' => Alignment::VERTICAL_BOTTOM],
            ]);
        }

        $admLineRows = [
            [27, '="Ward/Room: " & INPUT!B49'],
            [28, '="Admitting Remarks: " & INPUT!B50'],
            [29, '="Admitting Diagnosis: " & INPUT!B51'],
            [30, ''],
            [31, ''],
            [32, ''],
            [33, ''],
            [34, ''],
            [35, '="Admitting ROD: " & INPUT!B52'],
            [36, '="Consultant on Deck: " & INPUT!B53'],
        ];
        foreach ($admLineRows as [$rNum, $val]) {
            $ws->getRowDimension($rNum)->setRowHeight(21);
            $ws->mergeCells("A{$rNum}:I{$rNum}");
            $ws->setCellValue("A{$rNum}", $val);
            $ws->getStyle("A{$rNum}:I{$rNum}")->applyFromArray([
                'font' => $this->fontLabel(),
                'borders' => $this->bottomLine(),
                'alignment' => ['vertical' => Alignment::VERTICAL_BOTTOM],
            ]);
        }

        $ws->getRowDimension(37)->setRowHeight(18);
        $ws->mergeCells('F37:I37');
        $ws->setCellValue('F37', 'ER Nurse on Duty:');
        $ws->getStyle('F37')->applyFromArray(['font' => $this->fontLabel(), 'alignment' => ['vertical' => Alignment::VERTICAL_BOTTOM]]);

        $ws->getRowDimension(38)->setRowHeight(22);
        $ws->mergeCells('F38:I38');
        $ws->setCellValue('F38', '=INPUT!B54');
        $ws->getStyle('F38:I38')->applyFromArray([
            'font' => $this->fontValue(),
            'borders' => $this->bottomLine(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_BOTTOM],
        ]);

        $ws->getRowDimension(39)->setRowHeight(16);
        $ws->mergeCells('F39:I39');
        $ws->setCellValue('F39', 'Signature over Printed Name');
        $ws->getStyle('F39')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 8, 'italic' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP],
        ]);

        $ws->getStyle('A25:I39')->applyFromArray([
            'borders' => [
                'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ]);
    }

    private function buildGeneralConsentSheet(Spreadsheet $spreadsheet, string $assetsDir): void
    {
        $ws = $spreadsheet->createSheet();
        $ws->setTitle('GENERAL-CONSENT');

        $widths = [1 => 14, 2 => 14, 3 => 14, 4 => 14, 5 => 14, 6 => 14, 7 => 14, 8 => 16, 9 => 16];
        foreach ($widths as $colIdx => $width) {
            $ws->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx))->setWidth($width);
        }
        $this->configurePage($ws);

        // Header with seals + hospital identity
        foreach ([1, 2, 3, 4] as $r) {
            $ws->getRowDimension($r)->setRowHeight(13);
        }
        $ws->mergeCells('C1:G1');
        $ws->mergeCells('C2:G2');
        $ws->mergeCells('C3:G3');
        $ws->mergeCells('C4:G4');
        $ws->setCellValue('C1', 'Republic of the Philippines');
        $ws->setCellValue('C2', 'Province of Capiz');
        $ws->setCellValue('C3', 'Capiz Provincial Government');
        $ws->setCellValue('C4', 'ROXAS MEMORIAL PROVINCIAL HOSPITAL');
        foreach (['C1', 'C2'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => ['name' => 'Calibri', 'size' => 8.5],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }
        foreach (['C3', 'C4'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => ['name' => 'Calibri', 'size' => 10, 'bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }
        $this->addLogos($ws, $assetsDir, 'A1', 'I1');

        $ws->getRowDimension(5)->setRowHeight(18);
        $ws->mergeCells('A5:I5');
        $ws->setCellValue('A5', 'INFORMATION REGISTRATION AND GENERAL CONSENT');
        $ws->getStyle('A5')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 11, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $ws->getRowDimension(6)->setRowHeight(8);
        $ws->getRowDimension(7)->setRowHeight(48);
        $ws->mergeCells('A7:I7');
        $ws->setCellValue(
            'A7',
            'TO THE PATIENT/REQUESTOR: You have the right to be informed about your personal data which will be entered into our system and the purpose(s) for which they will be processed. Kindly read all the information on this form before accomplishing and signing it. If you have question(s) or concern(s), please feel free to ask any of our staff. PWEDE IKAW MAKAPAMANGKOT SA KLERK O EMPLEYADO SANG ROXAS MEMORIAL PROVINCIAL HOSPITAL KUNG MAY-ARA KA WALA NAINTINDIHAN SA SINI NGA DOKUMENTO.',
        );
        $ws->getStyle('A7')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 9],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_JUSTIFY, 'vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
        ]);

        $ws->getRowDimension(8)->setRowHeight(8);

        // Patient Information Table (Rows 9-12)
        $ws->getRowDimension(9)->setRowHeight(26);
        $ws->getRowDimension(10)->setRowHeight(22);
        $ws->getRowDimension(11)->setRowHeight(14);
        $ws->getRowDimension(12)->setRowHeight(26);

        $ws->mergeCells('A9:B9');
        $ws->mergeCells('C9:E9');
        $ws->mergeCells('G9:I9');
        $ws->setCellValue('A9', "Date Today\n(MM/DD/YYYY)");
        $ws->setCellValue('C9', '');
        $ws->setCellValue('F9', 'ID Presented');
        $ws->setCellValue('G9', '=INPUT!B56');

        $ws->mergeCells('A10:B11');
        $ws->mergeCells('C10:D10');
        $ws->mergeCells('E10:G10');
        $ws->mergeCells('H10:I10');
        $ws->mergeCells('C11:D11');
        $ws->mergeCells('E11:G11');
        $ws->mergeCells('H11:I11');
        $ws->setCellValue('A10', 'Patient Name');
        $ws->setCellValue('C10', '=IF(TRIM(INPUT!B57)="",INPUT!B2,IF(TRIM(INPUT!B2)="",INPUT!B57,INPUT!B2&", "&INPUT!B57))');
        $ws->setCellValue('E10', '=INPUT!B3');
        $ws->setCellValue('H10', '=INPUT!B4');
        $ws->setCellValue('C11', 'Last Name');
        $ws->setCellValue('E11', 'First Name');
        $ws->setCellValue('H11', 'Middle Name');

        $ws->mergeCells('A12:B12');
        $ws->mergeCells('F12:G12');
        $ws->mergeCells('H12:I12');
        $ws->setCellValue('A12', "Birthday\n(MM/DD/YYYY)");
        $ws->setCellValue('C12', '=INPUT!B55');
        $ws->setCellValue('D12', 'Sex');
        $ws->setCellValue('E12', '=INPUT!B6');
        $ws->setCellValue('F12', 'Contact Number');
        $ws->setCellValue('H12', '=INPUT!B36');

        $ws->getStyle('A9:I12')->applyFromArray(['borders' => $this->boxBorder()]);
        foreach (['A9', 'F9', 'A10', 'A12', 'D12', 'F12'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontLabel(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);
        }
        foreach (['C9', 'G9', 'C10', 'E10', 'H10', 'C12', 'E12', 'H12'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontValue(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }
        foreach (['C11', 'E11', 'H11'] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => ['name' => 'Calibri', 'size' => 7.5, 'italic' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        $ws->getRowDimension(13)->setRowHeight(8);
        $ws->getRowDimension(14)->setRowHeight(18);
        $ws->mergeCells('A14:I14');
        $ws->setCellValue('A14', 'ACKNOWLEDGEMENT');
        $ws->getStyle('A14')->applyFromArray(['font' => $this->fontSubtitle()]);

        $ws->getRowDimension(15)->setRowHeight(18);
        $ws->mergeCells('A15:I15');
        $ws->setCellValue('A15', 'I.   Consent for Information Registration and Other Data Processing:');
        $ws->getStyle('A15')->applyFromArray(['font' => ['name' => 'Calibri', 'size' => 9.5, 'bold' => true, 'italic' => true]]);

        $items = [
            ['1.  I certify that the information above are true and correct.', 18],
            ['2.  In the course of my treatment or availment of other healthcare services, I consent to the processing (collection, recording, retrieval, use, retention and disposal/ destruction) of my personal data, as provided under applicable laws, regulations and the Hospital\'s policies and guidelines. Such personal data are those relevant to purpose of my diagnoses, treatment, availment of healthcare services and processing of hospital bills, claims, and quality improvement activities for enhancement of patient care.', 48],
            ['3.  I consent in making my information available to healthcare team members who are involved in the management of my care including hospital\'s service providers and partners, and to other applicable parties such as regulatory authorities, like Department of Health, PhilHealth; my employer, and/or insurance/financial assistance provider for the payment of my hospital bills.', 38],
            ['4.  I am aware that the hospital is equipped with CCTV cameras to ensure safety and security of the patients, the employees and the establishment.', 24],
            ['5.  I am aware of my rights in relation to the Personal Data that may be collected from me and my next of kin/legal representative, including right to access, correction, and to object to the processing of the same. I may visit https://www.privacy.gov.ph/know-your-rights for more details of my rights on data privacy.', 32],
            ['6.  I am aware that I may direct my complaints or questions, to the hospital\'s Data Privacy Officer through rmphdataprivacy2024@gmail.com, or call (036) 6210-030 local 228. If my concerns are not acted upon, I may consult RMPH\'s Quality Management and Customer Relations Unit at rmphqmcru@gmail.com or may call at (036) 6210-030 local 226.', 38],
            ['7.  In case the hospital is unable to address my concerns, I have the right to lodge a complaint before the National Privacy Commission at https://privacy.gov.ph for any privacy concern regarding my personal data.', 28],
        ];

        $row = 16;
        foreach ($items as [$text, $height]) {
            $ws->getRowDimension($row)->setRowHeight($height);
            $ws->mergeCells("A{$row}:I{$row}");
            $ws->setCellValue("A{$row}", $text);
            $ws->getStyle("A{$row}")->applyFromArray([
                'font' => ['name' => 'Calibri', 'size' => 9],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_JUSTIFY, 'vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
            ]);
            $row++;
        }

        $ws->getRowDimension($row)->setRowHeight(36);
        $ws->mergeCells("A{$row}:I{$row}");
        $ws->setCellValue(
            "A{$row}",
            'I acknowledge that I have read/was explained to me this “Information Registration and General Consent” in a language/dialect that I understand, and I can clarify with any hospital staff any question. I can also refer to the hospital’s General Privacy Statement poster for more details on the hospital’s Data Privacy Notice.',
        );
        $ws->getStyle("A{$row}")->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 9],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_JUSTIFY, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $row++;

        // Patient / Legal Representative Signature Block
        $ws->getRowDimension($row)->setRowHeight(22);
        $ws->mergeCells("A{$row}:D{$row}");
        $ws->mergeCells("F{$row}:G{$row}");
        $ws->mergeCells("H{$row}:I{$row}");
        foreach (["A{$row}:D{$row}", "F{$row}:G{$row}", "H{$row}:I{$row}"] as $rng) {
            $ws->getStyle($rng)->applyFromArray(['borders' => $this->bottomLine()]);
        }
        $row++;

        $ws->getRowDimension($row)->setRowHeight(30);
        $ws->mergeCells("A{$row}:D{$row}");
        $ws->mergeCells("F{$row}:G{$row}");
        $ws->mergeCells("H{$row}:I{$row}");
        $ws->setCellValue("A{$row}", "Signature above Printed Name of Patient/\nLegal Representative\n(Thumbmark if unable to sign)");
        $ws->setCellValue("F{$row}", 'Date');
        $ws->setCellValue("H{$row}", 'Time');
        foreach (["A{$row}", "F{$row}", "H{$row}"] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontSmall(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
            ]);
        }
        $row++;

        $ws->getRowDimension($row)->setRowHeight(22);
        $ws->mergeCells("A{$row}:D{$row}");
        $ws->mergeCells("F{$row}:I{$row}");
        foreach (["A{$row}:D{$row}", "F{$row}:I{$row}"] as $rng) {
            $ws->getStyle($rng)->applyFromArray(['borders' => $this->bottomLine()]);
        }
        $row++;

        $ws->getRowDimension($row)->setRowHeight(24);
        $ws->mergeCells("A{$row}:D{$row}");
        $ws->mergeCells("F{$row}:I{$row}");
        $ws->setCellValue("A{$row}", "Relationship to patient\n(If patient is a minor or incapable to give consent)");
        $ws->setCellValue("F{$row}", 'Reason why patient cannot sign');
        foreach (["A{$row}", "F{$row}"] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontSmall(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
            ]);
        }
        $row += 2;

        // Staff ACKNOWLEDGEMENT box
        $boxStart = $row;
        $ws->getRowDimension($row)->setRowHeight(18);
        $ws->mergeCells("A{$row}:I{$row}");
        $ws->setCellValue("A{$row}", 'ACKNOWLEDGEMENT');
        $ws->getStyle("A{$row}")->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 9.5, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $row++;

        $ws->getRowDimension($row)->setRowHeight(26);
        $ws->mergeCells("A{$row}:I{$row}");
        $ws->setCellValue("A{$row}", 'The individual who has given his/her consent appears to be of sound mind and under no threat, fraud or undue influence.');
        $ws->getStyle("A{$row}")->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 9],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $row++;

        $ws->getRowDimension($row)->setRowHeight(24);
        $ws->mergeCells("A{$row}:C{$row}");
        $ws->mergeCells("D{$row}:E{$row}");
        $ws->mergeCells("F{$row}:G{$row}");
        $ws->mergeCells("H{$row}:I{$row}");
        $ws->setCellValue("A{$row}", '=INPUT!B11');
        foreach (["A{$row}:C{$row}", "D{$row}:E{$row}", "F{$row}:G{$row}", "H{$row}:I{$row}"] as $rng) {
            $ws->getStyle($rng)->applyFromArray([
                'font' => $this->fontValue(),
                'borders' => $this->bottomLine(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_BOTTOM],
            ]);
        }
        $row++;

        $ws->getRowDimension($row)->setRowHeight(14);
        $ws->mergeCells("A{$row}:C{$row}");
        $ws->mergeCells("D{$row}:E{$row}");
        $ws->mergeCells("F{$row}:G{$row}");
        $ws->mergeCells("H{$row}:I{$row}");
        $ws->setCellValue("A{$row}", 'Signature above Printed Name');
        $ws->setCellValue("D{$row}", 'Designation');
        $ws->setCellValue("F{$row}", 'Date');
        $ws->setCellValue("H{$row}", 'Time');
        foreach (["A{$row}", "D{$row}", "F{$row}", "H{$row}"] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontSmall(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP],
            ]);
        }

        $ws->getStyle("A{$boxStart}:I{$row}")->applyFromArray([
            'borders' => [
                'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ]);
    }

    private function buildF04Sheet(Spreadsheet $spreadsheet, string $assetsDir): void
    {
        $ws = $spreadsheet->createSheet();
        $ws->setTitle('RMH-ADS-F04');
        $this->addStandardHeader($ws, $assetsDir, 'CONSENT FOR ADMISSION', 'RMH-ADS-F04', '00');
        $row = $this->addPatientBox($ws, 6) + 1;

        $paragraphs = [
            '="Permission is hereby given to the medical, nursing and other paramedical staff members of Roxas Memorial Provincial Hospital to perform diagnostic procedures, administer medication and treatment as deemed necessary and advised by the physician of this hospital for " & INPUT!B10 & " during this confinement."',
            'Fully conscious that all information gathered by the physician, nurses and other paramedical staff regardless as to whether they are reflected in the clinical record or not are considered confidential or privileged, however, disclosure is allowed of such information to the representative of insurance or other social security agencies wherein may be a potential beneficiary; employer or his authorized representative and attending physician.',
            'Interviews by the representative of the press or law enforcement agencies shall be refused, except when the interest of justice demands otherwise and national security is involved, in which case, it must be with prior approval of the attending physician and head of the hospital.',
            'Made aware of the price lists of all hospital commodities that are posted at the service areas and the benefits of the No Balance Billing (NBB) policy of PhilHealth on Basic Accommodation.',
            "Visitors are allowed at the place of the patient's confinement provided that they comply with the existing rules and regulations prescribed by the hospital. In view of the hospital's Infection Control Policy however, visitors are restricted in the patient's confinement should there be an emerging or reemerging infectious disease as declared by the Department of Health.",
            '="The undersigned certifies that he/she has read the foregoing statements and is the patient or the duly authorized relative of the patient to execute the same. I hereby affix my signature / right thumb mark this " & INPUT!B13 & " day of " & INPUT!B12 & " " & INPUT!B14 & "."',
        ];

        foreach ($paragraphs as $text) {
            $ws->mergeCells("A{$row}:I{$row}");
            $ws->getRowDimension($row)->setRowHeight(strlen($text) > 180 ? 38 : 28);
            $ws->setCellValue("A{$row}", $text);
            $ws->getStyle("A{$row}")->applyFromArray([
                'font' => $this->fontBody(),
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_TOP,
                    'wrapText' => true,
                ],
            ]);
            $row++;
        }

        $row++;
        $ws->mergeCells("A{$row}:D{$row}");
        $ws->mergeCells("E{$row}:I{$row}");
        $ws->setCellValue("A{$row}", '✓');
        $ws->setCellValue("E{$row}", '=INPUT!B10');
        $ws->getStyle("A{$row}:I{$row}")->applyFromArray([
            'borders' => $this->boxBorder(),
            'font' => $this->fontValue(),
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_BOTTOM,
            ],
        ]);
        $ws->getRowDimension($row)->setRowHeight(30);

        $row++;
        $ws->mergeCells("A{$row}:D{$row}");
        $ws->mergeCells("E{$row}:I{$row}");
        $ws->setCellValue("A{$row}", "Signature over Printed Name of Authorized Relative\ngiving consent or his/her right thumb mark");
        $ws->setCellValue("E{$row}", "Signature over Printed Name of Patient\nor his/her right thumb mark");
        $ws->getStyle("A{$row}:I{$row}")->applyFromArray([
            'borders' => $this->boxBorder(),
            'font' => $this->fontSmall(),
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);
        $ws->getRowDimension($row)->setRowHeight(28);

        $row += 2;
        $this->addWitnessRow($ws, $row, '=INPUT!B11', '=INPUT!B17', 'WITNESS', 'ADDRESS');
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $items
     */
    private function buildBilingualListSheet(
        Spreadsheet $spreadsheet,
        string $assetsDir,
        string $sheetName,
        string $title,
        string $docNo,
        string $subtitle,
        array $items,
        string $closing,
    ): void {
        $ws = $spreadsheet->createSheet();
        $ws->setTitle($sheetName);
        $this->addStandardHeader($ws, $assetsDir, $title, $docNo, '00');
        $row = $this->addPatientBox($ws, 6) + 1;

        $ws->mergeCells("A{$row}:I{$row}");
        $ws->setCellValue("A{$row}", $subtitle);
        $ws->getStyle("A{$row}")->applyFromArray([
            'font' => $this->fontSubtitle(),
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $row++;

        foreach ($items as [$eng, $hil]) {
            $ws->mergeCells("A{$row}:I{$row}");
            $ws->setCellValue("A{$row}", $eng);
            $ws->getStyle("A{$row}")->applyFromArray([
                'font' => ['name' => 'Calibri', 'size' => 8, 'bold' => true],
                'alignment' => ['wrapText' => true, 'vertical' => Alignment::VERTICAL_TOP],
            ]);
            $ws->getRowDimension($row)->setRowHeight(max(14, 11 * (intdiv(strlen($eng), 110) + 1)));
            $row++;

            $ws->mergeCells("A{$row}:I{$row}");
            $ws->setCellValue("A{$row}", $hil);
            $ws->getStyle("A{$row}")->applyFromArray([
                'font' => ['name' => 'Calibri', 'size' => 8, 'italic' => true],
                'alignment' => ['wrapText' => true, 'vertical' => Alignment::VERTICAL_TOP],
            ]);
            $ws->getRowDimension($row)->setRowHeight(max(14, 11 * (intdiv(strlen($hil), 110) + 1)));
            $row++;
        }

        $ws->mergeCells("A{$row}:I{$row}");
        $ws->setCellValue("A{$row}", $closing);
        $ws->getStyle("A{$row}")->applyFromArray([
            'font' => $this->fontBody(),
            'alignment' => ['wrapText' => true],
        ]);
        $ws->getRowDimension($row)->setRowHeight(24);
        $row += 2;

        $this->addWitnessRow(
            $ws,
            $row,
            '✓',
            '✓',
            'Signature over Printed Name of Patient/Representative',
            'Relationship to Patient',
        );
        $row += 3;
        $this->addWitnessRow($ws, $row, '=INPUT!B11', '=INPUT!B15', 'WITNESS', 'DATE');
    }

    private function buildF07Sheet(Spreadsheet $spreadsheet, string $assetsDir): void
    {
        $ws = $spreadsheet->createSheet();
        $ws->setTitle('RMH-ADS-F07');
        $this->addStandardHeader($ws, $assetsDir, 'PAGSUGOT SA ALTERNATIBO NGA AKOMODASYON', 'RMH-ADS-F07', '00');
        $row = $this->addPatientBox($ws, 6) + 1;

        $lines = [
            'Ako si ✓__________________________, ✓______ nga anyos, nagapuyo sa ✓____________________________,',
            '="nagapahibalo nga ginpaintindi ako sang doktor nga kinahanglan nga paga-admiton ako / ang akon pasyente nga si " & INPUT!B10 & " (" & INPUT!B8 & ") Apang wala sang bakante nga katre/incubator sa " & INPUT!B8 & "."',
            '="Wala ako luyag nga magsaylo sa iban nga ospital tungod sa pinansyal nga rason. Luyag ko nga maghulat guid sang bakante nga katre kag ibutang lang anay ako / ang akon pasyente sa lain nga katre sa " & INPUT!B16 & "."',
            'Akon naintindihan ang mga risgo sa sini nga desisyon suno sa pagpaathag sa akon. Wala sang salabton ang ini nga ospital kung may mahitabo nga komplikasyon sa akon / sa akon pasyente bangud sa sini nga desisyon.',
            '="Bilang pamatuod, mapirma ako / magabutang sang tuo nga thumb mark sa sini nga kasugtanan subong nga ika " & INPUT!B13 & " sang " & INPUT!B12 & " " & INPUT!B14 & "."',
        ];

        foreach ($lines as $text) {
            $ws->mergeCells("A{$row}:I{$row}");
            $ws->getRowDimension($row)->setRowHeight(28);
            $ws->setCellValue("A{$row}", $text);
            $ws->getStyle("A{$row}")->applyFromArray([
                'font' => $this->fontBody(),
                'alignment' => ['wrapText' => true, 'vertical' => Alignment::VERTICAL_TOP],
            ]);
            $row++;
        }

        $row++;
        $this->addThumbmarkBlock($ws, $row);
        $row += 4;

        $ws->mergeCells("A{$row}:I{$row}");
        $ws->setCellValue("A{$row}", 'Ginpaintindi kag ginpirmahan sa atubang ni:');
        $ws->getStyle("A{$row}")->applyFromArray(['font' => $this->fontBody()]);
        $row += 2;

        $this->addWitnessRow($ws, $row, '=INPUT!B11', '=INPUT!B17', 'WITNESS', 'PULOY-AN');
    }

    private function buildF11Sheet(Spreadsheet $spreadsheet, string $assetsDir): void
    {
        $ws = $spreadsheet->createSheet();
        $ws->setTitle('RMH-ADS-F11');
        $this->addStandardHeader($ws, $assetsDir, 'KASUGTANAN SA PAGDULOG', 'RMH-ADS-F11', '00');
        $row = $this->addPatientBox($ws, 6) + 1;

        $lines = [
            'Ako si ✓____________________________, ✓_______ nga anyos, nagapuyo sa ✓___________________,',
            '="Napaathagan ako sang mga doktor kag nurse nga sa tion nga may ara na sang order ang doktor nga puwede na ako o ang akon pasyente nga si " & INPUT!B10 & " makapauli, nagapasugot ako nga magdulog sa iban nga pasyente nga gintugutan naman makapauli. Ini pagaubrahon sa tiun nga magakinahanglan na ang ospital sang katre para sa masulod nga pasyente kag wala na sang bakante nga katre sa ward."',
            'Akon naintidihan ang rason pati na ang risgo sa sini nga desisyon suno sang pagpaathag sa akon.',
            '="Bilang pamatuod, mapirma ako / magabutang sang tuo nga thumb mark sa sini nga kasugtanan subong nga ika " & INPUT!B13 & " sang " & INPUT!B12 & " " & INPUT!B14 & "."',
        ];

        foreach ($lines as $text) {
            $ws->mergeCells("A{$row}:I{$row}");
            $ws->getRowDimension($row)->setRowHeight(strlen($text) > 150 ? 36 : 24);
            $ws->setCellValue("A{$row}", $text);
            $ws->getStyle("A{$row}")->applyFromArray([
                'font' => $this->fontBody(),
                'alignment' => ['wrapText' => true, 'vertical' => Alignment::VERTICAL_TOP],
            ]);
            $row++;
        }

        $row++;
        $this->addThumbmarkBlock($ws, $row);
        $row += 4;

        $ws->mergeCells("A{$row}:I{$row}");
        $ws->setCellValue("A{$row}", 'Ginpaintindi kag ginpirmahan sa atubang ni:');
        $ws->getStyle("A{$row}")->applyFromArray(['font' => $this->fontBody()]);
        $row += 2;

        $this->addWitnessRow($ws, $row, '=INPUT!B11', '=INPUT!B17', 'WITNESS', 'PULOY-AN');
    }

    private function buildF02Sheet(Spreadsheet $spreadsheet, string $assetsDir): void
    {
        $ws = $spreadsheet->createSheet();
        $ws->setTitle('RMH-ADS-F02');
        $this->configurePage($ws);

        foreach ([16, 12, 16, 14, 11, 13] as $idx => $width) {
            $ws->getColumnDimension(Coordinate::stringFromColumnIndex($idx + 1))->setWidth($width);
        }
        foreach ([1, 2, 3] as $r) {
            $ws->getRowDimension($r)->setRowHeight(18);
        }

        $ws->mergeCells('A1:A3');
        $ws->mergeCells('B1:D1');
        $ws->mergeCells('B2:D2');
        $ws->mergeCells('B3:D3');
        $ws->mergeCells('E1:E3');
        $ws->mergeCells('F1:F2');
        $ws->getStyle('A1:F3')->applyFromArray(['borders' => $this->boxBorder()]);

        $ws->setCellValue('B1', 'Document Title:');
        $ws->getStyle('B1')->applyFromArray(['font' => $this->fontSmall()]);

        $ws->setCellValue('B2', "PATIENT'S HOSPITAL CARD");
        $ws->getStyle('B2')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 11, 'bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $ws->setCellValue('B3', 'Document Number: RMH-ADS-F02');
        $ws->getStyle('B3')->applyFromArray(['font' => $this->fontLabel()]);

        $ws->setCellValue('E1', "Rev No\n1");
        $ws->getStyle('E1')->applyFromArray([
            'font' => $this->fontSubtitle(),
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        $ws->setCellValue('F3', "PHILHEALTH\nACCREDITED");
        $ws->getStyle('F3')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 7, 'bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        $this->addLogos($ws, $assetsDir, 'A1', 'F1');

        $fields = [
            [5, 'Hospital Number:', '=INPUT!B9'],
            [6, 'Name:', '=INPUT!B21'],
            [7, 'Permanent Address:', '=INPUT!B19'],
            [8, 'Birth Date:', '=INPUT!B18'],
        ];
        foreach ($fields as [$rIdx, $lbl, $formula]) {
            $ws->setCellValue("A{$rIdx}", $lbl);
            $ws->getStyle("A{$rIdx}")->applyFromArray(['font' => $this->fontLabel()]);
            $ws->mergeCells("B{$rIdx}:F{$rIdx}");
            $ws->setCellValue("B{$rIdx}", $formula);
            $ws->getStyle("B{$rIdx}")->applyFromArray([
                'font' => $this->fontValue(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
            $ws->getStyle("B{$rIdx}:F{$rIdx}")->applyFromArray(['borders' => $this->bottomLine()]);
        }

        $ws->mergeCells('A10:F10');
        $ws->setCellValue(
            'A10',
            '="Gender:  " & IF(INPUT!B6="MALE","☑","☐") & " Male   "'
            .' & IF(INPUT!B6="FEMALE","☑","☐") & " Female      "'
            .' & "Civil Status:  "'
            .' & IF(OR(INPUT!B7="SINGLE",INPUT!B7="CHILD"),"☑","☐") & " Single  "'
            .' & IF(INPUT!B7="MARRIED","☑","☐") & " Married  "'
            .' & IF(INPUT!B7="DIVORCE","☑","☐") & " Divorce  "'
            .' & IF(INPUT!B7="WIDOW","☑","☐") & " Widow"',
        );
        $ws->getStyle('A10')->applyFromArray(['font' => $this->fontBody()]);

        $ws->setCellValue('A11', 'Guardian:');
        $ws->getStyle('A11')->applyFromArray(['font' => $this->fontLabel()]);
        $ws->mergeCells('B11:F11');
        $ws->setCellValue('B11', '=INPUT!B20');
        $ws->getStyle('B11:F11')->applyFromArray([
            'font' => $this->fontValue(),
            'borders' => $this->bottomLine(),
        ]);

        $ws->setCellValue('A13', 'Date of Issuance:');
        $ws->getStyle('A13')->applyFromArray(['font' => $this->fontLabel()]);
        $ws->mergeCells('B13:F13');
        $ws->setCellValue('B13', '=INPUT!B22');
        $ws->getStyle('B13:F13')->applyFromArray([
            'font' => $this->fontValue(),
            'borders' => $this->bottomLine(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $ws->mergeCells('B15:E15');
        $ws->setCellValue('B15', '=INPUT!B11');
        $ws->getStyle('B15:E15')->applyFromArray([
            'font' => $this->fontValue(),
            'borders' => $this->bottomLine(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $ws->mergeCells('B16:E16');
        $ws->setCellValue('B16', 'Signature over Printed Name / Admitting Clerk');
        $ws->getStyle('B16')->applyFromArray([
            'font' => $this->fontSmall(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Outer card frame (rows 4..16)
        $ws->getStyle('A4:F16')->applyFromArray([
            'borders' => [
                'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']],
            ],
        ]);
    }

    private function addStandardHeader(
        Worksheet $ws,
        string $assetsDir,
        string $title,
        string $docNo,
        string $revNo = '00',
    ): void {
        $widths = [1 => 14, 2 => 14, 3 => 14, 4 => 14, 5 => 14, 6 => 14, 7 => 14, 8 => 16, 9 => 16];
        foreach ($widths as $colIdx => $width) {
            $ws->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx))->setWidth($width);
        }
        $this->configurePage($ws);

        foreach ([1, 2, 3, 4] as $r) {
            $ws->getRowDimension($r)->setRowHeight(18);
        }

        $ws->mergeCells('A1:A4');
        $ws->mergeCells('B1:G1');
        $ws->mergeCells('B2:G3');
        $ws->mergeCells('B4:G4');
        $ws->mergeCells('H1:H4');
        $ws->mergeCells('I1:I3');

        $ws->getStyle('A1:I4')->applyFromArray(['borders' => $this->boxBorder()]);

        $ws->setCellValue('B1', 'Document Title:');
        $ws->getStyle('B1')->applyFromArray([
            'font' => $this->fontSmall(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $ws->setCellValue('B2', $title);
        $ws->getStyle('B2')->applyFromArray([
            'font' => $this->fontTitle(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        $ws->setCellValue('B4', "Document No:    {$docNo}");
        $ws->getStyle('B4')->applyFromArray([
            'font' => $this->fontLabel(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $ws->setCellValue('H1', "Rev No\n{$revNo}");
        $ws->getStyle('H1')->applyFromArray([
            'font' => $this->fontSubtitle(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        $ws->setCellValue('I4', 'PHILHEALTH ACCREDITED');
        $ws->getStyle('I4')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 7.5, 'bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        $this->addLogos($ws, $assetsDir, 'A1', 'I1');
    }

    private function addPatientBox(Worksheet $ws, int $startRow = 6): int
    {
        $r1 = $startRow;
        $r2 = $startRow + 1;
        $r3 = $startRow + 2;
        $r4 = $startRow + 3;
        $r5 = $startRow + 4;

        $ws->getRowDimension($r1)->setRowHeight(15);
        $ws->getRowDimension($r2)->setRowHeight(20);
        $ws->getRowDimension($r3)->setRowHeight(15);
        $ws->getRowDimension($r4)->setRowHeight(14);
        $ws->getRowDimension($r5)->setRowHeight(19);

        // Top half: Name + Ward/Room
        $ws->mergeCells("A{$r1}:G{$r1}");
        $ws->mergeCells("H{$r1}:I{$r1}");
        $ws->mergeCells("A{$r2}:B{$r2}");
        $ws->mergeCells("C{$r2}:E{$r2}");
        $ws->mergeCells("F{$r2}:G{$r2}");
        $ws->mergeCells("H{$r2}:I{$r2}");

        $ws->getStyle("A{$r1}:I{$r2}")->applyFromArray(['borders' => $this->boxBorder()]);
        $ws->setCellValue("A{$r1}", 'NAME OF PATIENT:');
        $ws->getStyle("A{$r1}")->applyFromArray(['font' => $this->fontLabel()]);
        $ws->setCellValue("H{$r1}", 'WARD/ROOM:');
        $ws->getStyle("H{$r1}")->applyFromArray(['font' => $this->fontLabel()]);

        $ws->setCellValue("A{$r2}", '=IF(TRIM(INPUT!B57)="",INPUT!B2,IF(TRIM(INPUT!B2)="",INPUT!B57,INPUT!B2&", "&INPUT!B57))');
        $ws->setCellValue("C{$r2}", '=INPUT!B3');
        $ws->setCellValue("F{$r2}", '=INPUT!B4');
        $ws->setCellValue("H{$r2}", '=INPUT!B8');
        foreach (["A{$r2}", "C{$r2}", "F{$r2}", "H{$r2}"] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontValue(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // Sub-labels row
        $ws->mergeCells("A{$r3}:B{$r3}");
        $ws->mergeCells("C{$r3}:E{$r3}");
        $ws->mergeCells("F{$r3}:G{$r3}");
        $ws->mergeCells("H{$r3}:I{$r3}");
        $ws->getStyle("A{$r3}:I{$r3}")->applyFromArray(['borders' => $this->boxBorder()]);
        $ws->setCellValue("A{$r3}", 'Last Name');
        $ws->setCellValue("C{$r3}", 'First Name');
        $ws->setCellValue("F{$r3}", 'Middle Name');
        foreach (["A{$r3}", "C{$r3}", "F{$r3}"] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontSmall(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // Bottom half: Age, Sex, Civil Status, Hospital Number
        $ws->mergeCells("A{$r4}:B{$r4}");
        $ws->mergeCells("C{$r4}:D{$r4}");
        $ws->mergeCells("E{$r4}:F{$r4}");
        $ws->mergeCells("G{$r4}:I{$r4}");
        $ws->mergeCells("A{$r5}:B{$r5}");
        $ws->mergeCells("C{$r5}:D{$r5}");
        $ws->mergeCells("E{$r5}:F{$r5}");
        $ws->mergeCells("G{$r5}:I{$r5}");
        $ws->getStyle("A{$r4}:I{$r5}")->applyFromArray(['borders' => $this->boxBorder()]);

        $ws->setCellValue("A{$r4}", 'AGE:');
        $ws->setCellValue("C{$r4}", 'SEX:');
        $ws->setCellValue("E{$r4}", 'CIVIL STATUS:');
        $ws->setCellValue("G{$r4}", 'HOSPITAL NUMBER:');
        foreach (["A{$r4}", "C{$r4}", "E{$r4}", "G{$r4}"] as $ref) {
            $ws->getStyle($ref)->applyFromArray(['font' => $this->fontLabel()]);
        }

        $ws->setCellValue("A{$r5}", '=INPUT!B5');
        $ws->setCellValue("C{$r5}", '=INPUT!B6');
        $ws->setCellValue("E{$r5}", '=INPUT!B7');
        $ws->setCellValue("G{$r5}", '=INPUT!B9');
        foreach (["A{$r5}", "C{$r5}", "E{$r5}", "G{$r5}"] as $ref) {
            $ws->getStyle($ref)->applyFromArray([
                'font' => $this->fontValue(),
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        return $r5 + 1;
    }

    private function addThumbmarkBlock(Worksheet $ws, int $row): void
    {
        $ws->mergeCells("F{$row}:I{$row}");
        $ws->setCellValue("F{$row}", '✓___________________________________');
        $ws->getStyle("F{$row}")->applyFromArray([
            'font' => $this->fontValue(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $next = $row + 1;
        $ws->mergeCells("F{$next}:I{$next}");
        $ws->setCellValue("F{$next}", 'Pirma o tuo nga “thumbmark” sang pasyente o sang tawo nga nagahatag sang pagpahanugot');
        $ws->getStyle("F{$next}")->applyFromArray([
            'font' => $this->fontSmall(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'wrapText' => true],
        ]);
        $ws->getRowDimension($next)->setRowHeight(26);
    }

    private function addWitnessRow(
        Worksheet $ws,
        int $row,
        string $leftVal,
        string $rightVal,
        string $leftLabel,
        string $rightLabel,
    ): void {
        $ws->mergeCells("A{$row}:D{$row}");
        $ws->mergeCells("F{$row}:I{$row}");
        $ws->setCellValue("A{$row}", $leftVal);
        $ws->setCellValue("F{$row}", $rightVal);
        $ws->getStyle("A{$row}:D{$row}")->applyFromArray([
            'borders' => $this->bottomLine(),
            'font' => $this->fontValue(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $ws->getStyle("F{$row}:I{$row}")->applyFromArray([
            'borders' => $this->bottomLine(),
            'font' => $this->fontValue(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $labelRow = $row + 1;
        $ws->mergeCells("A{$labelRow}:D{$labelRow}");
        $ws->mergeCells("F{$labelRow}:I{$labelRow}");
        $ws->setCellValue("A{$labelRow}", $leftLabel);
        $ws->setCellValue("F{$labelRow}", $rightLabel);
        $ws->getStyle("A{$labelRow}")->applyFromArray([
            'font' => $this->fontSmall(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $ws->getStyle("F{$labelRow}")->applyFromArray([
            'font' => $this->fontSmall(),
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
    }

    private function addLogos(Worksheet $ws, string $assetsDir, string $capizCell, string $rmphCell): void
    {
        $capizPath = rtrim($assetsDir, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'logo_capiz.jpg';
        $rmphPath = rtrim($assetsDir, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'logo_rmph.jpg';

        if (is_file($capizPath)) {
            $imgLeft = new Drawing();
            $imgLeft->setName('Province of Capiz Logo');
            $imgLeft->setPath($capizPath);
            $imgLeft->setWidth(62);
            $imgLeft->setHeight(62);
            $imgLeft->setCoordinates($capizCell);
            $imgLeft->setOffsetX(6);
            $imgLeft->setOffsetY(4);
            $imgLeft->setWorksheet($ws);
        }

        if (is_file($rmphPath)) {
            $imgRight = new Drawing();
            $imgRight->setName('RMPH Logo');
            $imgRight->setPath($rmphPath);
            $imgRight->setWidth(56);
            $imgRight->setHeight(56);
            $imgRight->setCoordinates($rmphCell);
            $imgRight->setOffsetX(14);
            $imgRight->setOffsetY(4);
            $imgRight->setWorksheet($ws);
        }
    }

    private function configurePage(Worksheet $ws): void
    {
        $ws->getPageSetup()->setOrientation(PageSetup::ORIENTATION_PORTRAIT);
        $ws->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_LETTER);
        $ws->getSheetView()->setView('normal');
        $ws->getPageSetup()->setFitToPage(true);
        $ws->getPageSetup()->setFitToWidth(1);
        $ws->getPageSetup()->setFitToHeight(1);
        $ws->getPageMargins()->setLeft(0.4);
        $ws->getPageMargins()->setRight(0.4);
        $ws->getPageMargins()->setTop(0.35);
        $ws->getPageMargins()->setBottom(0.35);
    }

    /**
     * @return array<string, mixed>
     */
    private function boxBorder(): array
    {
        return [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => '000000'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function bottomLine(): array
    {
        return [
            'bottom' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => '000000'],
            ],
        ];
    }

    /** @return array<string, mixed> */
    private function fontTitle(): array
    {
        return ['name' => 'Calibri', 'size' => 13, 'bold' => true];
    }

    /** @return array<string, mixed> */
    private function fontSubtitle(): array
    {
        return ['name' => 'Calibri', 'size' => 10, 'bold' => true];
    }

    /** @return array<string, mixed> */
    private function fontLabel(): array
    {
        return ['name' => 'Calibri', 'size' => 9, 'bold' => true];
    }

    /** @return array<string, mixed> */
    private function fontValue(): array
    {
        return ['name' => 'Calibri', 'size' => 10, 'bold' => true];
    }

    /** @return array<string, mixed> */
    private function fontBody(): array
    {
        return ['name' => 'Calibri', 'size' => 9.5];
    }

    /** @return array<string, mixed> */
    private function fontSmall(): array
    {
        return ['name' => 'Calibri', 'size' => 8];
    }
}

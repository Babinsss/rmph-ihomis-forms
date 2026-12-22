<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class IhomisClient
{
    private const FORBIDDEN_SQL_PATTERN = '/\b(INSERT|UPDATE|DELETE|DROP|ALTER|TRUNCATE|CREATE|REPLACE|GRANT|REVOKE|CALL|EXEC|INTO\s+OUTFILE|INTO\s+DUMPFILE|LOAD_FILE|SET\s+GLOBAL)\b/i';

    private const DEMO_PATIENTS = [
        [
            'hospital_number' => '000000000131506',
            'case_number' => '2026-011842',
            'last_name' => 'JOSEPH',
            'first_name' => 'JEE ANTONETTE',
            'middle_name' => 'BURGOS',
            'suffix' => '',
            'sex_code' => 'F',
            'birth_date' => '2015-05-10',
            'birth_place' => 'ROXAS CITY, CAPIZ',
            'civil_status_code' => 'C',
            'nationality_code' => 'FILIP',
            'religion' => 'ROMAN CATHOLIC',
            'ward_code' => 'PW',
            'ward_name' => 'PW',
            'room_name' => '',
            'address_street' => '',
            'address_barangay' => '',
            'address_city' => 'Roxas City',
            'address_province' => 'Capiz',
            'permanent_address' => 'Roxas City, Capiz',
            'spouse_first' => '',
            'spouse_middle' => '',
            'spouse_last' => '',
            'father_first' => 'ANTONIO',
            'father_middle' => '',
            'father_last' => 'JOSEPH',
            'father_address' => 'Roxas City, Capiz',
            'mother_first' => 'MARIA',
            'mother_middle' => '',
            'mother_last' => 'BURGOS',
            'mother_address' => 'Roxas City, Capiz',
        ],
        [
            'hospital_number' => '121425',
            'case_number' => '2026-011905',
            'last_name' => 'LEBRON',
            'first_name' => 'JAMES',
            'middle_name' => '',
            'suffix' => '',
            'sex_code' => 'M',
            'birth_date' => '1996-02-14',
            'birth_place' => 'PANAY, CAPIZ',
            'civil_status_code' => 'S',
            'nationality_code' => 'FILIP',
            'religion' => 'ROMAN CATHOLIC',
            'ward_code' => 'MW',
            'ward_name' => 'MEDICAL WARD',
            'room_name' => 'BED 4',
            'address_street' => '',
            'address_barangay' => '',
            'address_city' => 'Panay',
            'address_province' => 'Capiz',
            'permanent_address' => 'Panay',
            'spouse_first' => '',
            'spouse_middle' => '',
            'spouse_last' => '',
            'father_first' => '',
            'father_middle' => '',
            'father_last' => '',
            'father_address' => '',
            'mother_first' => '',
            'mother_middle' => '',
            'mother_last' => '',
            'mother_address' => '',
        ],
        [
            'hospital_number' => '000000000204819',
            'case_number' => '2026-012011',
            'last_name' => 'DELA CRUZ',
            'first_name' => 'MARIA CLARA',
            'middle_name' => 'REYES',
            'suffix' => '',
            'sex_code' => 'F',
            'birth_date' => '1984-08-22',
            'birth_place' => 'ROXAS CITY, CAPIZ',
            'civil_status_code' => 'M',
            'nationality_code' => 'FILIP',
            'religion' => 'ROMAN CATHOLIC',
            'ward_code' => 'OB',
            'ward_name' => 'OB WARD',
            'room_name' => 'RM 2',
            'address_street' => '',
            'address_barangay' => 'Brgy. Tanque',
            'address_city' => 'Roxas City',
            'address_province' => 'Capiz',
            'permanent_address' => 'Brgy. Tanque, Roxas City, Capiz',
            'spouse_first' => 'JUAN',
            'spouse_middle' => '',
            'spouse_last' => 'DELA CRUZ',
            'father_first' => 'PEDRO',
            'father_middle' => '',
            'father_last' => 'REYES',
            'father_address' => 'Roxas City, Capiz',
            'mother_first' => 'ELENA',
            'mother_middle' => '',
            'mother_last' => 'SANTOS',
            'mother_address' => 'Roxas City, Capiz',
        ],
    ];

    private string $dbMode;
    private int $hpercodeLength;
    private string $host;
    private int $port;
    private string $database;

    /** @var array<string, mixed> */
    private array $mapping;

    /**
     * @param  array<string, mixed>|null  $mapping
     */
    public function __construct(?array $mapping = null)
    {
        $this->dbMode = strtolower(trim((string) config('ihomis.db_mode', 'demo')));
        $this->hpercodeLength = (int) config('ihomis.hpercode_length', 15);
        $this->host = (string) config('ihomis.host', '127.0.0.1');
        $this->port = (int) config('ihomis.port', 3306);
        $this->database = (string) config('ihomis.database', 'ihomis');
        $this->mapping = $mapping ?? $this->loadMapping();

        foreach (($this->mapping['queries'] ?? []) as $queryName => $sql) {
            try {
                self::validateReadonlySql((string) $sql);
            } catch (InvalidArgumentException $exc) {
                throw new InvalidArgumentException("Invalid query '{$queryName}': {$exc->getMessage()}", 0, $exc);
            }
        }
    }

    /**
     * Ensure SQL template is a single read-only SELECT statement.
     */
    public static function validateReadonlySql(string $sql): void
    {
        $stripped = rtrim(trim($sql), ';');
        if (! str_starts_with(strtoupper($stripped), 'SELECT')) {
            throw new InvalidArgumentException('Only SELECT queries are permitted in read-only iHOMIS mode.');
        }
        if (str_contains($stripped, ';')) {
            throw new InvalidArgumentException('Multiple SQL statements are not permitted.');
        }
        if (preg_match(self::FORBIDDEN_SQL_PATTERN, $stripped, $matches) === 1) {
            throw new InvalidArgumentException("Forbidden SQL keyword detected: {$matches[1]}");
        }
    }

    /**
     * Check whether demo mode or read-only MySQL connection is healthy.
     *
     * @return array{status: string, db_mode: string, db_connected: bool, message: string}
     */
    public function checkHealth(): array
    {
        if ($this->dbMode !== 'mysql') {
            return [
                'status' => 'ok',
                'db_mode' => 'demo',
                'db_connected' => true,
                'message' => 'Running in Demo Mode with sample RMPH patients. Set DB_MODE=mysql in .env for live iHOMIS.',
            ];
        }

        $conn = null;
        try {
            $conn = DB::connection('ihomis');
            $conn->statement('SET SESSION TRANSACTION READ ONLY');
            $conn->selectOne('SELECT 1 AS ok');

            return [
                'status' => 'ok',
                'db_mode' => 'mysql',
                'db_connected' => true,
                'message' => "Connected read-only to iHOMIS MySQL ({$this->host}:{$this->port}/{$this->database}).",
            ];
        } catch (\Throwable $exc) {
            return [
                'status' => 'degraded',
                'db_mode' => 'mysql',
                'db_connected' => false,
                'message' => "MySQL read-only connection failed: {$exc->getMessage()}",
            ];
        } finally {
            if ($conn !== null) {
                try {
                    $conn->disconnect();
                } catch (\Throwable) {
                    // Ignore disconnect errors during health check cleanup
                }
            }
        }
    }

    /**
     * Return all built-in demo patients for quick testing in demo mode.
     *
     * @return array<int, array<string, string>>
     */
    public function listDemoPatients(): array
    {
        if ($this->dbMode === 'mysql') {
            return [];
        }

        return array_map(
            fn (array $row): array => $this->buildPatientRecord($row, 'demo'),
            self::DEMO_PATIENTS,
        );
    }

    /**
     * Look up a patient by hospital number (raw or zero-padded).
     *
     * @return array<string, string>|null
     */
    public function findPatient(string $hospitalNumber): ?array
    {
        [$rawClean, $padded] = Formatters::normalizeHospitalNumber($hospitalNumber, $this->hpercodeLength);
        if ($rawClean === '') {
            return null;
        }

        if ($this->dbMode !== 'mysql') {
            foreach (self::DEMO_PATIENTS as $item) {
                [$itemClean, $itemPadded] = Formatters::normalizeHospitalNumber(
                    $item['hospital_number'],
                    $this->hpercodeLength,
                );
                if ($rawClean === $itemClean || $padded === $itemPadded) {
                    return $this->buildPatientRecord($item, 'demo');
                }
            }

            return null;
        }

        $patientSql = $this->normalizeSqlPlaceholders((string) ($this->mapping['queries']['patient_by_hpercode'] ?? ''));
        $wardSql = $this->normalizeSqlPlaceholders((string) ($this->mapping['queries']['latest_admission_ward'] ?? ''));
        self::validateReadonlySql($patientSql);
        self::validateReadonlySql($wardSql);

        $conn = DB::connection('ihomis');
        try {
            $conn->statement('SET SESSION TRANSACTION READ ONLY');
            $conn->beginTransaction();

            $patientRow = $conn->selectOne($patientSql, [$rawClean, $padded]);
            if ($patientRow === null) {
                return null;
            }

            $wardRow = $conn->selectOne($wardSql, [$rawClean, $padded]);
            $merged = array_merge((array) $patientRow, $wardRow !== null ? (array) $wardRow : []);

            return $this->buildPatientRecord($merged, 'mysql');
        } finally {
            try {
                if ($conn->transactionLevel() > 0) {
                    $conn->rollBack();
                }
            } catch (\Throwable) {
                // Ignore rollback cleanup errors
            }
            try {
                $conn->disconnect();
            } catch (\Throwable) {
                // Ignore disconnect cleanup errors
            }
        }
    }

    /**
     * @param  array<string, mixed>  $raw
     * @return array<string, string>
     */
    private function buildPatientRecord(array $raw, string $source): array
    {
        $lastName = mb_strtoupper(trim((string) ($raw['last_name'] ?? '')));
        $firstName = mb_strtoupper(trim((string) ($raw['first_name'] ?? '')));
        $middleName = mb_strtoupper(trim((string) ($raw['middle_name'] ?? '')));
        $suffix = mb_strtoupper(trim((string) ($raw['suffix'] ?? '')));

        $sexCode = mb_strtoupper(trim((string) ($raw['sex_code'] ?? '')));
        $sex = (string) ($this->mapping['sex_map'][$sexCode] ?? $sexCode);

        $birthDate = trim((string) ($raw['birth_date'] ?? ''));
        [$ageYears, $ageDisplay] = Formatters::computeAgeParts($birthDate);

        $cstatCode = mb_strtoupper(trim((string) ($raw['civil_status_code'] ?? '')));
        $civilStatus = (string) ($this->mapping['civil_status_map'][$cstatCode] ?? $cstatCode);

        $threshold = (int) ($this->mapping['child_age_threshold_years'] ?? 18);
        $autoChild = (bool) ($this->mapping['auto_child_civil_status_if_single_minor'] ?? true);
        if (
            $autoChild
            && $ageYears !== null
            && $ageYears < $threshold
            && in_array($civilStatus, ['', 'SINGLE'], true)
        ) {
            $civilStatus = 'CHILD';
        }

        $wardRoom = Formatters::formatWardRoom(
            $raw['ward_code'] ?? null,
            $raw['ward_name'] ?? null,
            $raw['room_name'] ?? null,
        );

        $permanentAddress = trim((string) ($raw['permanent_address'] ?? ''));
        $permanentAddress = (string) preg_replace('/\s*,\s*(?:,\s*)+/', ', ', $permanentAddress);
        $permanentAddress = trim($permanentAddress, " ,\t\n\r\0\x0B");

        $addressStreet = trim((string) ($raw['address_street'] ?? ''), " ,.\t\n\r\0\x0B");
        $addressBarangay = trim((string) ($raw['address_barangay'] ?? ''));
        $addressCity = trim((string) ($raw['address_city'] ?? ''));
        $addressProvince = trim((string) ($raw['address_province'] ?? ''));

        $natCode = mb_strtoupper(trim((string) ($raw['nationality_code'] ?? '')));
        $nationality = (string) ($this->mapping['nationality_map'][$natCode] ?? $natCode);
        $religion = mb_strtoupper(trim((string) ($raw['religion'] ?? '')));
        $birthPlace = mb_strtoupper(trim((string) ($raw['birth_place'] ?? '')));

        $spouseName = Formatters::formatFullNameInline(
            (string) ($raw['spouse_first'] ?? ''),
            (string) ($raw['spouse_middle'] ?? ''),
            (string) ($raw['spouse_last'] ?? ''),
        );
        $fatherName = Formatters::formatFullNameInline(
            (string) ($raw['father_first'] ?? ''),
            (string) ($raw['father_middle'] ?? ''),
            (string) ($raw['father_last'] ?? ''),
        );
        $motherName = Formatters::formatFullNameInline(
            (string) ($raw['mother_first'] ?? ''),
            (string) ($raw['mother_middle'] ?? ''),
            (string) ($raw['mother_last'] ?? ''),
        );

        return [
            'hospital_number' => trim((string) ($raw['hospital_number'] ?? '')),
            'case_number' => trim((string) ($raw['case_number'] ?? '')),
            'last_name' => $lastName,
            'first_name' => $firstName,
            'middle_name' => $middleName,
            'suffix' => $suffix,
            'full_name_inline' => Formatters::formatFullNameInline($firstName, $middleName, $lastName, $suffix),
            'card_name' => Formatters::formatCardName($firstName, $middleName, $lastName, $suffix),
            'sex' => $sex,
            'birth_date' => $birthDate,
            'birth_date_card' => Formatters::formatCardDate($birthDate),
            'birth_place' => $birthPlace,
            'age' => $ageDisplay,
            'civil_status' => $civilStatus,
            'nationality' => $nationality,
            'religion' => $religion,
            'spouse_name' => $spouseName,
            'father_name' => $fatherName,
            'father_address' => trim((string) ($raw['father_address'] ?? '')),
            'mother_name' => $motherName,
            'mother_address' => trim((string) ($raw['mother_address'] ?? '')),
            'ward_room' => $wardRoom,
            'address_street' => $addressStreet,
            'address_barangay' => $addressBarangay,
            'address_city' => $addressCity,
            'address_province' => $addressProvince,
            'permanent_address' => $permanentAddress,
            'source' => $source === 'mysql' ? 'mysql' : 'demo',
        ];
    }

    /**
     * Support both PDO '?' placeholders and legacy Python '%s'/'%%' templates.
     */
    private function normalizeSqlPlaceholders(string $sql): string
    {
        return str_replace(['%s', '%%'], ['?', '%'], $sql);
    }

    /**
     * @return array<string, mixed>
     */
    private function loadMapping(): array
    {
        $path = (string) config('ihomis.mapping_path', config_path('ihomis_mapping.json'));
        if (! is_file($path)) {
            throw new RuntimeException("iHOMIS mapping file not found at {$path}");
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (! is_array($decoded)) {
            throw new RuntimeException("Invalid JSON in iHOMIS mapping file at {$path}");
        }

        return $decoded;
    }
}

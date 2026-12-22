<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormExportRequest;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ExcelExporter;
use App\Services\IhomisClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class FormsController extends Controller
{
    public function __construct(
        private readonly IhomisClient $ihomisClient,
        private readonly ExcelExporter $excelExporter,
    ) {
    }

    public function index(): InertiaResponse
    {
        return Inertia::render('Home', [
            'defaultAddress' => (string) config('ihomis.default_hospital_address', 'RMPH'),
            'defaultStretcher' => (string) config('ihomis.default_stretcher_location', 'STRETCHER/BENCH'),
            'initialHealth' => $this->ihomisClient->checkHealth(),
            'demoPatients' => $this->ihomisClient->listDemoPatients(),
        ]);
    }

    public function health(): JsonResponse
    {
        return response()->json($this->ihomisClient->checkHealth());
    }

    public function demoPatients(): JsonResponse
    {
        return response()->json($this->ihomisClient->listDemoPatients());
    }

    public function lookupPatient(Request $request, string $hospitalNumber): JsonResponse
    {
        try {
            $patient = $this->ihomisClient->findPatient($hospitalNumber);
        } catch (\Throwable $exc) {
            return response()->json([
                'detail' => "Error querying iHOMIS database: {$exc->getMessage()}",
            ], 503);
        }

        if ($patient === null) {
            return response()->json([
                'detail' => "No patient found with Hospital Number '{$hospitalNumber}'.",
            ], 404);
        }

        AuditLog::record('patient_lookup', $request->user(), $request, [
            'hospital_number' => $patient['hospital_number'] ?? $hospitalNumber,
            'patient_name' => $patient['full_name_inline'] ?? null,
            'details' => 'Looked up patient via '.strtoupper((string) ($patient['source'] ?? 'demo')).'.',
        ]);

        return response()->json($patient);
    }

    public function exportXlsx(FormExportRequest $request): Response
    {
        $payload = $request->validated();

        /** @var User|null $user */
        $user = $request->user();
        if ($user !== null) {
            // Strictly lock printed/exported staff name to the authenticated account
            $payload['admitting_staff'] = $user->name;
        }

        $xlsxBytes = $this->excelExporter->buildFilledWorkbook(
            $payload,
            (string) config('ihomis.assets_dir', public_path('assets')),
        );

        $safeHosp = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $payload['hospital_number']) ?: 'patient';
        $filename = "RMPH_Forms_{$safeHosp}.xlsx";

        $patientName = trim(implode(' ', array_filter([
            (string) ($payload['first_name'] ?? ''),
            (string) ($payload['last_name'] ?? ''),
            (string) ($payload['suffix'] ?? ''),
        ])));

        AuditLog::record('export_xlsx', $user, $request, [
            'hospital_number' => (string) $payload['hospital_number'],
            'patient_name' => $patientName !== '' ? mb_strtoupper($patientName) : null,
            'details' => "Exported workbook {$filename}.",
        ]);

        return response($xlsxBytes, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function logPrint(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:packet,single'],
            'form_tab' => ['nullable', 'string', 'max:40'],
            'hospital_number' => ['nullable', 'string', 'max:50'],
            'patient_name' => ['nullable', 'string', 'max:255'],
        ]);

        $action = $validated['mode'] === 'packet' ? 'print_packet' : 'print_single';
        $tab = $validated['form_tab'] ?? 'ALL';

        AuditLog::record($action, $request->user(), $request, [
            'hospital_number' => $validated['hospital_number'] ?: null,
            'patient_name' => $validated['patient_name'] ?: null,
            'details' => $validated['mode'] === 'packet'
                ? 'Triggered Print Admission Packet.'
                : "Triggered Print Tab / PDF ({$tab}).",
        ]);

        return response()->json(['ok' => true]);
    }
}

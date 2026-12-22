<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormExportRequest;
use App\Services\ExcelExporter;
use App\Services\IhomisClient;
use Illuminate\Http\JsonResponse;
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

    public function lookupPatient(string $hospitalNumber): JsonResponse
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

        return response()->json($patient);
    }

    public function exportXlsx(FormExportRequest $request): Response
    {
        $payload = $request->validated();
        $xlsxBytes = $this->excelExporter->buildFilledWorkbook(
            $payload,
            (string) config('ihomis.assets_dir', public_path('assets')),
        );

        $safeHosp = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $payload['hospital_number']) ?: 'patient';
        $filename = "RMPH_Forms_{$safeHosp}.xlsx";

        return response($xlsxBytes, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}

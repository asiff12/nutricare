<?php

namespace App\Http\Controllers;

use App\Exports\PasienTemplateExport;
use App\Http\Requests\PasienImportConfirmRequest;
use App\Http\Requests\PasienImportUploadRequest;
use App\Imports\PasienImport;
use Illuminate\Support\Str;
use App\Services\PasienImportService;
use Maatwebsite\Excel\Facades\Excel;

class PasienImportController extends Controller
{
    public function show()
    {
        return view('pasien.import');
    }

    public function uploadAndPreview(PasienImportUploadRequest $request)
    {
        $import = new PasienImport();

        Excel::import($import, $request->file('file'));

        $errors = $import->getRowErrors();
        $validRows = $import->getValidRows();
        $importKey = (string) Str::uuid();

        session()->put($this->sessionKey($importKey), $validRows);

        return view('pasien.import-preview', [
            'errors' => $errors,
            'validRows' => $validRows,
            'importKey' => $importKey,
        ]);
    }

    public function downloadTemplate()
    {
        return Excel::download(new PasienTemplateExport(), 'template_import_pasien.xlsx');
    }

    public function confirm(PasienImportConfirmRequest $request, PasienImportService $service)
    {
        $importKey = (string) $request->input('import_key');
        $rows = session()->get($this->sessionKey($importKey), []);

        if (empty($rows)) {
            return redirect('/pasien/import')->with('error', 'Data import tidak ditemukan atau sudah kadaluarsa.');
        }

        $result = $service->commit($rows);
        session()->forget($this->sessionKey($importKey));

        return view('pasien.import-result', [
            'imported' => $result['imported'],
            'errors' => $result['errors'],
        ]);
    }

    private function sessionKey(string $key): string
    {
        return 'pasien_import:' . $key;
    }
}


<?php

namespace App\Imports;

use App\Models\BahanMakanan;
use App\Models\JenisDiet;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Throwable;

class PasienImport implements ToCollection, WithHeadingRow, WithStartRow, WithChunkReading
{
    use Importable;

    private array $rowErrors = [];
    private array $validRows = [];
    private array $existingNoRm = [];
    private array $dietMap = [];
    private array $bahanMap = [];
    private array $noRmInFile = [];
    private int $processedRows = 0;

    public function __construct()
    {
        $this->existingNoRm = Pasien::query()->pluck('no_rm')->all();

        $this->dietMap = JenisDiet::query()
            ->get(['id', 'nama_diet'])
            ->mapWithKeys(function (JenisDiet $diet) {
                return [$this->normalizeKey($diet->nama_diet) => $diet->id];
            })
            ->all();

        $this->bahanMap = BahanMakanan::query()
            ->get(['id', 'nama_bahan'])
            ->mapWithKeys(function (BahanMakanan $bahan) {
                return [strtolower(trim($bahan->nama_bahan)) => $bahan->id];
            })
            ->all();
    }

    public function startRow(): int
    {
        // Assuming heading row is first row
        return 2;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function collection(Collection $rows)
    {
        // Note: This import is only for preview/validation.
        // Actual saving happens in controller/service after user confirms.
        foreach ($rows as $row) {
            $rowNumber = $this->startRow() + $this->processedRows;
            $this->processedRows++;

            $data = $row->toArray();
            if ($this->isRowEmpty($data)) {
                continue;
            }

            $this->validateRow($data, $rowNumber);
        }
    }

    public function validateRow(array $data, int $rowNumber): void
    {
        $noRm = trim((string) Arr::get($data, 'no_rm'));
        $nama = trim((string) Arr::get($data, 'nama'));
        $tanggalLahir = Arr::get($data, 'tanggal_lahir');
        $jenisKelamin = trim((string) Arr::get($data, 'jenis_kelamin'));
        $diet = trim((string) Arr::get($data, 'diet'));
        $umur = Arr::get($data, 'umur');
        $alergiRaw = trim((string) Arr::get($data, 'alergi'));
        $penyakit = trim((string) Arr::get($data, 'penyakit'));
        $kalori = $this->findFuzzyKey($data, ['kalori', 'energi']);
        $protein = $this->findFuzzyKey($data, ['protein']);
        $lemak = $this->findFuzzyKey($data, ['lemak']);
        $karbo = $this->findFuzzyKey($data, ['karbo', 'karbohidrat']);
        $gula = $this->findFuzzyKey($data, ['gula']);
        $natrium = $this->findFuzzyKey($data, ['natrium', 'sodium']);
        $serat = $this->findFuzzyKey($data, ['serat']);

        $errors = [];

        if ($noRm === '' || $noRm === null) {
            $errors[] = 'no_rm wajib diisi.';
        } elseif (in_array($noRm, $this->existingNoRm, true)) {
            $errors[] = 'no_rm sudah digunakan (harus unik).';
        } elseif (in_array($noRm, $this->noRmInFile, true)) {
            $errors[] = 'no_rm duplikat di file.';
        } else {
            $this->noRmInFile[] = $noRm;
        }

        if ($nama === '') {
            $errors[] = 'nama wajib diisi.';
        }

        $parsedTanggal = null;

        try {
            $parsedTanggal = $this->normalizeTanggalLahir($tanggalLahir);
            if ($parsedTanggal === null) {
                $errors[] = 'tanggal_lahir tidak valid.';
            }
        } catch (Throwable) {
            $errors[] = 'tanggal_lahir tidak valid.';
        }

        $jenisKelamin = strtoupper($jenisKelamin);
        if (!in_array($jenisKelamin, ['L', 'P', 'LAKI-LAKI', 'PEREMPUAN'], true)) {
            $errors[] = 'jenis_kelamin harus L atau P.';
        }

        $dietNames = $this->parseAlergi($diet); // Re-using parseAlergi as it just splits by comma
        $dietIds = [];
        if (empty($dietNames)) {
            $errors[] = 'diet tidak boleh kosong.';
        } else {
            foreach ($dietNames as $dName) {
                $dietKey = $this->normalizeKey($dName);
                if (!array_key_exists($dietKey, $this->dietMap)) {
                    $errors[] = 'diet "' . $dName . '" tidak ditemukan di master jenis diet.';
                    continue;
                }
                $dietIds[] = $this->dietMap[$dietKey];
            }
        }

        if ($umur === null || $umur === '') {
            $errors[] = 'umur wajib diisi.';
        } elseif (!is_numeric($umur) || (int) $umur < 0) {
            $errors[] = 'umur harus berupa angka valid.';
        }

        $alergiNames = $this->parseAlergi($alergiRaw);
        $alergiIds = [];
        foreach ($alergiNames as $alergiName) {
            $key = strtolower($alergiName);
            if (!array_key_exists($key, $this->bahanMap)) {
                $errors[] = 'alergi "' . $alergiName . '" tidak ditemukan di master bahan makanan.';
                continue;
            }
            $alergiIds[] = $this->bahanMap[$key];
        }

        if (!empty($errors)) {
            $this->rowErrors[] = [
                'row' => $rowNumber,
                'no_rm' => $noRm,
                'errors' => $errors,
            ];
            return;
        }

        $this->validRows[] = [
            'row' => $rowNumber,
            'no_rm' => $noRm,
            'nama' => $nama,
            'umur' => (int) $umur,
            'tanggal_lahir' => $parsedTanggal->format('Y-m-d'),
            'jenis_kelamin' => $this->mapJenisKelamin($jenisKelamin),
            'penyakit' => $penyakit,
            'diet_ids' => $dietIds,
            'diet_names' => $dietNames,
            'alergi_ids' => $alergiIds,
            'alergi_names' => $alergiNames,
            'kalori' => (float) $kalori,
            'protein' => (float) $protein,
            'lemak' => (float) $lemak,
            'karbohidrat' => (float) $karbo,
            'gula' => (float) $gula,
            'natrium' => (float) $natrium,
            'serat' => (float) $serat,
        ];
    }

    public function getRowErrors(): array
    {
        return $this->rowErrors;
    }

    public function getValidRows(): array
    {
        return $this->validRows;
    }

    private function parseAlergi(string $raw): array
    {
        if ($raw === '') {
            return [];
        }

        $parts = array_map('trim', explode(',', $raw));
        return array_values(array_filter($parts, fn ($value) => $value !== ''));
    }

    private function normalizeTanggalLahir(mixed $value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return Carbon::instance(ExcelDate::excelToDateTimeObject($value));
        }

        return Carbon::parse($value);
    }

    private function mapJenisKelamin(string $value): string
    {
        $upper = strtoupper($value);
        return $upper === 'P' || $upper === 'PEREMPUAN' ? 'Perempuan' : 'Laki-laki';
    }

    private function normalizeKey(string $value): string
    {
        $value = strtolower(trim($value));
        $value = str_replace(' ', '_', $value);
        return preg_replace('/_+/', '_', $value) ?? $value;
    }

    private function isRowEmpty(array $data): bool
    {
        foreach ($data as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function findFuzzyKey(array $data, array $searchKeys): mixed
    {
        foreach ($data as $key => $value) {
            foreach ($searchKeys as $searchKey) {
                if (str_contains(strtolower($key), strtolower($searchKey))) {
                    return $value;
                }
            }
        }
        return null;
    }
}


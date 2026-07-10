<?php

namespace App\Services;

use App\Models\Alergi;
use App\Models\DietPasien;
use App\Models\Pasien;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\Database\QueryException;
use Throwable;

class PasienImportService
{
    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array{imported:int, errors:array<int, array<string, mixed>>}
     */
    public function commit(array $rows): array
    {
        $imported = 0;
        $errors = [];
        $existingNoRm = Pasien::query()->pluck('no_rm')->all();

        foreach ($rows as $row) {
            $noRm = (string) Arr::get($row, 'no_rm');
            $rowNumber = (int) Arr::get($row, 'row', 0);

            if (in_array($noRm, $existingNoRm, true)) {
                $errors[] = [
                    'row' => $rowNumber,
                    'no_rm' => $noRm,
                    'errors' => ['no_rm sudah digunakan (harus unik).'],
                ];
                continue;
            }

            try {
                DB::transaction(function () use ($row) {
                    $pasien = Pasien::create([
                        'no_rm' => Arr::get($row, 'no_rm'),
                        'nama' => Arr::get($row, 'nama'),
                        'umur' => Arr::get($row, 'umur'),
                        'tanggal_lahir' => Arr::get($row, 'tanggal_lahir'),
                        'jenis_kelamin' => Arr::get($row, 'jenis_kelamin'),
                        'nama_penyakit' => Arr::get($row, 'penyakit'),
                    ]);

                    $dietIds = Arr::get($row, 'diet_ids', []);
                    if (!empty($dietIds)) {
                        $dietRows = array_map(function ($dietId) use ($pasien) {
                            return [
                                'pasien_id' => $pasien->id,
                                'jenis_diet_id' => $dietId,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }, $dietIds);

                        DietPasien::insert($dietRows);
                    }

                    \App\Models\KebutuhanGiziPasien::create([
                        'pasien_id' => $pasien->id,
                        'kalori' => Arr::get($row, 'kalori', 0),
                        'protein' => Arr::get($row, 'protein', 0),
                        'lemak' => Arr::get($row, 'lemak', 0),
                        'karbohidrat' => Arr::get($row, 'karbohidrat', 0),
                        'gula' => Arr::get($row, 'gula', 0),
                        'natrium' => Arr::get($row, 'natrium', 0),
                        'serat' => Arr::get($row, 'serat', 0),
                    ]);

                    $alergiIds = Arr::get($row, 'alergi_ids', []);
                    if (!empty($alergiIds)) {
                        $alergiRows = array_map(function ($bahanId) use ($pasien) {
                            return [
                                'pasien_id' => $pasien->id,
                                'bahan_makanan_id' => $bahanId,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }, $alergiIds);

                        Alergi::insert($alergiRows);
                    }
                });

                $imported++;
                $existingNoRm[] = $noRm;
            } catch (QueryException $e) {
                $errors[] = [
                    'row' => $rowNumber,
                    'no_rm' => $noRm,
                    'errors' => ['Gagal menyimpan baris (duplikat atau constraint).'],
                ];
            } catch (Throwable $e) {
                $errors[] = [
                    'row' => $rowNumber,
                    'no_rm' => $noRm,
                    'errors' => ['Gagal menyimpan baris.'],
                ];
            }
        }

        return [
            'imported' => $imported,
            'errors' => $errors,
        ];
    }
}

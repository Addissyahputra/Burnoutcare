<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cookie;
use Carbon\Carbon;

class ScreeningController extends Controller
{
    // Helper untuk mengambil screening_id dari session atau cookie (cadangan saat refresh/session habis)
    private function getScreeningId()
    {
        $screeningId = session('screening_id');

        if (!$screeningId) {
            $screeningId = Cookie::get('screening_id');

            if ($screeningId) {
                session(['screening_id' => $screeningId]);
            }
        }

        return $screeningId;
    }

    // 1. Menampilkan halaman identitas
    public function create()
    {
        return view('screening.identity');
    }

    // 2. Menyimpan identitas dan membuat data skrining
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
        ], [
            'name.required' => 'Nama responden wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.date_format' => 'Format tanggal lahir tidak valid.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'gender.in' => 'Pilihan jenis kelamin tidak valid.',
        ]);

        // Mengambil tahun dari tanggal lahir
        $birthYear = Carbon::createFromFormat(
            'Y-m-d',
            $validated['birth_date']
        )->year;

        // Validasi kriteria generasi Milenial
        if ($birthYear < 1981 || $birthYear > 1996) {
            return back()
                ->withInput()
                ->withErrors([
                    'birth_date' => 'Skrining ini ditujukan untuk responden kelahiran 1981–1996.',
                ]);
        }

        $screeningId = DB::transaction(function () use (
            $validated,
            $birthYear
        ) {
            $nextNumber = DB::table('respondents')->max('id') + 1;

            $respondentCode = 'R' . str_pad(
                $nextNumber,
                2,
                '0',
                STR_PAD_LEFT
            );

            $respondentId = DB::table('respondents')->insertGetId([
                'respondent_code' => $respondentCode,
                'name' => $validated['name'],
                'birth_date' => $validated['birth_date'],
                'gender' => $validated['gender'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return DB::table('screenings')->insertGetId([
                'respondent_id' => $respondentId,
                'screening_date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        // Simpan di session DAN cookie (berlaku 30 hari / 43200 menit)
        session(['screening_id' => $screeningId]);
        Cookie::queue('screening_id', $screeningId, 60 * 24 * 30);

        return redirect()->route('screening.questions');
    }

    // 3. Menampilkan pertanyaan dari database
    public function questions()
    {
        $screeningId = $this->getScreeningId();

        if (!$screeningId) {
            return redirect()->route('screening.identity')
                ->with('error', 'Silakan isi identitas terlebih dahulu.');
        }

        $screening = DB::table('screenings')
            ->join('respondents', 'screenings.respondent_id', '=', 'respondents.id')
            ->where('screenings.id', $screeningId)
            ->select(
                'screenings.id as screening_id',
                'respondents.name',
                'respondents.respondent_code'
            )
            ->first();

        if (!$screening) {
            session()->forget('screening_id');
            Cookie::queue(Cookie::forget('screening_id'));

            return redirect()->route('screening.identity');
        }

        $dimensions = DB::table('dimensions')
            ->orderBy('id')
            ->get();

        $indicators = DB::table('indicators')
            ->orderBy('code')
            ->get()
            ->groupBy('dimension_id');

        return view('screening.questions', compact(
            'screening',
            'dimensions',
            'indicators'
        ));
    }

    // 4. Menyimpan jawaban dan menghitung CF
    public function storeAnswers(Request $request)
    {
        $screeningId = $this->getScreeningId();

        if (!$screeningId) {
            return redirect()->route('screening.identity')
                ->with('error', 'Sesi skrining tidak ditemukan.');
        }

        $screeningExists = DB::table('screenings')
            ->where('id', $screeningId)
            ->exists();

        if (!$screeningExists) {
            session()->forget('screening_id');
            Cookie::queue(Cookie::forget('screening_id'));

            return redirect()->route('screening.identity');
        }

        $indicators = DB::table('indicators')
            ->orderBy('code')
            ->get();

        $rules = [];

        foreach ($indicators as $indicator) {
            $rules['answers.' . $indicator->code] =
                'required|numeric|in:0,0.25,0.5,0.75,1';
        }

        $validated = Validator::make(
            $request->all(),
            $rules,
            [
                'required' => 'Semua pertanyaan wajib dijawab.',
                'in' => 'Pilihan jawaban tidak valid.',
            ]
        )->validate();

        // Mengambil bobot pakar dari database
        $expertWeights = DB::table('expert_weights')
            ->pluck('weight', 'indicator_id');

        foreach ($indicators as $indicator) {
            if (!$expertWeights->has($indicator->id)) {
                return back()
                    ->withInput()
                    ->with('error', 'Bobot pakar untuk ' . $indicator->code . ' belum tersedia.');
            }

            if ((float) $expertWeights[$indicator->id] <= 0) {
                return back()
                    ->withInput()
                    ->with('error', 'Bobot pakar untuk ' . $indicator->code . ' belum diisi.');
            }
        }

        DB::transaction(function () use (
            $screeningId,
            $indicators,
            $expertWeights,
            $validated
        ) {
            // Menghapus jawaban dan hasil sebelumnya
            DB::table('screening_details')
                ->where('screening_id', $screeningId)
                ->delete();

            DB::table('screening_results')
                ->where('screening_id', $screeningId)
                ->delete();

            $dimensionValues = [];

            foreach ($indicators as $indicator) {
                $userWeight = (float) $validated['answers'][$indicator->code];
                $expertWeight = (float) $expertWeights[$indicator->id];

                // CF indikator = CF pakar x CF pengguna
                $cfValue = $expertWeight * $userWeight;

                DB::table('screening_details')->insert([
                    'screening_id' => $screeningId,
                    'indicator_id' => $indicator->id,
                    'user_weight' => $userWeight,
                    'cf_value' => $cfValue,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Mengelompokkan nilai berdasarkan dimensi
                $dimensionValues[$indicator->dimension_id][] = $cfValue;
            }

            // Menghitung kombinasi CF setiap dimensi
            foreach ($dimensionValues as $dimensionId => $values) {
                $cfCombine = 0;

                foreach ($values as $cf) {
                    $cfCombine = $cfCombine + ($cf * (1 - $cfCombine));
                }

                $cfCombine = round($cfCombine, 4);

                DB::table('screening_results')->insert([
                    'screening_id' => $screeningId,
                    'dimension_id' => $dimensionId,
                    'cf_result' => $cfCombine,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        // Simpan daftar screening_id milik perangkat ini ke cookie (berlaku 1 tahun)
        $myIds = json_decode(Cookie::get('my_screening_ids', '[]'), true);
        if (!is_array($myIds)) {
            $myIds = [];
        }
        $idInt = (int) $screeningId;
        if (!in_array($idInt, $myIds, true)) {
            $myIds[] = $idInt;
        }
        Cookie::queue('my_screening_ids', json_encode(array_values($myIds)), 60 * 24 * 365);

        return redirect()->route('screening.result');
    }

    // 5. Menampilkan hasil skrining
    public function result()
    {
        $screeningId = $this->getScreeningId();

        if (!$screeningId) {
            return redirect()->route('screening.identity');
        }

        $screening = DB::table('screenings')
            ->join('respondents', 'screenings.respondent_id', '=', 'respondents.id')
            ->where('screenings.id', $screeningId)
            ->select(
                'screenings.id as screening_id',
                'screenings.screening_date',
                'respondents.name',
                'respondents.respondent_code',
                'respondents.birth_date'
            )
            ->first();

        if (!$screening) {
            session()->forget('screening_id');
            Cookie::queue(Cookie::forget('screening_id'));

            return redirect()->route('screening.identity');
        }

        $results = DB::table('screening_results')
            ->join('dimensions', 'screening_results.dimension_id', '=', 'dimensions.id')
            ->where('screening_results.screening_id', $screeningId)
            ->select(
                'dimensions.id as dimension_id',
                'dimensions.code',
                'dimensions.name',
                'dimensions.description',
                'screening_results.cf_result'
            )
            ->orderBy('dimensions.id')
            ->get();

        if ($results->count() !== 4) {
            return redirect()->route('screening.questions')
                ->with('error', 'Hasil skrining belum tersedia. Silakan lengkapi pertanyaan.');
        }

        // Mengambil solusi berdasarkan masing-masing dimensi
        $solutions = DB::table('solutions')
            ->whereIn('dimension_id', $results->pluck('dimension_id'))
            ->get()
            ->keyBy('dimension_id');

        return view('screening.result', compact(
            'screening',
            'results',
            'solutions'
        ));
    }
}
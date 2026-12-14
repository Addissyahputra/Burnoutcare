<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Riwayat responden + rekap CF seluruh responden.
 * Memakai Query Builder (DB::table) seperti ScreeningController.
 *
 * Tabel yang dipakai: screenings, respondents, screening_results,
 * dimensions, solutions.
 */
class RespondentHistoryController extends Controller
{
    /** Target jumlah responden penelitian. */
    private const TARGET = 30;

    /** Bobot tiap dimensi pada CF total (rata-rata berbobot, w = 0,25). */
    private const WEIGHT = 0.25;

    /* ------------------------------------------------------------------ */
    /*  DAFTAR RIWAYAT                                                    */
    /* ------------------------------------------------------------------ */

    public function index(Request $request)
    {
        $search     = trim((string) $request->query('q', ''));
        $dimensions = $this->dimensions();

        $all  = $this->rows($dimensions);      // rekap selalu dari SEMUA responden
        $rows = $search === ''
            ? $all
            : $all->filter(fn ($r) => Str::contains(
                Str::lower($r->code . ' ' . $r->name),
                Str::lower($search)
            ))->values();

        return view('riwayat', [
            'rows'       => $rows,
            'summary'    => $this->summary($all, $dimensions),
            'dimensions' => $dimensions,
            'target'     => self::TARGET,
            'search'     => $search,
        ]);
    }

    /* ------------------------------------------------------------------ */
    /*  DETAIL: memakai ulang view hasil skrining                         */
    /* ------------------------------------------------------------------ */

    public function show(int $id)
    {
        $screening = DB::table('screenings')
            ->join('respondents', 'screenings.respondent_id', '=', 'respondents.id')
            ->where('screenings.id', $id)
            ->select(
                'screenings.id as screening_id',
                'screenings.screening_date',
                'respondents.name',
                'respondents.respondent_code',
                'respondents.birth_date'
            )
            ->first();

        abort_if(! $screening, 404);

        $results = DB::table('screening_results')
            ->join('dimensions', 'screening_results.dimension_id', '=', 'dimensions.id')
            ->where('screening_results.screening_id', $id)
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
            return redirect()->route('history.index')
                ->with('error', 'Responden ' . $screening->respondent_code . ' belum menyelesaikan skrining.');
        }

        $solutions = DB::table('solutions')
            ->whereIn('dimension_id', $results->pluck('dimension_id'))
            ->get()
            ->keyBy('dimension_id');

        return view('screening.result', compact('screening', 'results', 'solutions'));
    }

    /* ------------------------------------------------------------------ */
    /*  EKSPOR CSV (tanpa nama & tanggal lahir)                           */
    /* ------------------------------------------------------------------ */

    public function export(): StreamedResponse
    {
        $dimensions = $this->dimensions();
        $rows       = $this->rows($dimensions);
        $summary    = $this->summary($rows, $dimensions);

        return response()->streamDownload(function () use ($rows, $summary, $dimensions) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8

            fputcsv($out, array_merge(['No'], $dimensions->values()->all(), ['CF Total']), ';');

            foreach ($rows as $r) {
                fputcsv($out, array_merge(
                    [$r->code],
                    array_map(fn ($v) => $this->fmt($v), array_values($r->dims)),
                    [$this->fmt($r->total)]
                ), ';');
            }

            fputcsv($out, array_merge(
                ['Rata-rata'],
                array_map(fn ($v) => $this->fmt($v), array_values($summary['avgDims'])),
                [$this->fmt($summary['avgTotal'])]
            ), ';');

            fclose($out);
        }, 'rekap-responden-burnoutcare.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /* ------------------------------------------------------------------ */
    /*  PERHITUNGAN                                                       */
    /* ------------------------------------------------------------------ */

    /** dimension_id => nama dimensi, berurutan. */
    private function dimensions()
    {
        return DB::table('dimensions')->orderBy('id')->pluck('name', 'id');
    }

    private function rows($dimensions)
    {
        $resultsByScreening = DB::table('screening_results')
            ->select('screening_id', 'dimension_id', 'cf_result')
            ->get()
            ->groupBy('screening_id');

        return DB::table('screenings')
            ->join('respondents', 'screenings.respondent_id', '=', 'respondents.id')
            ->select(
                'screenings.id',
                'screenings.screening_date',
                'respondents.respondent_code',
                'respondents.name'
            )
            ->orderBy('respondents.id')
            ->get()
            ->map(function ($s) use ($resultsByScreening, $dimensions) {
                $cf = ($resultsByScreening->get($s->id) ?? collect())
                    ->pluck('cf_result', 'dimension_id')
                    ->map(fn ($v) => (float) $v);

                $dims = [];
                foreach ($dimensions->keys() as $id) {
                    $dims[$id] = $cf->has($id) ? $cf[$id] : null;
                }

                // CF total hanya dihitung bila semua dimensi lengkap
                $complete = ! in_array(null, $dims, true);
                $total = $complete
                    ? array_sum(array_map(fn ($v) => $v * self::WEIGHT, $dims))
                    : null;

                return (object) [
                    'id'       => $s->id,
                    'code'     => $s->respondent_code,
                    'name'     => $s->name,
                    'date'     => $s->screening_date,
                    'dims'     => $dims,
                    'total'    => $total,
                    'category' => $total === null ? null : self::category($total),
                ];
            });
    }

    private function summary($rows, $dimensions): array
    {
        $done = $rows->whereNotNull('total');

        $avgDims = [];
        foreach ($dimensions->keys() as $id) {
            $avgDims[$id] = $done->avg(fn ($r) => $r->dims[$id]);
        }

        return [
            'count'    => $done->count(),
            'avgTotal' => $done->avg('total'),
            'avgDims'  => $avgDims,
            'highest'  => $done->sortByDesc('total')->first(),
            'lowest'   => $done->sortBy('total')->first(),
        ];
    }

    /**
     * Ambang kategori (samakan dengan halaman hasil):
     * Rendah 0-39%, Sedang 40-69%, Tinggi 70-100%.
     */
    public static function category(float $cf): array
    {
        $p = round($cf * 100, 2);

        return match (true) {
            $p >= 70 => ['Tinggi', 'high'],
            $p >= 40 => ['Sedang', 'mid'],
            default  => ['Rendah', 'low'],
        };
    }

    private function fmt(?float $v): string
    {
        return $v === null ? '' : number_format($v * 100, 2, ',', '');
    }
}
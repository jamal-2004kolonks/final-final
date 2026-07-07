<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AidRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AidRecord::with(['beneficiary', 'aidType', 'user']);

        $from = $request->input('from');
        $to = $request->input('to');

        if ($from) {
            $fromDate = Carbon::parse($from)->startOfDay();
            $query->where('date', '>=', $fromDate->toDateString());
        }

        if ($to) {
            $toDate = Carbon::parse($to)->endOfDay();
            $query->where('date', '<=', $toDate->toDateString());
        }

        $reportRows = $query->orderBy('date', 'desc')->get()->map(function ($record) {
            return [
                'date' => $record->date ? Carbon::parse($record->date)->format('Y-m-d') : '-',
                'beneficiary' => trim(optional($record->beneficiary)->first_name . ' ' . optional($record->beneficiary)->second_name . ' ' . optional($record->beneficiary)->third_name . ' ' . optional($record->beneficiary)->fourth_name) ?: '-',
                'type' => optional($record->aidType)->name ?: '-',
                'amount' => $record->quantity !== null ? ($record->quantity . ' ' . optional($record->aidType)->unit) : '-',
                'notes' => $record->notes ?: '-',
                'location' => $record->location ?: '-',
                'recorded_by' => trim(optional($record->user)->first_name . ' ' . optional($record->user)->second_name . ' ' . optional($record->user)->third_name . ' ' . optional($record->user)->fourth_name) ?: '-',
            ];
        })->toArray();

        $aidCount = count($reportRows);
        $beneficiaries = collect($reportRows)->pluck('beneficiary')->filter(fn($value) => $value !== '-')->unique()->count();
        $totalValue = collect($reportRows)->reduce(function ($carry, $row) {
            if (trim($row['type']) !== 'مساعدات مالية') {
                return $carry;
            }

            $amount = preg_replace('/[^0-9.\-]/', '', $row['amount']);
            return $carry + (is_numeric($amount) ? (float) $amount : 0);
        }, 0);

        $rangeStart = $from ? Carbon::parse($from) : ($to ? Carbon::parse($to) : null);
        $rangeEnd = $to ? Carbon::parse($to) : ($from ? Carbon::parse($from) : null);

        if (! $rangeStart && $aidCount > 0) {
            $rangeStart = Carbon::parse(AidRecord::min('date'));
        }

        if (! $rangeEnd && $aidCount > 0) {
            $rangeEnd = Carbon::parse(AidRecord::max('date'));
        }

        $days = 1;
        if ($rangeStart && $rangeEnd) {
            $days = max(1, $rangeStart->diffInDays($rangeEnd) + 1);
        }

        $reportStats = [
            'beneficiaries' => $beneficiaries,
            'aid_count' => $aidCount,
            'total_value' => number_format($totalValue, 2),
            'daily_average' => number_format($aidCount / $days, 2),
        ];

        if ($request->boolean('export')) {
            return $this->exportCsv($reportRows, $from, $to);
        }

        return view('front.admin.reports', compact('reportStats', 'reportRows'));
    }

    private function exportCsv(array $rows, ?string $from, ?string $to)
    {
        $filename = 'reports';
        if ($from || $to) {
            $filename .= '_' . ($from ?: 'start') . '_to_' . ($to ?: 'end');
        }
        $filename = Str::slug($filename) . '.csv';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'public',
            'Expires' => '0',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
        ];

        $columns = ['date', 'beneficiary', 'type', 'amount', 'notes', 'location', 'recorded_by'];

        $callback = function () use ($rows, $columns) {
            $file = fopen('php://output', 'w');
            // write UTF-8 BOM for Excel compatibility
            fwrite($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['التاريخ', 'المستفيد', 'نوع المساعدة', 'القيمة', 'ملاحظات', 'الموقع', 'مسجل بواسطة']);
            foreach ($rows as $row) {
                fputcsv($file, array_map(fn($column) => $row[$column] ?? '-', $columns));
            }
            fclose($file);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\File;
use App\Models\News;
use App\Models\PatientCount;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();

        $monthlyTotal = PatientCount::whereMonth('date', $now->month)
            ->whereYear('date', $now->year)
            ->sum('count');

        $divisions = Division::with([
            'cluster',
            'spmTargets'  => fn($q) => $q->where('year', $now->year),
            'spmReports'  => fn($q) => $q->where('year', $now->year)->where('month', $now->month),
        ])->get();

        $onTarget    = 0;
        $spmProgress = [];

        foreach ($divisions as $div) {
            $target     = $div->spmTargets->first();
            $report     = $div->spmReports->first();
            $monthly    = $target?->monthly_target ?? 0;
            $realisasi  = $report?->total_patients ?? 0;
            $percentage = $monthly > 0 ? round(($realisasi / $monthly) * 100) : 0;
            if ($percentage >= 100) $onTarget++;
            $spmProgress[] = [
                'division'   => $div->name,
                'cluster'    => $div->cluster?->name ?? '-',
                'target'     => $monthly,
                'realisasi'  => $realisasi,
                'percentage' => $percentage,
            ];
        }

        return view('staff.dashboard', [
            'monthlyTotal'   => $monthlyTotal,
            'spmProgress'    => $spmProgress,
            'onTarget'       => $onTarget,
            'totalDivisions' => $divisions->count(),
            'totalFiles'     => File::count(),
            'totalNews'      => News::where('is_published', true)->count(),
        ]);
    }
}

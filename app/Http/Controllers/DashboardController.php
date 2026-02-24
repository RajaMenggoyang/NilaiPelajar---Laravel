<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Line Chart: Trend Nilai (Today vs Yesterday)
        $todayTrend = $this->getAverageScoreByHour(Carbon::today());
        $yesterdayTrend = $this->getAverageScoreByHour(Carbon::yesterday());

        $lineChart = [
            'labels' => $todayTrend->keys(),
            'today' => $todayTrend->values(),
            'yesterday' => $yesterdayTrend->values(),
        ];

        // 2. Bar Chart: Perbandingan Nilai Mata Pelajaran (This Month vs Last Month)
        $thisMonthSubject = $this->getAverageScoreBySubject(Carbon::now());
        $lastMonthSubject = $this->getAverageScoreBySubject(Carbon::now()->subMonth());

        $barChart = [
            'labels' => $thisMonthSubject->keys(),
            'this_month' => $thisMonthSubject->values(),
            'last_month' => $lastMonthSubject->values(),
        ];

        // 3. Radar Chart: Profil Kekuatan/Kelemahan (Global Average)
        $radarData = $this->getAverageScoreBySubject();
        $radarChart = [
            'labels' => $radarData->keys(),
            'data' => $radarData->values(),
        ];

        // 4. Histogram: Distribusi Nilai (All Time)
        $histogramData = $this->getScoreDistribution();
        $histogramChart = [
            'labels' => $histogramData->keys(),
            'data' => $histogramData->values(),
        ];

        // 5. Summary Statistics (Today, Yesterday, Month)
        $todayAvg = Nilai::whereDate('created_at', Carbon::today())->avg('score') ?? 0;
        $yesterdayAvg = Nilai::whereDate('created_at', Carbon::yesterday())->avg('score') ?? 0;
        $thisMonthAvg = Nilai::whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->avg('score') ?? 0;
        $lastMonthAvg = Nilai::whereYear('created_at', Carbon::now()->subMonth()->year)
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->avg('score') ?? 0;

        $stats = [
            'today' => [
                'avg' => round($todayAvg, 1),
                'diff' => $yesterdayAvg > 0 ? round((($todayAvg - $yesterdayAvg) / $yesterdayAvg) * 100, 1) : 0,
            ],
            'yesterday' => [
                'avg' => round($yesterdayAvg, 1),
            ],
            'month' => [
                'avg' => round($thisMonthAvg, 1),
                'diff' => $lastMonthAvg > 0 ? round((($thisMonthAvg - $lastMonthAvg) / $lastMonthAvg) * 100, 1) : 0,
            ],
        ];

        // 6. Account & School Metrics
        $counts = [
            'siswa' => \App\Models\User::where('role', 'siswa')->count(),
            'guru' => \App\Models\User::where('role', 'guru')->count(),
            'kepsek' => \App\Models\User::where('role', 'kepsek')->count(),
            'rombel' => \App\Models\Rombel::count(),
        ];

        // 7. Recent Activity
        $recentActivities = \App\Models\ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('lineChart', 'barChart', 'radarChart', 'histogramChart', 'stats', 'counts', 'recentActivities'));
    }

    private function getAverageScoreByHour($date)
    {
        $hours = collect(range(0, 23))->mapWithKeys(function ($hour) {
            return [$hour => 0];
        });

        $data = Nilai::select(DB::raw('HOUR(created_at) as hour'), DB::raw('AVG(score) as average'))
            ->whereDate('created_at', $date)
            ->groupBy('hour')
            ->pluck('average', 'hour');

        return $hours->merge($data);
    }

    private function getAverageScoreBySubject($date = null)
    {
        $query = Nilai::select('subject', DB::raw('AVG(score) as average'));
        
        if ($date) {
            $query->whereYear('created_at', $date->year)
                  ->whereMonth('created_at', $date->month);
        }

        return $query->groupBy('subject')->pluck('average', 'subject');
    }

    private function getScoreDistribution()
    {
        $ranges = [
            '0-50'   => [0, 50],
            '51-60'  => [51, 60],
            '61-70'  => [61, 70],
            '71-80'  => [71, 80],
            '81-90'  => [81, 90],
            '91-100' => [91, 100],
        ];

        $distribution = collect();
        foreach ($ranges as $label => $range) {
            $count = Nilai::whereBetween('score', $range)->count();
            $distribution->put($label, $count);
        }

        return $distribution;
    }
}

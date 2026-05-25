<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LogActivityController extends Controller
{
    /**
     * Display activity log
     */
    public function index(Request $request)
    {
        // Filter parameters
        $search = $request->input('search');
        $logName = $request->input('log_name');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $perPage = $request->input('per_page', 25);

        // Query builder
        $query = Activity::with(['causer', 'subject'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('log_name', 'like', "%{$search}%")
                  ->orWhereHas('causer', function($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        if ($logName && $logName != 'all') {
            $query->where('log_name', $logName);
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Get data
        $activities = $query->paginate($perPage);

        // Get distinct log names for filter
        $logNames = Activity::select('log_name')
            ->distinct()
            ->pluck('log_name');

        // Statistics
        $stats = [
            'total' => Activity::count(),
            'today' => Activity::whereDate('created_at', today())->count(),
            'this_week' => Activity::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'this_month' => Activity::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
        ];

        // Activity by type
        $activityByType = Activity::select('log_name', DB::raw('count(*) as total'))
            ->groupBy('log_name')
            ->orderBy('total', 'desc')
            ->get();

        // Recent activities by user
        $topUsers = Activity::select('causer_id', 'causer_type', DB::raw('count(*) as total'))
            ->whereNotNull('causer_id')
            ->groupBy('causer_id', 'causer_type')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $user = $item->causer;
                return [
                    'user' => $user ? $user->nama : 'Unknown',
                    'total' => $item->total
                ];
            });

        return view('admin.activity-log.index', compact(
            'activities',
            'logNames',
            'stats',
            'activityByType',
            'topUsers',
            'search',
            'logName',
            'dateFrom',
            'dateTo',
            'perPage'
        ));
    }

    /**
     * Show activity detail
     */
    public function show($id)
    {
        $activity = Activity::with(['causer', 'subject'])->findOrFail($id);

        return view('admin.activity-log.show', compact('activity'));
    }

    /**
     * Delete activity log
     */
    public function destroy($id)
    {
        try {
            $activity = Activity::findOrFail($id);
            $activity->delete();

            return redirect()->back()->with('success', 'Activity log berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus activity log: ' . $e->getMessage());
        }
    }

    /**
     * Clear old logs
     */
    public function clearOld(Request $request)
    {
        try {
            $days = $request->input('days', 30);

            $deleted = Activity::where('created_at', '<', Carbon::now()->subDays($days))
                ->delete();

            return redirect()->back()->with('success', "Berhasil menghapus {$deleted} log lama!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus log: ' . $e->getMessage());
        }
    }

    /**
     * Export to CSV
     */
    public function export(Request $request)
    {
        $query = Activity::with(['causer', 'subject'])
            ->orderBy('created_at', 'desc');

        // Apply same filters as index
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('log_name', 'like', "%{$search}%");
            });
        }

        if ($logName = $request->input('log_name')) {
            $query->where('log_name', $logName);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $activities = $query->get();

        $filename = 'activity_log_' . date('Y-m-d_His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Headers
        fputcsv($output, ['ID', 'Log Name', 'Description', 'Subject Type', 'Subject ID', 'Causer', 'Properties', 'Created At']);

        // Data
        foreach ($activities as $activity) {
            fputcsv($output, [
                $activity->id,
                $activity->log_name,
                $activity->description,
                $activity->subject_type,
                $activity->subject_id,
                $activity->causer ? $activity->causer->nama : '-',
                json_encode($activity->properties),
                $activity->created_at->format('Y-m-d H:i:s')
            ]);
        }

        fclose($output);
        exit;
    }
}

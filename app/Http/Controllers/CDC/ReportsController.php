<?php

namespace App\Http\Controllers\CDC;

use App\Http\Controllers\Controller;
use App\Models\Placement;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // Placements per site per term
        $placements = Placement::with(['student', 'site', 'batch'])
            ->when($request->filled('batch_id'), fn($q) => $q->where('batch_id', $request->batch_id))
            ->latest()
            ->get();

        $batches = \App\Models\Batch::orderBy('term', 'desc')->get();
        $sites = Site::where('is_archived', false)->orderBy('company_name')->get();

        // Completion stats per batch
        $completionStats = [];
        foreach ($batches as $batch) {
            $total = Placement::where('batch_id', $batch->id)->count();
            $completed = Placement::where('batch_id', $batch->id)->where('status', 'completed')->count();
            $ongoing = Placement::where('batch_id', $batch->id)->where('status', 'ongoing')->count();
            $completionStats[] = [
                'batch' => $batch,
                'total' => $total,
                'completed' => $completed,
                'ongoing' => $ongoing,
                'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
            ];
        }

        return view('cdc.reports.index', compact(
            'placements', 'batches', 'sites', 'completionStats'
        ));
    }

    public function exportCsv(Request $request)
    {
        $batchId = $request->get('batch_id');

        $query = Placement::with(['student', 'site', 'batch'])
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId));

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="ojt_placements.csv"',
        ];

        $callback = function() use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Student', 'Student Number', 'Course', 'Site', 'Batch', 'Required Hours', 'Status']);

            foreach ($query->get() as $placement) {
                fputcsv($handle, [
                    $placement->student->first_name . ' ' . $placement->student->last_name,
                    $placement->student->student_number,
                    $placement->student->course,
                    $placement->site->company_name,
                    $placement->batch->term,
                    $placement->required_hours,
                    $placement->status,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}

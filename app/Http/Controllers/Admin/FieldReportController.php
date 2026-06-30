<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FieldReport;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\WhatsappService;

class FieldReportController extends Controller
{
    public function index()
    {
        $reports = FieldReport::with(['reporter', 'project', 'verifier'])
            ->orderBy('report_date', 'desc')
            ->paginate(20);
        
        $projects = Project::orderBy('project_name')->get();
        
        return view('admin.field-reports.index', compact('reports', 'projects'));
    }

    public function show(FieldReport $fieldReport)
    {
        $fieldReport->load(['reporter', 'project', 'photos', 'verifier']);
        return view('admin.field-reports.show', compact('fieldReport'));
    }

    public function map()
    {
        $reports = FieldReport::with(['reporter', 'project'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('report_date', 'desc')
            ->get();
        
        return view('admin.field-reports.map', compact('reports'));
    }

    public function verify(Request $request, FieldReport $fieldReport)
    {
        $request->validate([
            'notes' => 'nullable|string'
        ]);

        $fieldReport->update([
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'notes'       => $request->notes
        ]);

        // ⭐ KIRIM NOTIF WA KE PELAPOR
        try {
            $fieldReport->load(['reporter', 'project']);
            $reporter = $fieldReport->reporter;

            if ($reporter && $reporter->phone) {
                $phone = '62' . ltrim($reporter->phone, '0');

                $pesan = "✅ *LAPORAN LAPANGAN DIVERIFIKASI*\n\n"
                       . "Laporan kamu telah diverifikasi oleh admin.\n\n"
                       . "📋 Detail Laporan:\n"
                       . "🏗️ Proyek: *{$fieldReport->project->project_name}*\n"
                       . "📅 Tanggal: " . \Carbon\Carbon::parse($fieldReport->report_date)->format('d M Y') . "\n"
                       . "👤 Diverifikasi oleh: *" . auth()->user()->name . "*\n"
                       . "🕐 Waktu: " . now()->format('d M Y H:i') . "\n";

                if ($request->notes) {
                    $pesan .= "📝 Catatan Admin: {$request->notes}\n";
                }

                $pesan .= "\nTerima kasih telah mengirimkan laporan!";

                WhatsappService::send($phone, $pesan);
            }
        } catch (\Exception $e) {
            \Log::error('Gagal kirim WA verifikasi laporan: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Laporan berhasil diverifikasi!');
    }

    public function generateDailyReport(Request $request)
    {
        $request->validate([
            'report_date' => 'required|date',
            'project_id'  => 'nullable|exists:projects,id'
        ]);
        
        $date      = $request->report_date;
        $projectId = $request->project_id;
        
        $query = FieldReport::with(['reporter', 'project', 'photos', 'verifier'])
            ->whereDate('report_date', $date);
        
        if ($projectId) {
            $query->where('project_id', $projectId);
            $project     = Project::find($projectId);
            $reportTitle = 'Laporan Harian Lapangan - ' . $project->project_name;
        } else {
            $project     = null;
            $reportTitle = 'Laporan Harian Lapangan - Semua Proyek';
        }
        
        $reports             = $query->orderBy('created_at', 'asc')->get();
        $totalReports        = $reports->count();
        $totalWorkers        = $reports->sum('worker_count');
        $verifiedCount       = $reports->where('verified_by', '!=', null)->count();
        $verifiedPercentage  = $totalReports > 0 ? round(($verifiedCount / $totalReports) * 100, 2) : 0;
        $weatherCounts       = $reports->groupBy('weather')->map->count();
        $direktur            = User::where('role', 'direktur')->first();
        
        $data = [
            'title'              => $reportTitle,
            'date'               => \Carbon\Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
            'project'            => $project,
            'reports'            => $reports,
            'totalReports'       => $totalReports,
            'totalWorkers'       => $totalWorkers,
            'verifiedCount'      => $verifiedCount,
            'verifiedPercentage' => $verifiedPercentage,
            'weatherCounts'      => $weatherCounts,
            'direktur'           => $direktur ? $direktur->name : null,
            'admin'              => auth()->user()->name,
            'adminRole'          => 'Admin'
        ];
        
        $pdf      = Pdf::loadView('pdf.daily-report', $data);
        $pdf->setPaper('a4', 'portrait');
        $filename = 'Laporan_Harian_' . date('Ymd', strtotime($date)) . ($project ? '_' . str_replace(' ', '_', $project->project_name) : '') . '.pdf';
        
        return $pdf->download($filename);
    }
}
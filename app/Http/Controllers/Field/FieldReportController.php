<?php

namespace App\Http\Controllers\Field;

use App\Http\Controllers\Controller;
use App\Models\FieldReport;
use App\Models\FieldReportPhoto;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\WhatsappService;

class FieldReportController extends Controller
{
    // List laporan user ini
    public function index()
    {
        $reports = FieldReport::with(['project', 'photos'])
                              ->where('reported_by', auth()->id())
                              ->orderBy('report_date', 'desc')
                              ->get();
        
        return view('field.reports.index', compact('reports'));
    }
    
    // Form create
    public function create()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $projects = $user->projects()->where('status', '!=', 'closed')->get();
        return view('field.reports.create', compact('projects'));
    }
    
    // Store laporan
    public function store(Request $request)
    {
        $request->validate([
            'project_id'              => 'required|exists:projects,id',
            'report_date'             => 'required|date',
            'latitude'                => 'nullable|numeric',
            'longitude'               => 'nullable|numeric',
            'activity_description'    => 'required|string',
            'problems'                => 'nullable|string',
            'worker_count'            => 'required|integer|min:0',
            'weather'                 => 'required|in:sunny,rainy,cloudy',
            'physical_progress_today' => 'required|numeric|min:0|max:100',
            'photos.*'                => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);
        
        // Buat laporan
        $report = FieldReport::create([
            'project_id'              => $request->project_id,
            'reported_by'             => auth()->id(),
            'report_date'             => $request->report_date,
            'latitude'                => $request->latitude,
            'longitude'               => $request->longitude,
            'activity_description'    => $request->activity_description,
            'problems'                => $request->problems,
            'worker_count'            => $request->worker_count,
            'weather'                 => $request->weather,
            'physical_progress_today' => $request->physical_progress_today,
        ]);
        
        // Upload photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('field_photos', 'public');
                
                FieldReportPhoto::create([
                    'field_report_id' => $report->id,
                    'photo_path'      => $path,
                    'caption'         => $request->captions[$index] ?? null,
                    'upload_order'    => $index + 1,
                ]);
            }
        }

        // ⭐ KIRIM NOTIF WA KE ADMIN
        try {
            $reporter = auth()->user();
            $project  = Project::find($request->project_id);

            $weatherLabel = [
                'sunny'  => '☀️ Cerah',
                'rainy'  => '🌧️ Hujan',
                'cloudy' => '⛅ Mendung',
            ][$request->weather] ?? $request->weather;

            $fotoCount = $request->hasFile('photos') 
                ? count($request->file('photos')) 
                : 0;

            $pesan = "📋 *LAPORAN LAPANGAN BARU*\n\n"
                   . "👷 Dari: *{$reporter->name}*\n"
                   . "🎯 Role: " . ucfirst($reporter->role) . "\n"
                   . "🏗️ Proyek: *{$project->project_name}*\n"
                   . "📅 Tanggal: " . \Carbon\Carbon::parse($request->report_date)->format('d M Y') . "\n"
                   . "🌤️ Cuaca: {$weatherLabel}\n"
                   . "👥 Jumlah Pekerja: {$request->worker_count} orang\n"
                   . "📈 Progress Hari Ini: {$request->physical_progress_today}%\n"
                   . "📸 Foto: {$fotoCount} foto\n";

            // Tampilkan masalah jika ada
            if ($request->problems) {
                $pesan .= "⚠️ Kendala: {$request->problems}\n";
            }

            $pesan .= "\nSilakan login ke SIMPRO Mobile untuk melihat detail laporan.";

            WhatsappService::send(env('ADMIN_WA'), $pesan);

        } catch (\Exception $e) {
            // Gagal kirim WA tidak mengganggu proses utama
            \Log::error('Gagal kirim WA laporan lapangan: ' . $e->getMessage());
        }
        
        return redirect()->route('field.reports.index')
                         ->with('success', 'Laporan berhasil dibuat!');
    }
    
    // Detail laporan
    public function show(FieldReport $report)
    {
        if ($report->reported_by !== auth()->id()) {
            abort(403);
        }
        
        $report->load(['project', 'photos']);
        return view('field.reports.show', compact('report'));
    }
}
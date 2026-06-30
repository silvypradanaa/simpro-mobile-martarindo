<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompletedProjectDoc;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompletedProjectDocController extends Controller
{
    // List dokumen selesai
    public function index(Request $request)
    {
        $query = CompletedProjectDoc::with(['project', 'uploader']);
        
        // Filter by project
        if ($request->has('project_id') && $request->project_id != '') {
            $query->where('project_id', $request->project_id);
        }
        
        // Filter by document type
        if ($request->has('document_type') && $request->document_type != '') {
            $query->where('document_type', $request->document_type);
        }
        
        $documents = $query->orderBy('created_at', 'desc')->get();
        $projects = Project::where('status', 'completed')->orWhere('status', 'closed')->get();
        
        return view('admin.completed-docs.index', compact('documents', 'projects'));
    }
    
    // Form create
    public function create()
    {
        $projects = Project::where('status', 'completed')->orWhere('status', 'closed')->get();
        return view('admin.completed-docs.create', compact('projects'));
    }
    
    // Store
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'document_type' => 'required|in:bast,tax_pph23,tax_pph_final,tax_ppn,invoice,receipt,final_photo,final_report,other',
            'document_name' => 'required|string|max:200',
            'file_path' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx,dwg,zip|max:20480',
            'upload_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        
        $data = [
            'project_id' => $request->project_id,
            'document_type' => $request->document_type,
            'document_name' => $request->document_name,
            'upload_date' => $request->upload_date,
            'notes' => $request->notes,
            'uploaded_by' => auth()->id(),
        ];
        
        // Upload document
        if ($request->hasFile('file_path')) {
            $path = $request->file('file_path')->store('completed_docs', 'public');
            $data['file_path'] = $path;
        }
        
        CompletedProjectDoc::create($data);
        
        return redirect()->route('admin.completed-docs.index')
                         ->with('success', 'Dokumen selesai berhasil diupload!');
    }
    
    // Detail
    public function show(CompletedProjectDoc $completedDoc)
    {
        $completedDoc->load(['project', 'uploader']);
        return view('admin.completed-docs.show', compact('completedDoc'));
    }
    
    // Delete
    public function destroy(CompletedProjectDoc $completedDoc)
    {
        // Delete document file
        if ($completedDoc->file_path) {
            Storage::disk('public')->delete($completedDoc->file_path);
        }
        
        $completedDoc->delete();
        
        return redirect()->route('admin.completed-docs.index')
                         ->with('success', 'Dokumen berhasil dihapus!');
    }
}
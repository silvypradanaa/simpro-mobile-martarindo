<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // List dokumen
    public function index(Request $request)
    {
        $query = Document::with(['category', 'uploader']);
        
        // Filter by category
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }
        
        // ⭐ TAMBAHKAN INI - Filter by search keyword
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('document_name', 'LIKE', "%{$search}%")
              ->orWhere('document_number', 'LIKE', "%{$search}%")
              ->orWhere('document_type', 'LIKE', "%{$search}%");
        });
    }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            if ($request->status === 'expired') {
                $query->where('expiry_date', '<', now());
            } elseif ($request->status === 'expiring_soon') {
                $query->where('expiry_date', '>=', now())
                      ->where('expiry_date', '<=', now()->addDays(90));
            } elseif ($request->status === 'active') {
                $query->where(function($q) {
                    $q->whereNull('expiry_date')
                      ->orWhere('expiry_date', '>', now()->addDays(90));
                });
            }
        }
        
        $documents = $query->orderBy('expiry_date', 'asc')->get();
        $categories = DocumentCategory::all();
        
        // Count by status
        $expiredCount = Document::where('expiry_date', '<', today())->count();
        $expiringSoonCount = Document::where('expiry_date', '>=', today())
                                     ->where('expiry_date', '<=', today()->addDays(90))
                                     ->count();
        
        return view('admin.documents.index', compact('documents', 'categories', 'expiredCount', 'expiringSoonCount'));
    }
    
    // Form create
    public function create()
    {
        $categories = DocumentCategory::all();
        return view('admin.documents.create', compact('categories'));
    }
    
    // Store
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:document_categories,id',
            'document_name' => 'required|string|max:200',
            'document_number' => 'required|string|max:100',
            'document_type' => 'required|string|max:100',
            'issue_date' => 'required|date',
            'expiry_date' => 'nullable|date',
            'status' => 'required|in:active,expired,pending',
            'file_path' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'notes' => 'nullable|string',
        ]);
        
        $data = [
            'category_id' => $request->category_id,
            'document_name' => $request->document_name,
            'document_number' => $request->document_number,
            'document_type' => $request->document_type,
            'issue_date' => $request->issue_date,
            'expiry_date' => $request->expiry_date,
            'status' => $request->status,
            'notes' => $request->notes,
            'uploaded_by' => auth()->id(),
        ];
        
        // Upload document
        if ($request->hasFile('file_path')) {
            $path = $request->file('file_path')->store('documents', 'public');
            $data['file_path'] = $path;
        }
        
        Document::create($data);
        
        return redirect()->route('admin.documents.index')
                         ->with('success', 'Dokumen berhasil ditambahkan!');
    }
    
    // Detail
    public function show(Document $document)
    {
        $document->load(['category', 'uploader']);
        return view('admin.documents.show', compact('document'));
    }
    
    // Delete
    public function destroy(Document $document)
    {
        // Delete document file
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        
        $document->delete();
        
        return redirect()->route('admin.documents.index')
                         ->with('success', 'Dokumen berhasil dihapus!');
    }
// Form Edit
public function edit(Document $document)
{
    $categories = DocumentCategory::all();
    return view('admin.documents.edit', compact('document', 'categories'));
}

// Update
public function update(Request $request, Document $document)
{
    $request->validate([
        'category_id'     => 'required|exists:document_categories,id',
        'document_name'   => 'required|string|max:200',
        'document_number' => 'required|string|max:100',
        'document_type'   => 'required|string|max:100',
        'issue_date'      => 'required|date',
        'expiry_date'     => 'nullable|date',
        'status'          => 'required|in:active,expired,pending',
        'file_path'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        'notes'           => 'nullable|string',
    ]);

    $data = [
        'category_id'     => $request->category_id,
        'document_name'   => $request->document_name,
        'document_number' => $request->document_number,
        'document_type'   => $request->document_type,
        'issue_date'      => $request->issue_date,
        'expiry_date'     => $request->expiry_date,
        'status'          => $request->status,
        'notes'           => $request->notes,
    ];

    // Upload file baru jika ada
    if ($request->hasFile('file_path')) {
        // Hapus file lama
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        $data['file_path'] = $request->file('file_path')->store('documents', 'public');
    }

    $document->update($data);

    return redirect()->route('admin.documents.index')
                     ->with('success', 'Dokumen berhasil diperbarui!');
}

}
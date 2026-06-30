@extends('layouts.admin')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Tambah Pengeluaran Proyek</h2>
        <p class="text-muted">Input pengeluaran proyek dengan bukti kwitansi</p>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        Form Tambah Pengeluaran
    </div>
    <div class="card-body">
        <form action="{{ route('admin.expenses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="project_id" class="form-label">Pilih Proyek *</label>
                    <select class="form-select" id="project_id" name="project_id" required>
                        <option value="">Pilih Proyek</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="expense_category_id" class="form-label">Kategori Pengeluaran *</label>
                    <select class="form-select" id="expense_category_id" name="expense_category_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="expense_date" class="form-label">Tanggal Pengeluaran *</label>
                    <input type="date" class="form-control" id="expense_date" name="expense_date" value="{{ date('Y-m-d') }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="amount" class="form-label">Nominal (Rp) *</label>
                    <input type="number" class="form-control" id="amount" name="amount" min="0" step="1000" placeholder="Contoh: 500000" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi/Keterangan *</label>
                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Jelaskan detail pengeluaran..." required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="receipt_file" class="form-label">Upload Kwitansi/Nota</label>
                <input type="file" class="form-control" id="receipt_file" name="receipt_file" accept="image/*,application/pdf">
                <small class="text-muted">Format: JPG, PNG, PDF (Max 5MB)</small>
            </div>
            
            <div id="imagePreview" class="mb-3" style="display: none;">
                <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
            </div>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Catatan:</strong> Pengeluaran akan masuk dengan status <strong>Pending</strong> dan perlu disetujui oleh admin.
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('receipt_file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});
</script>
@endpush
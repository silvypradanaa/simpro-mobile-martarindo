@extends('layouts.admin')

@section('title', 'Tambah Transaksi Kas')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Tambah Transaksi Kas</h2>
        <p class="text-muted">Catat pemasukan atau pengeluaran kas kantor</p>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        Form Transaksi Kas
    </div>
    <div class="card-body">
        <form action="{{ route('admin.cash.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="transaction_date" class="form-label">Tanggal Transaksi *</label>
                    <input type="date" class="form-control" id="transaction_date" name="transaction_date" 
                           value="{{ date('Y-m-d') }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="transaction_type" class="form-label">Tipe Transaksi *</label>
                    <select class="form-select" id="transaction_type" name="transaction_type" required>
                        <option value="">Pilih Tipe</option>
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="category" class="form-label">Kategori *</label>
                    <input type="text" class="form-control" id="category" name="category" 
                           placeholder="Contoh: Proyek Selesai, Operasional Kantor" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="amount" class="form-label">Nominal (Rp) *</label>
                    <input type="number" class="form-control" id="amount" name="amount" 
                           min="0" step="1000" placeholder="Contoh: 5000000" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi *</label>
                <textarea class="form-control" id="description" name="description" rows="3" 
                          placeholder="Jelaskan detail transaksi..." required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="receipt_file" class="form-label">Upload Bukti (Opsional)</label>
                <input type="file" class="form-control" id="receipt_file" name="receipt_file" accept="image/*,application/pdf">
                <small class="text-muted">Format: JPG, PNG, PDF (Max 5MB)</small>
            </div>
            
            <div id="imagePreview" class="mb-3" style="display: none;">
                <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('admin.cash.index') }}" class="btn btn-secondary">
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
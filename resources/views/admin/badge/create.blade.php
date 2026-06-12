@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4>Tambah Badge Reward</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('/admin/badge') }}">
                @csrf
                <div class="mb-3">
                    <label>Nama Badge</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nama File Gambar</label>
                    <input type="text" name="image_file" class="form-control" required>
                    <small class="text-muted">Contoh: Hero-Oksigen.png (simpan di folder public/images)</small>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Poin yang Dibutuhkan</label>
                    <input type="number" name="required_score" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('/admin/badge') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
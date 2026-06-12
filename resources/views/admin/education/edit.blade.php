@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h4>Edit Materi Edukasi</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('/admin/education/'.$education->id) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="title" class="form-control" value="{{ $education->title }}" required>
                </div>
                <div class="mb-3">
                    <label>Konten</label>
                    <textarea name="content" class="form-control" rows="5" required>{{ $education->content }}</textarea>
                </div>
                <div class="mb-3">
                    <label>URL Gambar</label>
                    <input type="url" name="image" class="form-control" value="{{ $education->image }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ url('/admin/education') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
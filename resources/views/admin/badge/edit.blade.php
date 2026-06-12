@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h4>Edit Badge Reward</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('/admin/badge/'.$badge->id) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>Nama Badge</label>
                    <input type="text" name="name" class="form-control" value="{{ $badge->name }}" required>
                </div>
                <div class="mb-3">
                    <label>Nama File Gambar</label>
                    <input type="text" name="image_file" class="form-control" value="{{ $badge->image_file }}" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" required>{{ $badge->description }}</textarea>
                </div>
                <div class="mb-3">
                    <label>Poin yang Dibutuhkan</label>
                    <input type="number" name="required_score" class="form-control" value="{{ $badge->required_score }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ url('/admin/badge') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
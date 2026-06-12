@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Kelola Materi Edukasi</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('admin.education.create') }}" class="btn btn-success mb-3">+ Tambah Materi</a>
            
            <table class="table table-bordered">
                <thead>
                    <tr><th>ID</th><th>Judul</th><th>Konten</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($educations as $edu)
                    <tr>
                        <td>{{ $edu->id }}</td>
                        <td>{{ $edu->title }}</td>
                        <td>{{ Str::limit($edu->content, 50) }}</td>
                        <td>
                            <a href="{{ route('admin.education.edit', $edu->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.education.destroy', $edu->id) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
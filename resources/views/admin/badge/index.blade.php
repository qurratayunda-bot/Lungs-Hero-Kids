@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>🏅 Kelola Reward Badge</h4>
        </div>
        <div class="card-body">
            <a href="{{ url('/admin/badge/create') }}" class="btn btn-success mb-3">+ Tambah Badge</a>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <table class="table table-bordered">
                <thead>
                    <tr><th>ID</th><th>Nama Badge</th><th>Deskripsi</th><th>Gambar</th><th>Poin</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($badges as $badge)
                    <tr>
                        <td>{{ $badge->id }}</td>
                        <td>{{ $badge->name }}</td>
                        <td>{{ $badge->description }}</td>
                        <td><img src="{{ asset('images/'.$badge->image_file) }}" width="50"></td>
                        <td>{{ $badge->required_score }}</td>
                        <td>
                            <a href="{{ url('/admin/badge/'.$badge->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/admin/badge/'.$badge->id) }}" method="POST" style="display:inline">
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
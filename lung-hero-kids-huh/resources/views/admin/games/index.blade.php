@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-gamepad"></i> Kelola Game</h4>
        </div>
        <div class="card-body">
            <h5>Data Gejala (Game Tebak Gejala)</h5>
            <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah Gejala</button>
            
            <table class="table table-bordered">
                <thead>
                    <tr><th>ID</th><th>Gejala</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($symptoms as $symptom)
                    <tr>
                        <td>{{ $symptom->id }}</td>
                        <td>{{ $symptom->symptom_name }}</td>
                        <td>{{ $symptom->description }}</td>
                        <td>
                            <span class="badge bg-{{ $symptom->is_correct ? 'success' : 'danger' }}">
                                {{ $symptom->is_correct ? 'Gejala' : 'Bukan Gejala' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editSymptom({{ $symptom }})">Edit</button>
                            <form action="{{ route('admin.games.symptom.destroy', $symptom->id) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.games.symptom.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5>Tambah Gejala Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Gejala</label>
                        <input type="text" name="symptom_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Apakah gejala penyakit paru-paru?</label>
                        <select name="is_correct" class="form-control">
                            <option value="1">Ya, ini gejala</option>
                            <option value="0">Bukan gejala</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Fun Fact</label>
                        <input type="text" name="fun_fact" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Poin</label>
                        <input type="number" name="points" class="form-control" value="10">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
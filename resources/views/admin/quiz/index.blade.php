@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>📝 Kelola Quiz</h4>
        </div>
        <div class="card-body">
            <a href="{{ url('/admin/quiz/create') }}" class="btn btn-success mb-3">+ Tambah Soal</a>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <table class="table table-bordered">
                <thead>
                    <tr><th>ID</th><th>Pertanyaan</th><th>Jawaban Benar</th><th>Poin</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($quizzes as $quiz)
                    <tr>
                        <td>{{ $quiz->id }}</td>
                        <td>{{ Str::limit($quiz->question, 50) }}</td>
                        <td>{{ $quiz->correct_answer }}</td>
                        <td>{{ $quiz->points }}</td>
                        <td>
                            <a href="{{ url('/admin/quiz/'.$quiz->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/admin/quiz/'.$quiz->id) }}" method="POST" style="display:inline">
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
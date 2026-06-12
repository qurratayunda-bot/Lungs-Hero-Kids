@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4>Tambah Soal Quiz</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('/admin/quiz') }}">
                @csrf
                <div class="mb-3">
                    <label>Pertanyaan</label>
                    <input type="text" name="question" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label>Pilihan A</label>
                        <input type="text" name="option_a" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Pilihan B</label>
                        <input type="text" name="option_b" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Pilihan C</label>
                        <input type="text" name="option_c" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Pilihan D</label>
                        <input type="text" name="option_d" class="form-control" required>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Jawaban Benar</label>
                        <select name="correct_answer" class="form-control" required>
                            <option value="">Pilih Jawaban Benar</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Poin</label>
                        <input type="number" name="points" class="form-control" value="10" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                <a href="{{ url('/admin/quiz') }}" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h4>Edit Soal Quiz</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('/admin/quiz/'.$quiz->id) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>Pertanyaan</label>
                    <input type="text" name="question" class="form-control" value="{{ $quiz->question }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label>Pilihan A</label>
                        <input type="text" name="option_a" class="form-control" value="{{ $quiz->option_a }}" required>
                    </div>
                    <div class="col-md-6">
                        <label>Pilihan B</label>
                        <input type="text" name="option_b" class="form-control" value="{{ $quiz->option_b }}" required>
                    </div>
                    <div class="col-md-6">
                        <label>Pilihan C</label>
                        <input type="text" name="option_c" class="form-control" value="{{ $quiz->option_c }}" required>
                    </div>
                    <div class="col-md-6">
                        <label>Pilihan D</label>
                        <input type="text" name="option_d" class="form-control" value="{{ $quiz->option_d }}" required>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Jawaban Benar</label>
                        <select name="correct_answer" class="form-control" required>
                            <option value="A" {{ $quiz->correct_answer == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ $quiz->correct_answer == 'B' ? 'selected' : '' }}>B</option>
                            <option value="C" {{ $quiz->correct_answer == 'C' ? 'selected' : '' }}>C</option>
                            <option value="D" {{ $quiz->correct_answer == 'D' ? 'selected' : '' }}>D</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>Poin</label>
                        <input type="number" name="points" class="form-control" value="{{ $quiz->points }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Update</button>
                <a href="{{ url('/admin/quiz') }}" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
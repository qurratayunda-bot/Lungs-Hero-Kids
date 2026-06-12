@extends('layouts.app')

@section('content')
<style>
    .leaderboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 30px;
        padding: 30px;
        text-align: center;
        color: white;
        margin-bottom: 40px;
    }
    .leaderboard-table {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .leaderboard-table th {
        background: #667eea;
        color: white;
        padding: 15px;
    }
    .leaderboard-table td {
        padding: 12px;
        vertical-align: middle;
    }
    .rank-1 { background: #FFD700; }
    .rank-2 { background: #C0C0C0; }
    .rank-3 { background: #CD7F32; }
    .current-user-row { background: #e3f2fd; font-weight: bold; }
</style>

<div class="leaderboard-header">
    <img src="{{ asset('images/leaderboard.png') }}" style="width: 60px;">
    <h1 class="display-5">Papan Peringkat Pahlawan Paru-Paru!</h1>
    <p>Siapa yang paling hebat?</p>
</div>

<div class="container">
    <div class="leaderboard-table">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Rank</th><th>Nama Pahlawan</th><th>Poin</th><th>Lencana</th><th>Level</th></tr>
            </thead>
            <tbody>
                @foreach($topUsers as $index => $score)
                <tr class="{{ $index == 0 ? 'rank-1' : ($index == 1 ? 'rank-2' : ($index == 2 ? 'rank-3' : '')) }} {{ $score->user_id == Auth::id() ? 'current-user-row' : '' }}">
                    <td><strong>{{ $index + 1 }}</strong></td>
                    <td><strong>{{ $score->user->student_name ?? $score->user->name }}</strong> @if($score->user_id == Auth::id())<span class="badge bg-primary ms-2">Kamu</span>@endif</td>
                    <td>{{ number_format($score->total_score) }}</td>
                    <td>{{ \App\Models\UserBadge::where('user_id', $score->user_id)->count() }} Lencana</td>
                    <td>Level {{ floor($score->total_score / 100) + 1 }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
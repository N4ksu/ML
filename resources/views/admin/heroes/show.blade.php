@extends('layouts.dashboard')

@section('title', 'Hero Details: ' . $hero->name)

@section('content')
<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <div class="card" style="flex: 1; min-width: 300px; text-align: center;">
        @if($hero->image_url)
            <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" style="width: 200px; height: 200px; border-radius: 1rem; object-fit: cover; margin-bottom: 1.5rem;">
        @else
            <div style="width: 200px; height: 200px; border-radius: 1rem; background: #334155; display: flex; align-items: center; justify-content: center; font-size: 4rem; margin: 0 auto 1.5rem;">
                <i class="fas fa-mask"></i>
            </div>
        @endif
        <h2>{{ $hero->name }}</h2>
        <p style="color: var(--primary); font-weight: bold; font-size: 1.2rem;">{{ $hero->role }} | {{ $hero->lane }}</p>
    </div>

    <div class="card" style="flex: 2; min-width: 400px;">
        <h3>Stats & Info</h3>
        <hr style="border-color: #334155; margin: 1rem 0;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div>
                <p style="color: var(--text-muted);">Specialty</p>
                <p><strong>{{ $hero->specialty ?? 'N/A' }}</strong></p>
            </div>
            <div>
                <p style="color: var(--text-muted);">Difficulty</p>
                <p><strong>{{ $hero->difficulty }}/10</strong></p>
            </div>
            <div>
                <p style="color: var(--text-muted);">Meta Score</p>
                <p style="color: {{ $hero->meta_score >= 8 ? '#22c55e' : ($hero->meta_score >= 5 ? '#f59e0b' : '#ef4444') }}; font-weight: bold;">
                    {{ $hero->meta_score }}/10
                </p>
            </div>
        </div>

        <h3 style="margin-top: 2rem;">Description</h3>
        <p style="margin-top: 0.5rem; line-height: 1.6;">{{ $hero->description ?? 'No description available for this hero.' }}</p>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <a href="{{ route('admin.heroes.edit', $hero) }}" class="btn btn-primary" style="text-decoration: none;">Edit Hero</a>
            <a href="{{ route('admin.heroes.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none;">Back to List</a>
        </div>
    </div>
</div>
@endsection

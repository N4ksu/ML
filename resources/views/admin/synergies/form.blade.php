@extends('layouts.dashboard')

@section('title', isset($hero_synergy) ? 'Edit Synergy Relationship' : 'Add Synergy Relationship')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ isset($hero_synergy) ? route('admin.hero-synergies.update', $hero_synergy) : route('admin.hero-synergies.store') }}" method="POST">
        @csrf
        @if(isset($hero_synergy))
            @method('PUT')
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Hero A</label>
                <select name="hero_id" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    <option value="">-- Select Hero --</option>
                    @foreach($heroes as $hero)
                        <option value="{{ $hero->id }}" {{ (old('hero_id', $hero_synergy->hero_id ?? '') == $hero->id) ? 'selected' : '' }}>
                            {{ $hero->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Hero B</label>
                <select name="synergy_hero_id" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    <option value="">-- Select Hero --</option>
                    @foreach($heroes as $hero)
                        <option value="{{ $hero->id }}" {{ (old('synergy_hero_id', $hero_synergy->synergy_hero_id ?? '') == $hero->id) ? 'selected' : '' }}>
                            {{ $hero->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Synergy Strength (1-5)</label>
                <select name="score" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ (old('score', $hero_synergy->score ?? 3) == $i) ? 'selected' : '' }}>
                            {{ $i }} - {{ ['Decent', 'Good Synergy', 'Great Combo', 'Wombo Combo', 'Broken Combo'][$i-1] }}
                        </option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Reason / Why they work well together?</label>
            <textarea name="reason" rows="4" placeholder="e.g. Hero A's ultimate sets up Hero B's burst damage perfectly..."
                      style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white; resize: vertical;">{{ old('reason', $hero_synergy->reason ?? '') }}</textarea>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="{{ route('admin.hero-synergies.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem;">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem; border-radius: 0.5rem;">
                {{ isset($hero_synergy) ? 'Update Synergy' : 'Save Synergy' }}
            </button>
        </div>
    </form>
</div>
@endsection

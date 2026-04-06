@extends('layouts.dashboard')

@section('title', isset($hero_counter) ? 'Edit Counter Relationship' : 'Add Counter Relationship')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ isset($hero_counter) ? route('admin.hero-counters.update', $hero_counter) : route('admin.hero-counters.store') }}" method="POST">
        @csrf
        @if(isset($hero_counter))
            @method('PUT')
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Hero (The Counterer)</label>
                <select name="hero_id" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    <option value="">-- Select Hero --</option>
                    @foreach($heroes as $hero)
                        <option value="{{ $hero->id }}" {{ (old('hero_id', $hero_counter->hero_id ?? '') == $hero->id) ? 'selected' : '' }}>
                            {{ $hero->name }}
                        </option>
                    @endforeach
                </select>
                <small style="color: var(--text-muted);">This hero is strong AGAINST the one below.</small>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Victim (The Countered)</label>
                <select name="counter_hero_id" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    <option value="">-- Select Hero --</option>
                    @foreach($heroes as $hero)
                        <option value="{{ $hero->id }}" {{ (old('counter_hero_id', $hero_counter->counter_hero_id ?? '') == $hero->id) ? 'selected' : '' }}>
                            {{ $hero->name }}
                        </option>
                    @endforeach
                </select>
                <small style="color: var(--text-muted);">This hero is weak AGAINST the one above.</small>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Counter Strength (1-5)</label>
                <select name="score" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ (old('score', $hero_counter->score ?? 3) == $i) ? 'selected' : '' }}>
                            {{ $i }} - {{ ['Minimal', 'Soft Counter', 'Strong Counter', 'Hard Counter', 'Extreme/Absolute'][$i-1] }}
                        </option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Reason / Why it's a counter?</label>
            <textarea name="reason" rows="4" placeholder="e.g. This hero has high burst that bypasses the victim's shield..."
                      style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white; resize: vertical;">{{ old('reason', $hero_counter->reason ?? '') }}</textarea>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="{{ route('admin.hero-counters.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem;">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem; border-radius: 0.5rem;">
                {{ isset($hero_counter) ? 'Update Relationship' : 'Save Relationship' }}
            </button>
        </div>
    </form>
</div>
@endsection

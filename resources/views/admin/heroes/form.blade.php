@extends('layouts.dashboard')

@section('title', isset($hero) ? 'Edit Hero' : 'Create Hero')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ isset($hero) ? route('admin.heroes.update', $hero) : route('admin.heroes.store') }}" method="POST">
        @csrf
        @if(isset($hero))
            @method('PUT')
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Hero Name</label>
                <input type="text" name="name" value="{{ old('name', $hero->name ?? '') }}" required
                       style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Role</label>
                <select name="role" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    @foreach(['Tank', 'Fighter', 'Assassin', 'Mage', 'Marksman', 'Support'] as $role)
                        <option value="{{ $role }}" {{ (old('role', $hero->role ?? '') == $role) ? 'selected' : '' }}>{{ $role }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Lane</label>
                <select name="lane" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    @foreach(['EXP', 'Gold', 'Mid', 'Jungle', 'Roam'] as $lane)
                        <option value="{{ $lane }}" {{ (old('lane', $hero->lane ?? '') == $lane) ? 'selected' : '' }}>{{ $lane }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Specialty</label>
                <input type="text" name="specialty" value="{{ old('specialty', $hero->specialty ?? '') }}"
                       style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Difficulty (1-10)</label>
                <input type="number" name="difficulty" min="1" max="10" value="{{ old('difficulty', $hero->difficulty ?? 1) }}"
                       style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Meta Score (0-10)</label>
                <input type="number" step="0.1" name="meta_score" min="0" max="10" value="{{ old('meta_score', $hero->meta_score ?? 0) }}"
                       style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
            </div>
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Image URL</label>
            <input type="url" name="image_url" value="{{ old('image_url', $hero->image_url ?? '') }}" placeholder="https://example.com/hero.png"
                   style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Description</label>
            <textarea name="description" rows="4" 
                      style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white; resize: vertical;">{{ old('description', $hero->description ?? '') }}</textarea>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="{{ route('admin.heroes.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem;">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem; border-radius: 0.5rem;">{{ isset($hero) ? 'Update Hero' : 'Create Hero' }}</button>
        </div>
    </form>
</div>
@endsection

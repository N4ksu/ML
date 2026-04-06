@extends('layouts.dashboard')

@section('title', isset($patch_change) ? 'Edit Hero Change' : 'Add Hero Change')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ isset($patch_change) ? route('admin.patch-changes.update', $patch_change) : route('admin.patch-changes.store') }}" method="POST">
        @csrf
        @if(isset($patch_change))
            @method('PUT')
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Select Patch</label>
                <select name="patch_id" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    @foreach($patches as $patch)
                        <option value="{{ $patch->id }}" {{ (old('patch_id', $patch_change->patch_id ?? $selected_patch ?? '') == $patch->id) ? 'selected' : '' }}>
                            {{ $patch->version_name }} ({{ $patch->patch_date }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Select Hero</label>
                <select name="hero_id" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    <option value="">-- Choose Hero --</option>
                    @foreach($heroes as $hero)
                        <option value="{{ $hero->id }}" {{ (old('hero_id', $patch_change->hero_id ?? '') == $hero->id) ? 'selected' : '' }}>
                            {{ $hero->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Change Type</label>
                <select name="change_type" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                    @foreach(['buff', 'nerf', 'adjust', 'revamp'] as $type)
                        <option value="{{ $type }}" {{ (old('change_type', $patch_change->change_type ?? '') == $type) ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Impact Score (-10 to 10)</label>
                <input type="number" step="0.1" name="impact_score" min="-10" max="10" value="{{ old('impact_score', $patch_change->impact_score ?? 0) }}"
                       style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <small style="color: var(--text-muted);">+ive for buffs, -ive for nerfs.</small>
            </div>
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Description of Changes</label>
            <textarea name="description" rows="6" placeholder="e.g. Skill 1 damage increased from 200 to 250..." required
                      style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white; resize: vertical;">{{ old('description', $patch_change->description ?? '') }}</textarea>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="{{ route('admin.patch-changes.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem;">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem; border-radius: 0.5rem;">
                {{ isset($patch_change) ? 'Update Change' : 'Save Change' }}
            </button>
        </div>
    </form>
</div>
@endsection

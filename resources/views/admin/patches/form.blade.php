@extends('layouts.dashboard')

@section('title', isset($patch) ? 'Edit Patch' : 'Create Patch')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ isset($patch) ? route('admin.patches.update', $patch) : route('admin.patches.store') }}" method="POST">
        @csrf
        @if(isset($patch))
            @method('PUT')
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Version Name</label>
                <input type="text" name="version_name" value="{{ old('version_name', $patch->version_name ?? '') }}" placeholder="e.g. 1.8.66" required
                       style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Patch Date</label>
                <input type="date" name="patch_date" value="{{ old('patch_date', isset($patch) ? $patch->patch_date : date('Y-m-d')) }}" required
                       style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
            </div>
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Patch Title</label>
            <input type="text" name="title" value="{{ old('title', $patch->title ?? '') }}" placeholder="e.g. March 2024 Update" required
                   style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Summary / Highlights</label>
            <textarea name="summary" rows="6" placeholder="Briefly describe the main changes in this patch..."
                      style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white; resize: vertical;">{{ old('summary', $patch->summary ?? '') }}</textarea>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="{{ route('admin.patches.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem;">Cancel</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem; border-radius: 0.5rem;">{{ isset($patch) ? 'Update Patch' : 'Create Patch' }}</button>
        </div>
    </form>
</div>
@endsection

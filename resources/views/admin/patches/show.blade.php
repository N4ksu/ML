@extends('layouts.dashboard')

@section('title', 'Patch Details: ' . $patch->version_name)

@section('content')
<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem;">
        <div>
            <h1 style="margin: 0;">{{ $patch->title }}</h1>
            <p style="color: var(--primary); font-weight: bold; font-size: 1.1rem; margin-top: 0.5rem;">
                Version: {{ $patch->version_name }} | Released: {{ \Carbon\Carbon::parse($patch->patch_date)->format('F d, Y') }}
            </p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('admin.patches.edit', $patch) }}" class="btn btn-primary" style="text-decoration: none;">Edit Patch</a>
            <a href="{{ route('admin.patches.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none;">Back to List</a>
        </div>
    </div>

    <div style="background: #1e293b; padding: 2rem; border-radius: 0.75rem; border: 1px solid #334155;">
        <h3 style="margin-bottom: 1rem; color: var(--primary);">Summary & Highlights</h3>
        <div style="line-height: 1.8; color: #cbd5e1; white-space: pre-line;">
            {{ $patch->summary ?? 'No summary provided for this patch.' }}
        </div>
    </div>

    <div style="margin-top: 3rem;">
        <h3 style="margin-bottom: 1rem;">Hero Changes in this Patch</h3>
        <div style="padding: 2rem; text-align: center; background: rgba(30, 41, 59, 0.5); border: 2px dashed #334155; border-radius: 0.75rem;">
            <p style="color: var(--text-muted);">Hero change tracking will be implemented in the next module.</p>
            <a href="#" class="btn" style="background: #334155; color: white; margin-top: 1rem; text-decoration: none; display: inline-block;">+ Add Hero Change (Coming Soon)</a>
        </div>
    </div>
</div>
@endsection

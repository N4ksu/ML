@extends('layouts.dashboard')

@section('title', 'Patch Management')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="margin: 0;">Recent Patches</h2>
        <a href="{{ route('admin.patches.create') }}" class="btn btn-primary" style="text-decoration: none;">+ New Patch</a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #334155; color: var(--text-muted);">
                    <th style="padding: 1rem;">Version</th>
                    <th style="padding: 1rem;">Release Date</th>
                    <th style="padding: 1rem;">Title</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patches as $patch)
                    <tr style="border-bottom: 1px solid #1e293b;">
                        <td style="padding: 1rem;"><strong>{{ $patch->version_name }}</strong></td>
                        <td style="padding: 1rem;">{{ \Carbon\Carbon::parse($patch->patch_date)->format('M d, Y') }}</td>
                        <td style="padding: 1rem;">{{ $patch->title }}</td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.patches.show', $patch) }}" class="btn" style="background: #64748b; color: white; border-radius: 4px; padding: 4px 8px; font-size: 0.8rem; text-decoration: none;">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.patches.edit', $patch) }}" class="btn" style="background: #3b82f6; color: white; border-radius: 4px; padding: 4px 8px; font-size: 0.8rem; text-decoration: none;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.patches.destroy', $patch) }}" method="POST" onsubmit="return confirm('Delete this patch?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="background: #ef4444; color: white; border-radius: 4px; padding: 4px 8px; font-size: 0.8rem;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 2rem; text-align: center; color: var(--text-muted);">No patches recorded.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $patches->links() }}
    </div>
</div>
@endsection

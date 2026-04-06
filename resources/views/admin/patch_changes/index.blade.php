@extends('layouts.dashboard')

@section('title', 'Hero Patch Changes')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <form action="{{ route('admin.patch-changes.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; flex: 1;">
            <select name="patch_id" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">All Patches</option>
                @foreach($patches as $patch)
                    <option value="{{ $patch->id }}" {{ request('patch_id') == $patch->id ? 'selected' : '' }}>
                        {{ $patch->version_name }} ({{ $patch->patch_date }})
                    </option>
                @endforeach
            </select>

            <select name="change_type" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">All Types</option>
                @foreach(['buff', 'nerf', 'adjust', 'revamp'] as $type)
                    <option value="{{ $type }}" {{ request('change_type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>

            <select name="hero_id" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">All Heroes</option>
                @foreach($heroes as $hero)
                    <option value="{{ $hero->id }}" {{ request('hero_id') == $hero->id ? 'selected' : '' }}>{{ $hero->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.patch-changes.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.5rem 1rem; border-radius: 0.5rem;">Reset</a>
        </form>

        <a href="{{ route('admin.patch-changes.create', ['patch_id' => request('patch_id')]) }}" class="btn btn-primary" style="text-decoration: none;">+ Add Change</a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #334155; color: var(--text-muted);">
                    <th style="padding: 1rem;">Patch</th>
                    <th style="padding: 1rem;">Hero</th>
                    <th style="padding: 1rem;">Type</th>
                    <th style="padding: 1rem;">Impact</th>
                    <th style="padding: 1rem;">Description</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($changes as $change)
                    <tr style="border-bottom: 1px solid #1e293b;">
                        <td style="padding: 1rem;">{{ $change->patch->version_name }}</td>
                        <td style="padding: 1rem;"><strong>{{ $change->hero->name }}</strong></td>
                        <td style="padding: 1rem;">
                            <span style="
                                padding: 0.25rem 0.5rem; 
                                border-radius: 4px; 
                                font-size: 0.75rem; 
                                font-weight: bold;
                                text-transform: uppercase;
                                background: {{ $change->change_type == 'buff' ? 'rgba(34, 197, 94, 0.2)' : ($change->change_type == 'nerf' ? 'rgba(239, 68, 68, 0.2)' : 'rgba(59, 130, 246, 0.2)') }};
                                color: {{ $change->change_type == 'buff' ? '#22c55e' : ($change->change_type == 'nerf' ? '#ef4444' : '#3b82f6') }};
                            ">
                                {{ $change->change_type }}
                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <span style="color: {{ $change->impact_score > 0 ? '#22c55e' : ($change->impact_score < 0 ? '#ef4444' : '#cbd5e1') }}; font-weight: bold;">
                                {{ $change->impact_score > 0 ? '+' : '' }}{{ $change->impact_score }}
                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $change->description }}">
                                {{ $change->description }}
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.patch-changes.edit', $change) }}" class="btn" style="background: #3b82f6; color: white; border-radius: 4px; padding: 4px 8px; font-size: 0.8rem; text-decoration: none;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.patch-changes.destroy', $change) }}" method="POST" onsubmit="return confirm('Delete this change entry?')">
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
                        <td colspan="6" style="padding: 2rem; text-align: center; color: var(--text-muted);">No hero changes found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $changes->appends(request()->query())->links() }}
    </div>
</div>
@endsection

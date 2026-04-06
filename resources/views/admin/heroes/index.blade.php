@extends('layouts.dashboard')

@section('title', 'Hero Management')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <form action="{{ route('admin.heroes.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; flex: 1;">
            <input type="text" name="search" placeholder="Search hero..." value="{{ request('search') }}" 
                   style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white; min-width: 200px;">
            
            <select name="role" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">All Roles</option>
                @foreach(['Tank', 'Fighter', 'Assassin', 'Mage', 'Marksman', 'Support'] as $role)
                    <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                @endforeach
            </select>

            <select name="lane" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">All Lanes</option>
                @foreach(['EXP', 'Gold', 'Mid', 'Jungle', 'Roam'] as $lane)
                    <option value="{{ $lane }}" {{ request('lane') == $lane ? 'selected' : '' }}>{{ $lane }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.heroes.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.5rem 1rem; border-radius: 0.5rem;">Reset</a>
        </form>

        <a href="{{ route('admin.heroes.create') }}" class="btn btn-primary" style="text-decoration: none;">+ Add Hero</a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #334155; color: var(--text-muted);">
                    <th style="padding: 1rem;">Name</th>
                    <th style="padding: 1rem;">Role</th>
                    <th style="padding: 1rem;">Lane</th>
                    <th style="padding: 1rem;">Meta Score</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($heroes as $hero)
                    <tr style="border-bottom: 1px solid #1e293b;">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                @if($hero->image_url)
                                    <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #334155; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-mask"></i>
                                    </div>
                                @endif
                                <strong>{{ $hero->name }}</strong>
                            </div>
                        </td>
                        <td style="padding: 1rem;">{{ $hero->role }}</td>
                        <td style="padding: 1rem;">{{ $hero->lane }}</td>
                        <td style="padding: 1rem;">
                            <span style="color: {{ $hero->meta_score >= 8 ? '#22c55e' : ($hero->meta_score >= 5 ? '#f59e0b' : '#ef4444') }}; font-weight: bold;">
                                {{ $hero->meta_score }}
                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.heroes.edit', $hero) }}" class="btn" style="background: #3b82f6; color: white; border-radius: 4px; padding: 4px 8px; font-size: 0.8rem; text-decoration: none;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.heroes.destroy', $hero) }}" method="POST" onsubmit="return confirm('Delete this hero?')">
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
                        <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-muted);">No heroes found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $heroes->links() }}
    </div>
</div>
@endsection

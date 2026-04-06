@extends('layouts.dashboard')

@section('title', 'Hero Counter Relationships')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <form action="{{ route('admin.hero-counters.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; flex: 1;">
            <select name="hero_id" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">Hero (Strong Against)</option>
                @foreach($heroes as $hero)
                    <option value="{{ $hero->id }}" {{ request('hero_id') == $hero->id ? 'selected' : '' }}>{{ $hero->name }}</option>
                @endforeach
            </select>

            <select name="counter_hero_id" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">Countered Hero (Weak Against)</option>
                @foreach($heroes as $hero)
                    <option value="{{ $hero->id }}" {{ request('counter_hero_id') == $hero->id ? 'selected' : '' }}>{{ $hero->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.hero-counters.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.5rem 1rem; border-radius: 0.5rem;">Reset</a>
        </form>

        <a href="{{ route('admin.hero-counters.create') }}" class="btn btn-primary" style="text-decoration: none;">+ Add Relationship</a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #334155; color: var(--text-muted);">
                    <th style="padding: 1rem;">Hero</th>
                    <th style="padding: 1rem;">Is Strong Against</th>
                    <th style="padding: 1rem;">Strength Score</th>
                    <th style="padding: 1rem;">Reason</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($counters as $counter)
                    <tr style="border-bottom: 1px solid #1e293b;">
                        <td style="padding: 1rem;"><strong>{{ $counter->hero->name }}</strong></td>
                        <td style="padding: 1rem;">{{ $counter->counterHero->name }}</td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 2px;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star" style="color: {{ $i <= $counter->score ? '#f59e0b' : '#334155' }}; font-size: 0.8rem;"></i>
                                @endfor
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $counter->reason }}">
                                {{ $counter->reason ?? 'No reason provided.' }}
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.hero-counters.edit', $counter) }}" class="btn" style="background: #3b82f6; color: white; border-radius: 4px; padding: 4px 8px; font-size: 0.8rem; text-decoration: none;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.hero-counters.destroy', $counter) }}" method="POST" onsubmit="return confirm('Delete this relationship?')">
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
                        <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-muted);">No counter relationships found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $counters->appends(request()->query())->links() }}
    </div>
</div>
@endsection

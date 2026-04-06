@extends('layouts.dashboard')

@section('title', 'Hero Synergy Relationships')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <form action="{{ route('admin.hero-synergies.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; flex: 1;">
            <select name="hero_id" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">Hero A</option>
                @foreach($heroes as $hero)
                    <option value="{{ $hero->id }}" {{ request('hero_id') == $hero->id ? 'selected' : '' }}>{{ $hero->name }}</option>
                @endforeach
            </select>

            <select name="synergy_hero_id" style="padding: 0.5rem; border-radius: 0.5rem; border: 1px solid #334155; background: #1e293b; color: white;">
                <option value="">Hero B</option>
                @foreach($heroes as $hero)
                    <option value="{{ $hero->id }}" {{ request('synergy_hero_id') == $hero->id ? 'selected' : '' }}>{{ $hero->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.hero-synergies.index') }}" class="btn" style="background: #334155; color: white; text-decoration: none; padding: 0.5rem 1rem; border-radius: 0.5rem;">Reset</a>
        </form>

        <a href="{{ route('admin.hero-synergies.create') }}" class="btn btn-primary" style="text-decoration: none;">+ Add Synergy</a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #334155; color: var(--text-muted);">
                    <th style="padding: 1rem;">Hero A</th>
                    <th style="padding: 1rem;">Hero B</th>
                    <th style="padding: 1rem;">Synergy Strength</th>
                    <th style="padding: 1rem;">Reason / Combo</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($synergies as $synergy)
                    <tr style="border-bottom: 1px solid #1e293b;">
                        <td style="padding: 1rem;"><strong>{{ $synergy->hero->name }}</strong></td>
                        <td style="padding: 1rem;"><strong>{{ $synergy->synergyHero->name }}</strong></td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 2px;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-heart" style="color: {{ $i <= $synergy->score ? '#ef4444' : '#334155' }}; font-size: 0.8rem;"></i>
                                @endfor
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $synergy->reason }}">
                                {{ $synergy->reason ?? 'No reason provided.' }}
                            </div>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.hero-synergies.edit', $synergy) }}" class="btn" style="background: #3b82f6; color: white; border-radius: 4px; padding: 4px 8px; font-size: 0.8rem; text-decoration: none;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.hero-synergies.destroy', $synergy) }}" method="POST" onsubmit="return confirm('Delete this synergy?')">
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
                        <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-muted);">No synergy relationships found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 1.5rem;">
        {{ $synergies->appends(request()->query())->links() }}
    </div>
</div>
@endsection

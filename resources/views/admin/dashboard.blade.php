@extends('layouts.dashboard')

@section('title', 'Admin Overview')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="card stat-card" style="border-top: 4px solid var(--primary);">
        <div>
            <span class="stat-label">Total Heroes</span>
            <div class="stat-value">{{ $stats['total_heroes'] }}</div>
        </div>
        <div class="stat-icon" style="color: var(--primary);">
            <i class="fas fa-mask"></i>
        </div>
    </div>
    
    <div class="card stat-card" style="border-top: 4px solid var(--secondary);">
        <div>
            <span class="stat-label">System Patches</span>
            <div class="stat-value">{{ $stats['total_patches'] }}</div>
        </div>
        <div class="stat-icon" style="color: var(--secondary);">
            <i class="fas fa-file-code"></i>
        </div>
    </div>

    <div class="card stat-card" style="border-top: 4px solid var(--warning);">
        <div>
            <span class="stat-label">Balance Changes</span>
            <div class="stat-value">{{ $stats['total_hero_changes'] }}</div>
        </div>
        <div class="stat-icon" style="color: var(--warning);">
            <i class="fas fa-bolt"></i>
        </div>
    </div>

    <div class="card stat-card" style="border-top: 4px solid var(--danger);">
        <div>
            <span class="stat-label">Counters</span>
            <div class="stat-value">{{ $stats['total_counters'] }}</div>
        </div>
        <div class="stat-icon" style="color: var(--danger);">
            <i class="fas fa-shield-halved"></i>
        </div>
    </div>

    <div class="card stat-card" style="border-top: 4px solid #8b5cf6;">
        <div>
            <span class="stat-label">Synergies</span>
            <div class="stat-value">{{ $stats['total_synergies'] }}</div>
        </div>
        <div class="stat-icon" style="color: #8b5cf6;">
            <i class="fas fa-handshake"></i>
        </div>
    </div>

    <div class="card stat-card" style="border-top: 4px solid #06b6d4;">
        <div>
            <span class="stat-label">Analysis Drafts</span>
            <div class="stat-value">{{ $stats['total_drafts'] }}</div>
        </div>
        <div class="stat-icon" style="color: #06b6d4;">
            <i class="fas fa-robot"></i>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
    <!-- Recent Heroes -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; display: flex; align-items: center; font-size: 1.25rem;">
            <i class="fas fa-clock" style="color: var(--primary); margin-right: 0.75rem;"></i> Recent Heroes
        </h3>
        <table>
            <thead>
                <tr>
                    <th>Hero Name</th>
                    <th>Role</th>
                    <th style="text-align: right;">Updated</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latest_heroes as $hero)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <img src="{{ $hero->image_url }}" alt="" style="width: 38px; height: 38px; border-radius: 10px; margin-right: 1rem; object-fit: cover; border: 1px solid var(--border);">
                                <span style="font-weight: 600;">{{ $hero->name }}</span>
                            </div>
                        </td>
                        <td style="color: var(--text-muted); font-size: 0.85rem;">{{ $hero->role }}</td>
                        <td style="text-align: right; color: var(--text-muted); font-size: 0.8rem;">
                            {{ $hero->updated_at->diffForHumans() }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Latest Patches -->
    <div class="card">
        <h3 style="margin-bottom: 2rem; display: flex; align-items: center; font-size: 1.25rem;">
            <i class="fas fa-tag" style="color: var(--secondary); margin-right: 0.75rem;"></i> Latest Patch Updates
        </h3>
        <table>
            <thead>
                <tr>
                    <th>Version</th>
                    <th>Release Date</th>
                    <th style="text-align: right;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latest_patches as $patch)
                    <tr>
                        <td style="font-weight: 700; color: var(--primary);">v{{ $patch->version_name }}</td>
                        <td style="color: var(--text-muted); font-size: 0.85rem;">
                            {{ \Carbon\Carbon::parse($patch->patch_date)->format('M d, Y') }}
                        </td>
                        <td style="text-align: right;">
                            <span style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; background: rgba(16, 185, 129, 0.1); color: var(--secondary); padding: 4px 10px; border-radius: 20px;">Live</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Hero Changes -->
<div class="card">
    <h3 style="margin-bottom: 2rem; font-size: 1.25rem;">Recent Meta Shift Summary</h3>
    <table>
        <thead>
            <tr>
                <th>Hero</th>
                <th>Patch</th>
                <th>Evaluation</th>
                <th>Intensity</th>
                <th>Modification</th>
            </tr>
        </thead>
        <tbody>
            @foreach($latest_changes as $change)
                <tr>
                    <td style="font-weight: 600;">{{ $change->hero->name }}</td>
                    <td style="font-size: 0.85rem;">v{{ $change->patch->version_name }}</td>
                    <td>
                        <span style="padding: 4px 10px; border-radius: 20px; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; 
                            @if($change->change_type == 'buff') background: rgba(34, 197, 94, 0.1); color: #22c55e; @elseif($change->change_type == 'nerf') background: rgba(239, 68, 68, 0.1); color: #ef4444; @else background: rgba(59, 130, 246, 0.1); color: #3b82f6; @endif">
                            {{ $change->change_type }}
                        </span>
                    </td>
                    <td style="font-weight: 800; font-family: monospace; color: {{ $change->impact_score > 0 ? '#22c55e' : ($change->impact_score < 0 ? '#ef4444' : 'inherit') }}">
                        {{ $change->impact_score > 0 ? '+' : '' }}{{ $change->impact_score }}
                    </td>
                    <td style="color: var(--text-muted); font-size: 0.875rem;">
                        {{ \Illuminate\Support\Str::limit($change->description, 80) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

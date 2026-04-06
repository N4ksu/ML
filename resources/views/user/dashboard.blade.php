@extends('layouts.dashboard')

@section('title', 'User Dashboard')

@section('content')
<div class="card">
    <h3>Welcome, Player!</h3>
    <p>Explore latest hero changes and use the draft assistant to improve your game.</p>
</div>

<div class="card">
    <h4>Latest Patch Notes</h4>
    <p style="color: var(--text-muted);">No patches recorded yet.</p>
</div>
@endsection

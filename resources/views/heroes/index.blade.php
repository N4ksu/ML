@extends('layouts.public')

@section('title', 'Heroes - MLBB Patch Tracker')

@section('content')
<div class="mb-10 text-center">
    <h1 class="text-4xl font-extrabold text-white mb-2 tracking-tight">Explore Heroes</h1>
    <p class="text-gray-400 max-w-2xl mx-auto">Browse the full roster of Mobile Legends: Bang Bang heroes. Filter by role or lane to find your next main.</p>
</div>

<!-- Filters -->
<div class="glass p-6 rounded-2xl mb-12">
    <form action="{{ route('heroes.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search hero name..." 
                   class="w-full bg-dark border border-gray-700 rounded-xl py-3 pl-10 pr-4 text-white focus:ring-2 focus:ring-blue-500 outline-none transition-all">
        </div>

        <select name="role" class="bg-dark border border-gray-700 rounded-xl py-3 px-4 text-white outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Roles</option>
            @foreach(['Tank', 'Fighter', 'Assassin', 'Mage', 'Marksman', 'Support'] as $role)
                <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
            @endforeach
        </select>

        <select name="lane" class="bg-dark border border-gray-700 rounded-xl py-3 px-4 text-white outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Lanes</option>
            @foreach(['EXP Lane', 'Gold Lane', 'Mid Lane', 'Jungle', 'Roam'] as $lane)
                <option value="{{ $lane }}" {{ request('lane') == $lane ? 'selected' : '' }}>{{ $lane }}</option>
            @endforeach
        </select>

        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg shadow-blue-900/20">
            Apply Filters
        </button>
    </form>
</div>

<!-- Hero Grid -->
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
    @forelse($heroes as $hero)
        <a href="{{ route('heroes.show', $hero) }}" class="hero-card glass rounded-2xl overflow-hidden block">
            <div class="aspect-[1/1] bg-gray-800 relative">
                @if($hero->image_url)
                    <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-600">
                        <i class="fas fa-user-shield text-4xl"></i>
                    </div>
                @endif
                <div class="absolute top-2 right-2">
                    <span class="bg-blue-600 text-[10px] font-bold px-2 py-1 rounded-full uppercase">{{ $hero->role }}</span>
                </div>
            </div>
            <div class="p-3">
                <h3 class="text-white font-bold text-center truncate">{{ $hero->name }}</h3>
                <p class="text-gray-500 text-[10px] text-center mt-1 uppercase tracking-wider">{{ $hero->lane }}</p>
                <div class="mt-2 flex justify-center">
                   <div class="bg-dark px-2 py-1 rounded text-[11px] font-bold text-cyan-400">
                       Meta Score: {{ $hero->meta_score }}
                   </div>
                </div>
            </div>
        </a>
    @empty
        <div class="col-span-full py-20 text-center">
            <i class="fas fa-search text-gray-700 text-5xl mb-4"></i>
            <p class="text-gray-500">No heroes found matching your filters.</p>
            <a href="{{ route('heroes.index') }}" class="text-blue-500 hover:underline mt-2 inline-block">Clear all filters</a>
        </div>
    @endforelse
</div>

<div class="mt-12">
    {{ $heroes->appends(request()->query())->links() }}
</div>
@endsection

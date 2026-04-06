@extends('layouts.public')

@section('title', 'Patches - MLBB Patch Tracker')

@section('content')
<div class="mb-12 text-center">
    <h1 class="text-4xl font-extrabold text-white mb-4 tracking-tight">Patch Archives</h1>
    <p class="text-gray-400 max-w-2xl mx-auto mb-8">Stay updated with the latest balance changes, new hero releases, and meta shifts in Mobile Legends.</p>
    
    <div class="max-w-md mx-auto">
        <form action="{{ route('patches.index') }}" method="GET" class="relative">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search patch title or version..." 
                   class="w-full bg-dark/50 border border-gray-700 rounded-2xl py-4 pl-12 pr-4 text-white focus:ring-2 focus:ring-blue-500 outline-none transition-all backdrop-blur-sm shadow-xl">
        </form>
    </div>
</div>

<div class="space-y-6 max-w-4xl mx-auto">
    @forelse($patches as $patch)
        <a href="{{ route('patches.show', $patch) }}" class="glass p-8 rounded-3xl block hover:border-blue-500/50 transition-all group">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-blue-400 font-black text-xl">v{{ $patch->version_name }}</span>
                        <span class="bg-blue-600/20 text-blue-400 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Released</span>
                    </div>
                    <h2 class="text-2xl font-bold text-white group-hover:text-blue-400 transition-colors">{{ $patch->title }}</h2>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="far fa-calendar-alt mr-2"></i> {{ \Carbon\Carbon::parse($patch->patch_date)->format('F d, Y') }}
                    </p>
                </div>
                <div class="flex items-center text-gray-400 group-hover:text-white transition-colors">
                    <span class="mr-4 text-sm font-medium">View Notes</span>
                    <i class="fas fa-arrow-right"></i>
                </div>
            </div>
            
            @if($patch->summary)
                <div class="mt-6 pt-6 border-t border-gray-800 text-gray-400 text-sm line-clamp-2 leading-relaxed">
                    {{ $patch->summary }}
                </div>
            @endif
        </a>
    @empty
        <div class="text-center py-20 glass rounded-3xl">
            <p class="text-gray-500">No patches recorded yet.</p>
        </div>
    @endforelse
</div>

<div class="mt-12 flex justify-center">
    {{ $patches->links() }}
</div>
@endsection

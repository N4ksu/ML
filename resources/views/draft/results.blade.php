@extends('layouts.public')

@section('title', 'Draft Evaluation Results')

@section('content')
<div class="mb-8">
    <a href="{{ route('draft.index') }}" class="text-gray-400 hover:text-white transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Back to Draft Assistant
    </a>
</div>

<div class="space-y-10">
    <!-- Header Summary -->
    <div class="text-center">
        <h1 class="text-5xl font-black text-white mb-4 tracking-tighter">Evaluation Complete</h1>
        <p class="text-gray-400">Based on team synergy, counter relationships, and recent patch data.</p>
    </div>

    <!-- Selections Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Ally Team -->
        <div class="glass p-6 rounded-3xl border-l-4 border-blue-500">
            <h3 class="text-xs font-black text-blue-400 uppercase tracking-widest mb-4">Your Team</h3>
            <div class="flex flex-wrap gap-3">
                @forelse($allyHeroes as $hero)
                    <div class="w-12 h-12 rounded-xl bg-gray-800 overflow-hidden border border-blue-500/20" title="{{ $hero->name }}">
                        <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                    </div>
                @empty
                    <p class="text-gray-600 text-xs italic">No allies selected.</p>
                @endforelse
            </div>
        </div>

        <!-- Enemy Team -->
        <div class="glass p-6 rounded-3xl border-l-4 border-red-500">
            <h3 class="text-xs font-black text-red-500 uppercase tracking-widest mb-4">Enemy Team</h3>
            <div class="flex flex-wrap gap-3">
                @forelse($enemyHeroes as $hero)
                    <div class="w-12 h-12 rounded-xl bg-gray-800 overflow-hidden border border-red-500/20" title="{{ $hero->name }}">
                        <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                    </div>
                @empty
                    <p class="text-gray-600 text-xs italic">No enemies selected.</p>
                @endforelse
            </div>
        </div>

        <!-- Bans -->
        <div class="glass p-6 rounded-3xl border-l-4 border-gray-600">
            <h3 class="text-xs font-black text-gray-500 uppercase tracking-widest mb-4">Banned</h3>
            <div class="flex flex-wrap gap-3">
                @forelse($banHeroes as $hero)
                    <div class="w-10 h-10 rounded-lg bg-gray-800 overflow-hidden grayscale opacity-50" title="{{ $hero->name }}">
                        <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                    </div>
                @empty
                    <p class="text-gray-600 text-xs italic">No bans selected.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if(count($warnings) > 0)
        <!-- Warnings -->
        <div class="glass p-8 rounded-3xl border-b-4 border-red-600">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i> Draft Insights & Warnings
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($warnings as $warning)
                    <div class="flex items-start p-4 bg-red-900/10 border border-red-500/10 rounded-2xl">
                        <i class="fas fa-circle text-red-500 mt-1.5 mr-3 text-[6px]"></i>
                        <p class="text-red-200 text-sm font-medium">{{ $warning }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Recommendations -->
    <div>
        <h2 class="text-2xl font-black text-white mb-8 underline decoration-cyan-500/20 underline-offset-8">Recommended Picks</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
            @foreach($suggestions as $index => $res)
                <div class="glass p-6 rounded-[2.5rem] relative hover:scale-105 transition-transform border border-white/5 shadow-2xl">
                    @if($index == 0)
                        <div class="absolute -top-3 -right-3 bg-amber-500 text-white text-[10px] font-black px-3 py-1 rounded-full shadow-lg z-10">
                            BEST PICK
                        </div>
                    @endif

                    <div class="aspect-square rounded-3xl overflow-hidden bg-gray-800 mb-6 shadow-xl border-4 border-dark">
                        <img src="{{ $res['hero']->image_url }}" alt="{{ $res['hero']->name }}" class="w-full h-full object-cover">
                    </div>

                    <h3 class="text-xl font-black text-white text-center mb-1">{{ $res['hero']->name }}</h3>
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest text-center mb-6 font-bold">{{ $res['hero']->role }} • {{ $res['hero']->lane }}</p>

                    <div class="bg-dark p-4 rounded-3xl border border-gray-800 mb-6 text-center">
                        <div class="text-[10px] text-gray-500 uppercase font-black mb-1">Impact Score</div>
                        <div class="text-2xl font-black text-cyan-400">{{ $res['final_score'] }}</div>
                    </div>

                    <div class="space-y-2">
                        @foreach($res['explanations'] as $exp)
                            <div class="flex items-start text-[10px] text-gray-400 leading-tight">
                                <i class="fas fa-check-circle text-cyan-500/50 mt-0.5 mr-2 shrink-0"></i>
                                <span>{{ $exp }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

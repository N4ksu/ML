@extends('layouts.public')

@section('title', $hero->name . ' - MLBB Patch Tracker')

@section('content')
<div class="mb-8">
    <a href="{{ route('heroes.index') }}" class="text-gray-400 hover:text-white transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Back to Heroes
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Hero Header / Profile -->
    <div class="lg:col-span-1">
        <div class="glass p-6 rounded-3xl sticky top-24">
            <div class="aspect-[1/1] rounded-2xl overflow-hidden bg-gray-800 mb-6 shadow-2xl">
                @if($hero->image_url)
                    <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-700">
                        <i class="fas fa-mask text-9xl"></i>
                    </div>
                @endif
            </div>

            <div class="text-center">
                <h1 class="text-4xl font-black text-white mb-2">{{ $hero->name }}</h1>
                <div class="flex justify-center flex-wrap gap-2 mb-6">
                    <span class="bg-blue-600 text-xs font-bold px-3 py-1 rounded-full uppercase">{{ $hero->role }}</span>
                    <span class="bg-purple-600 text-xs font-bold px-3 py-1 rounded-full uppercase">{{ $hero->lane }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                    <div class="bg-dark p-3 rounded-xl border border-gray-800">
                        <p class="text-gray-500 uppercase text-[10px] font-bold mb-1">Difficulty</p>
                        <p class="text-white font-bold">{{ $hero->difficulty }}</p>
                    </div>
                    <div class="bg-dark p-3 rounded-xl border border-gray-800">
                        <p class="text-gray-500 uppercase text-[10px] font-bold mb-1">Meta Score</p>
                        <p class="text-cyan-400 font-bold text-xl">{{ $hero->meta_score }}</p>
                    </div>
                </div>

                <div class="text-left bg-dark p-4 rounded-xl border border-gray-800">
                    <p class="text-gray-500 uppercase text-[10px] font-bold mb-2">Specialty</p>
                    <p class="text-gray-300 text-sm leading-relaxed">{{ $hero->specialty }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-8">
        <!-- Description -->
        <div class="glass p-8 rounded-3xl">
            <h2 class="text-2xl font-bold text-white mb-4">Hero Description</h2>
            <p class="text-gray-400 leading-relaxed text-lg">
                {{ $hero->description }}
            </p>
        </div>

        <!-- Patch History -->
        <div class="glass p-8 rounded-3xl">
            <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
                <i class="fas fa-history mr-3 text-blue-500"></i> Patch History
            </h2>
            <div class="space-y-4">
                @forelse($hero->patchChanges->sortByDesc(fn($c) => $c->patch->patch_date) as $change)
                    <div class="bg-dark p-6 rounded-2xl border border-gray-800">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="text-blue-400 font-bold">v{{ $change->patch->version_name }}</span>
                                <span class="text-gray-600 mx-2">•</span>
                                <span class="text-gray-500 text-sm">{{ \Carbon\Carbon::parse($change->patch->patch_date)->format('M d, Y') }}</span>
                            </div>
                            <span class="px-2 py-1 rounded text-[10px] font-black uppercase {{ $change->change_type == 'buff' ? 'bg-green-900/30 text-green-400' : ($change->change_type == 'nerf' ? 'bg-red-900/30 text-red-400' : 'bg-blue-900/30 text-blue-400') }}">
                                {{ $change->change_type }}
                            </span>
                        </div>
                        <p class="text-gray-300 text-sm whitespace-pre-line">{{ $change->description }}</p>
                    </div>
                @empty
                    <p class="text-gray-600 italic">No recent patch changes recorded for this hero.</p>
                @endforelse
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Counters -->
            <div class="glass p-8 rounded-3xl">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                    <i class="fas fa-shield-halved mr-3 text-red-500"></i> Counter Tips
                </h2>
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-widest">Strong Against</h3>
                    @forelse($hero->counters as $counter)
                        <a href="{{ route('heroes.show', $counter->counterHero) }}" class="flex items-center p-3 bg-dark/50 rounded-xl hover:bg-dark transition-colors group">
                            <div class="w-10 h-10 rounded-lg bg-gray-800 mr-3 overflow-hidden">
                                @if($counter->counterHero->image_url)
                                    <img src="{{ $counter->counterHero->image_url }}" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-grow">
                                <span class="text-white group-hover:text-blue-400 transition-colors">{{ $counter->counterHero->name }}</span>
                                <div class="flex mt-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star text-[8px] {{ $i <= $counter->score ? 'text-amber-500' : 'text-gray-700' }} mr-0.5"></i>
                                    @endfor
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-700 text-xs"></i>
                        </a>
                    @empty
                        <p class="text-gray-600 text-sm">No counter data yet.</p>
                    @endforelse

                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-widest mt-6">Countered By</h3>
                    @forelse($hero->counteredBy as $counter)
                        <a href="{{ route('heroes.show', $counter->hero) }}" class="flex items-center p-3 bg-dark/50 rounded-xl hover:bg-dark transition-colors group">
                            <div class="w-10 h-10 rounded-lg bg-gray-800 mr-3 overflow-hidden">
                                @if($counter->hero->image_url)
                                    <img src="{{ $counter->hero->image_url }}" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-grow">
                                <span class="text-white group-hover:text-blue-400 transition-colors">{{ $counter->hero->name }}</span>
                                <div class="flex mt-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star text-[8px] {{ $i <= $counter->score ? 'text-amber-500' : 'text-gray-700' }} mr-0.5"></i>
                                    @endfor
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-700 text-xs"></i>
                        </a>
                    @empty
                        <p class="text-gray-600 text-sm">No countered-by data yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Synergies -->
            <div class="glass p-8 rounded-3xl">
                <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                    <i class="fas fa-handshake mr-3 text-green-500"></i> Best Partners
                </h2>
                <div class="space-y-4">
                    @forelse($hero->synergies as $synergy)
                        <a href="{{ route('heroes.show', $synergy->synergyHero) }}" class="flex items-center p-4 bg-dark/50 rounded-2xl hover:bg-dark transition-colors group">
                             <div class="w-12 h-12 rounded-xl bg-gray-800 mr-4 overflow-hidden border-2 border-green-500/20">
                                @if($synergy->synergyHero->image_url)
                                    <img src="{{ $synergy->synergyHero->image_url }}" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-grow">
                                <span class="text-white font-bold group-hover:text-green-400 transition-colors">{{ $synergy->synergyHero->name }}</span>
                                <div class="flex mt-1 items-center">
                                    <div class="flex mr-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-heart text-[8px] {{ $i <= $synergy->score ? 'text-red-500' : 'text-gray-700' }} mr-0.5"></i>
                                        @endfor
                                    </div>
                                    <span class="text-[10px] text-gray-500 truncate max-w-[100px]">{{ $synergy->reason }}</span>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-700 text-sm"></i>
                        </a>
                    @empty
                        <p class="text-gray-600 text-sm italic">No synergy data recorded. This hero works well in any lineup!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

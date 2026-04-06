@extends('layouts.public')

@section('title', 'Patch ' . $patch->version_name . ' - ' . $patch->title)

@section('content')
<div class="mb-8">
    <a href="{{ route('patches.index') }}" class="text-gray-400 hover:text-white transition-colors">
        <i class="fas fa-arrow-left mr-2"></i> Back to Patches
    </a>
</div>

<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="glass p-10 rounded-3xl mb-8 border-l-8 border-blue-600">
        <div class="flex items-center gap-3 mb-4">
            <span class="text-blue-400 font-black text-2xl uppercase tracking-tighter">v{{ $patch->version_name }}</span>
            <span class="text-gray-600">•</span>
            <span class="text-gray-400">Released {{ \Carbon\Carbon::parse($patch->patch_date)->format('F d, Y') }}</span>
        </div>
        <h1 class="text-5xl font-black text-white mb-6 leading-tight">{{ $patch->title }}</h1>
        <div class="p-6 bg-dark/50 rounded-2xl border border-gray-800 text-gray-300 leading-relaxed italic">
            {{ $patch->summary }}
        </div>
    </div>

    <!-- Hero Changes Table of Contents / Summary -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="fas fa-bolt text-yellow-500 mr-4"></i> Hero Adjustments
        </h2>

        @php
            $buffs = $patch->heroChanges->where('change_type', 'buff');
            $nerfs = $patch->heroChanges->where('change_type', 'nerf');
            $others = $patch->heroChanges->whereNotIn('change_type', ['buff', 'nerf']);
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="glass p-4 rounded-2xl text-center border-b-4 border-green-500">
                <p class="text-gray-500 text-[10px] font-black uppercase mb-1">Buffs</p>
                <p class="text-3xl font-black text-white">{{ $buffs->count() }}</p>
            </div>
            <div class="glass p-4 rounded-2xl text-center border-b-4 border-red-500">
                <p class="text-gray-500 text-[10px] font-black uppercase mb-1">Nerfs</p>
                <p class="text-3xl font-black text-white">{{ $nerfs->count() }}</p>
            </div>
            <div class="glass p-4 rounded-2xl text-center border-b-4 border-blue-500">
                <p class="text-gray-500 text-[10px] font-black uppercase mb-1">Adjustments</p>
                <p class="text-3xl font-black text-white">{{ $others->count() }}</p>
            </div>
        </div>

        <!-- Detailed Changes -->
        <div class="space-y-8">
            @foreach($patch->heroChanges->groupBy('change_type') as $type => $changes)
                <div>
                   <h3 class="text-xs font-black uppercase tracking-[0.2em] mb-4 {{ $type == 'buff' ? 'text-green-500' : ($type == 'nerf' ? 'text-red-500' : 'text-blue-500') }}">
                       {{ $type }}s
                   </h3>
                   <div class="space-y-4">
                       @foreach($changes as $change)
                           <div class="glass rounded-3xl overflow-hidden flex flex-col sm:flex-row">
                               <div class="sm:w-48 bg-dark/80 p-6 flex flex-col items-center justify-center border-r border-gray-800">
                                   <div class="w-16 h-16 rounded-2xl overflow-hidden bg-gray-800 mb-3 border-2 {{ $type == 'buff' ? 'border-green-500/30' : ($type == 'nerf' ? 'border-red-500/30' : 'border-blue-500/30') }}">
                                       @if($change->hero->image_url)
                                           <img src="{{ $change->hero->image_url }}" alt="" class="w-full h-full object-cover">
                                       @endif
                                   </div>
                                   <a href="{{ route('heroes.show', $change->hero) }}" class="text-white font-bold hover:text-blue-400 transition-colors text-center text-sm line-clamp-1">
                                       {{ $change->hero->name }}
                                   </a>
                               </div>
                               <div class="flex-grow p-6 sm:p-8">
                                   <div class="flex justify-between items-start mb-4">
                                       <span class="text-xs font-bold text-gray-500">{{ $change->hero->role }} • {{ $change->hero->lane }}</span>
                                       <div class="flex items-center bg-dark px-3 py-1 rounded-full border border-gray-800">
                                           <span class="text-[10px] font-black text-gray-400 mr-2">IMPACT</span>
                                           <span class="text-sm font-black {{ $change->impact_score > 0 ? 'text-green-400' : ($change->impact_score < 0 ? 'text-red-400' : 'text-blue-400') }}">
                                               {{ $change->impact_score > 0 ? '+' : '' }}{{ $change->impact_score }}
                                           </span>
                                       </div>
                                   </div>
                                   <div class="text-gray-300 text-sm leading-relaxed whitespace-pre-line">
                                       {{ $change->description }}
                                   </div>
                               </div>
                           </div>
                       @endforeach
                   </div>
                </div>
            @endforeach

            @if($patch->heroChanges->isEmpty())
                <div class="glass p-12 rounded-3xl text-center">
                    <p class="text-gray-600 italic">No specific hero changes detailed for this patch yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

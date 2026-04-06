@extends('layouts.public')

@section('title', 'MLBB Patch Tracker & Draft Assistant')

@section('content')
<div class="relative py-20 overflow-hidden">
    <!-- Background glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[600px] bg-blue-600/10 blur-[120px] -z-10 rounded-full"></div>
    
    <div class="text-center max-w-4xl mx-auto px-4">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-bold mb-8 animate-pulse">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
            </span>
            NOW UPDATED FOR SEASON 31
        </div>
        
        <h1 class="text-6xl md:text-8xl font-black text-white mb-8 leading-tight tracking-tighter">
            Master the <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-cyan-400 to-indigo-500">MLBB Meta</span>
        </h1>
        
        <p class="text-xl text-gray-400 mb-12 leading-relaxed font-light">
            The ultimate companion for Mobile Legends: Bang Bang. Track patch changes, analyze hero counters, and get AI-powered draft suggestions to dominate your rank.
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
            <a href="{{ route('heroes.index') }}" class="group relative px-10 py-5 bg-blue-600 rounded-2xl font-black text-white overflow-hidden transition-all hover:scale-105 active:scale-95 shadow-2xl shadow-blue-900/40">
                <span class="relative z-10">EXPLORE HEROES</span>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-blue-700 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </a>
            
            <a href="{{ route('patches.index') }}" class="px-10 py-5 bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl font-black text-gray-300 hover:text-white transition-all backdrop-blur-sm">
                VIEW PATCHES
            </a>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-32">
            <div class="glass p-8 rounded-3xl text-left hover:border-blue-500/30 transition-all group">
                <div class="w-14 h-14 bg-blue-600/20 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-bolt text-2xl text-blue-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Live Patch Tracking</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Real-time updates on hero buffs, nerfs, and adjustments directly from the latest patch notes.</p>
            </div>

            <div class="glass p-8 rounded-3xl text-left hover:border-purple-500/30 transition-all group">
                <div class="w-14 h-14 bg-purple-600/20 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-shield-halved text-2xl text-purple-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Advanced Counters</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Detailed counter-pick relationships verified by high-rank data and skill-set analysis.</p>
            </div>

            <div class="glass p-8 rounded-3xl text-left hover:border-cyan-500/30 transition-all group">
                <div class="w-14 h-14 bg-cyan-600/20 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-robot text-2xl text-cyan-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Draft Assistant</h3>
                <p class="text-gray-500 text-sm leading-relaxed">AI suggestions for the best picks based on your team synergy and opponent weaknesses.</p>
            </div>
        </div>
    </div>
</div>
@endsection

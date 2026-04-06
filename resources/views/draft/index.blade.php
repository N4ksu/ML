@extends('layouts.public')

@section('title', 'Draft Assistant - MLBB Patch Tracker')

@section('content')
<div x-data="draftAssistant()" class="max-w-6xl mx-auto">
    <div class="mb-12 text-center">
        <h1 class="text-5xl font-black text-white mb-4 tracking-tighter">Draft Assistant</h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Select the current picks and bans to get AI-powered suggestions for the best next pick.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Input Section -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Bans -->
            <div class="glass p-6 rounded-3xl">
                <h2 class="text-sm font-black text-gray-500 uppercase tracking-widest mb-4 flex justify-between">
                    <span>Banned Heroes</span>
                    <span class="text-xs font-normal lowercase tracking-normal" x-text="bans.filter(b => b).length + '/10'"></span>
                </h2>
                <div class="grid grid-cols-5 gap-3">
                    <template x-for="(ban, index) in bans" :key="'ban-'+index">
                        <div class="relative group">
                            <button @click="openSelector('bans', index)" 
                                    class="w-full aspect-square rounded-xl border-2 border-dashed border-gray-800 flex items-center justify-center hover:border-red-500/50 transition-all overflow-hidden bg-dark/50"
                                    :class="ban ? 'border-none' : ''">
                                <template x-if="!ban">
                                    <i class="fas fa-ban text-gray-800 group-hover:text-red-500/50 transition-colors"></i>
                                </template>
                                <template x-if="ban">
                                    <img :src="getHero(ban).image_url" class="w-full h-full object-cover grayscale opacity-50">
                                </template>
                            </button>
                            <template x-if="ban">
                                <button @click="removeHero('bans', index)" class="absolute -top-2 -right-2 w-5 h-5 bg-red-600 rounded-full text-[10px] flex items-center justify-center hover:bg-red-500">
                                    <i class="fas fa-times"></i>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Allied Picks -->
                <div class="glass p-6 rounded-3xl border-l-4 border-blue-500">
                    <h2 class="text-sm font-black text-blue-400 uppercase tracking-widest mb-4 flex justify-between">
                        <span>Allied Picks</span>
                        <span class="text-xs font-normal text-gray-500 lowercase tracking-normal" x-text="allies.filter(a => a).length + '/5'"></span>
                    </h2>
                    <div class="space-y-3">
                        <template x-for="(ally, index) in allies" :key="'ally-'+index">
                            <div class="relative group h-16">
                                <button @click="openSelector('allies', index)" 
                                        class="w-full h-full rounded-2xl border-2 border-dashed border-gray-800 flex items-center px-4 hover:border-blue-500/50 transition-all bg-dark/50 overflow-hidden"
                                        :class="ally ? 'border-solid border-blue-500/30' : ''">
                                    <template x-if="!ally">
                                        <div class="flex items-center text-gray-600 group-hover:text-blue-500/50 transition-colors">
                                            <i class="fas fa-plus-circle mr-3"></i>
                                            <span class="text-xs font-bold uppercase tracking-wider">Select Allied Hero</span>
                                        </div>
                                    </template>
                                    <template x-if="ally">
                                        <div class="flex items-center w-full">
                                            <div class="w-10 h-10 rounded-lg bg-gray-800 mr-3 overflow-hidden shrink-0">
                                                <img :src="getHero(ally).image_url" class="w-full h-full object-cover">
                                            </div>
                                            <div class="text-left">
                                                <div class="text-white font-bold text-sm" x-text="getHero(ally).name"></div>
                                                <div class="text-[10px] text-gray-500 uppercase tracking-wider" x-text="getHero(ally).role"></div>
                                            </div>
                                        </div>
                                    </template>
                                </button>
                                <template x-if="ally">
                                    <button @click="removeHero('allies', index)" class="absolute top-1/2 -right-3 -translate-y-1/2 w-6 h-6 bg-red-600 rounded-full text-xs flex items-center justify-center hover:bg-red-500 shadow-lg">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Enemy Picks -->
                <div class="glass p-6 rounded-3xl border-l-4 border-red-500">
                    <h2 class="text-sm font-black text-red-500 uppercase tracking-widest mb-4 flex justify-between">
                        <span>Enemy Picks</span>
                        <span class="text-xs font-normal text-gray-500 lowercase tracking-normal" x-text="enemies.filter(e => e).length + '/5'"></span>
                    </h2>
                    <div class="space-y-3">
                        <template x-for="(enemy, index) in enemies" :key="'enemy-'+index">
                            <div class="relative group h-16">
                                <button @click="openSelector('enemies', index)" 
                                        class="w-full h-full rounded-2xl border-2 border-dashed border-gray-800 flex items-center px-4 hover:border-red-500/50 transition-all bg-dark/50 overflow-hidden"
                                        :class="enemy ? 'border-solid border-red-500/30' : ''">
                                    <template x-if="!enemy">
                                        <div class="flex items-center text-gray-600 group-hover:text-red-500/50 transition-colors">
                                            <i class="fas fa-plus-circle mr-3"></i>
                                            <span class="text-xs font-bold uppercase tracking-wider">Select Enemy Hero</span>
                                        </div>
                                    </template>
                                    <template x-if="enemy">
                                        <div class="flex items-center w-full">
                                            <div class="w-10 h-10 rounded-lg bg-gray-800 mr-3 overflow-hidden shrink-0">
                                                <img :src="getHero(enemy).image_url" class="w-full h-full object-cover">
                                            </div>
                                            <div class="text-left">
                                                <div class="text-white font-bold text-sm" x-text="getHero(enemy).name"></div>
                                                <div class="text-[10px] text-gray-500 uppercase tracking-wider" x-text="getHero(enemy).role"></div>
                                            </div>
                                        </div>
                                    </template>
                                </button>
                                <template x-if="enemy">
                                    <button @click="removeHero('enemies', index)" class="absolute top-1/2 -right-3 -translate-y-1/2 w-6 h-6 bg-red-600 rounded-full text-xs flex items-center justify-center hover:bg-red-500 shadow-lg">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            
            <button @click="analyze()" 
                    class="w-full py-5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-black text-xl rounded-2xl shadow-2xl shadow-blue-900/40 transition-all transform active:scale-[0.98] flex items-center justify-center"
                    :disabled="loading">
                <template x-if="!loading">
                    <span>ANALYZE DRAFT</span>
                </template>
                <template x-if="loading">
                    <i class="fas fa-circle-notch animate-spin"></i>
                </template>
            </button>
        </div>

        <!-- Suggestions Section -->
        <div class="lg:col-span-1">
            <div class="glass p-8 rounded-3xl sticky top-24 min-h-[400px]">
                <h2 class="text-sm font-black text-cyan-400 uppercase tracking-widest mb-8 text-center underline decoration-cyan-500/20 underline-offset-8">Draft Insights</h2>
                
                <!-- Full Results Form -->
                <form id="resultsForm" action="{{ route('draft.results') }}" method="POST" class="hidden">
                    @csrf
                    <template x-for="(hero, i) in allies">
                        <input type="hidden" :name="'allies['+i+']'" :value="hero">
                    </template>
                    <template x-for="(hero, i) in enemies">
                        <input type="hidden" :name="'enemies['+i+']'" :value="hero">
                    </template>
                    <template x-for="(hero, i) in bans">
                        <input type="hidden" :name="'bans['+i+']'" :value="hero">
                    </template>
                </form>

                <!-- Full Report Button (appears after analysis) -->
                <button x-show="results.length" @click="document.getElementById('resultsForm').submit()" 
                        class="w-full mb-8 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-[10px] font-black text-gray-400 hover:text-white transition-all uppercase tracking-widest">
                    <i class="fas fa-file-alt mr-2 text-blue-500"></i> View Full Report
                </button>

                <!-- Composition Warnings -->
                <div x-show="warnings.length" class="mb-8 space-y-2">
                    <template x-for="warning in warnings">
                        <div class="flex items-start p-3 bg-red-900/20 border border-red-500/20 rounded-xl">
                            <i class="fas fa-exclamation-triangle text-red-500 mt-0.5 mr-3 text-xs"></i>
                            <p class="text-[10px] text-red-200 font-bold leading-tight" x-text="warning"></p>
                        </div>
                    </template>
                </div>

                <div x-show="!results.length && !loading" class="flex flex-col items-center justify-center text-center h-64">
                    <i class="fas fa-brain text-gray-800 text-5xl mb-4"></i>
                    <p class="text-gray-600 italic">Fill in the picks and click analyze to get suggestions.</p>
                </div>

                <div x-show="loading" class="space-y-4 animate-pulse">
                    <template x-for="i in 3">
                        <div class="h-20 bg-dark/50 rounded-2xl border border-gray-800"></div>
                    </template>
                </div>

                <div x-show="results.length" class="space-y-4">
                    <template x-for="(res, i) in results" :key="res.hero.id">
                        <div class="p-4 bg-dark rounded-2xl border border-gray-800 hover:border-cyan-500/30 transition-all">
                            <div class="flex items-center mb-3">
                                <div class="w-12 h-12 rounded-xl bg-gray-800 mr-4 overflow-hidden border-2 border-cyan-500/20 shrink-0">
                                    <img :src="res.hero.image_url" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-grow">
                                    <div class="flex justify-between items-start">
                                        <span class="text-white font-bold" x-text="res.hero.name"></span>
                                        <span class="bg-cyan-500/10 text-cyan-400 text-[10px] font-black px-2 py-0.5 rounded" x-text="'SCORE: ' + res.final_score"></span>
                                    </div>
                                    <div class="text-[10px] text-gray-500 uppercase font-black" x-text="res.hero.role + ' • ' + res.hero.lane"></div>
                                </div>
                            </div>
                            
                            <!-- Detailed Breakdown -->
                            <div class="grid grid-cols-3 gap-1 mb-4">
                                <div class="bg-blue-600/5 p-1 px-2 rounded border border-blue-500/10 text-center">
                                    <div class="text-[8px] text-gray-500 uppercase">Meta</div>
                                    <div class="text-[10px] font-bold text-blue-400" x-text="'+' + res.meta_contribution"></div>
                                </div>
                                <div class="bg-green-600/5 p-1 px-2 rounded border border-green-500/10 text-center">
                                    <div class="text-[8px] text-gray-500 uppercase">Synergy</div>
                                    <div class="text-[10px] font-bold text-green-400" x-text="'+' + res.synergy_contribution"></div>
                                </div>
                                <div class="bg-red-600/5 p-1 px-2 rounded border border-red-500/10 text-center">
                                    <div class="text-[8px] text-gray-500 uppercase">Counter</div>
                                    <div class="text-[10px] font-bold" :class="res.counter_contribution >= 0 ? 'text-cyan-400' : 'text-red-400'" x-text="(res.counter_contribution >= 0 ? '+' : '') + res.counter_contribution"></div>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <template x-for="exp in res.explanations">
                                    <div class="flex items-center text-[10px] text-gray-400">
                                        <i class="fas fa-check-circle text-cyan-500/50 mr-2 shrink-0 text-[8px]"></i>
                                        <span x-text="exp"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Selector Modal -->
    <div x-show="showSelector" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-dark/80 backdrop-blur-md"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
        <div class="glass w-full max-w-4xl p-8 rounded-[2rem] max-h-[80vh] flex flex-col shadow-2xl border border-white/5" @click.away="showSelector = false">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black text-white">Select Hero</h3>
                <button @click="showSelector = false" class="text-gray-500 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="relative mb-6">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                <input type="text" x-model="heroSearch" placeholder="Search hero name..." 
                       class="w-full bg-dark/50 border border-gray-700 rounded-2xl py-4 pl-12 pr-4 text-white focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="overflow-y-auto grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-4 custom-scrollbar pr-2">
                <template x-for="hero in filteredHeroes" :key="hero.id">
                    <button @click="selectHero(hero.id)" 
                            class="group p-2 rounded-2xl hover:bg-white/5 transition-all flex flex-col items-center"
                            :disabled="isHeroDisabled(hero.id)"
                            :class="isHeroDisabled(hero.id) ? 'opacity-20 cursor-not-allowed grayscale' : ''">
                        <div class="w-full aspect-square rounded-2xl bg-gray-800 mb-2 overflow-hidden border-2 border-transparent group-hover:border-blue-500 transition-all">
                            <img :src="hero.image_url" class="w-full h-full object-cover">
                        </div>
                        <span class="text-[10px] font-bold text-gray-300 text-center truncate w-full" x-text="hero.name"></span>
                    </button>
                </template>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
function draftAssistant() {
    return {
        allies: [null, null, null, null, null],
        enemies: [null, null, null, null, null],
        bans: Array(10).fill(null),
        heroes: @json($heroes),
        showSelector: false,
        selectorType: '',
        selectorIndex: 0,
        heroSearch: '',
        results: [],
        warnings: [],
        loading: false,

        openSelector(type, index) {
            this.selectorType = type;
            this.selectorIndex = index;
            this.heroSearch = '';
            this.showSelector = true;
        },

        getHero(id) {
            return this.heroes.find(h => h.id == id);
        },

        get filteredHeroes() {
            if (!this.heroSearch) return this.heroes;
            return this.heroes.filter(h => h.name.toLowerCase().includes(this.heroSearch.toLowerCase()));
        },

        isHeroDisabled(id) {
            return this.allies.includes(id) || this.enemies.includes(id) || this.bans.includes(id);
        },

        selectHero(id) {
            this[this.selectorType][this.selectorIndex] = id;
            this.showSelector = false;
        },

        removeHero(type, index) {
            this[type][index] = null;
        },

        async analyze() {
            this.loading = true;
            this.results = [];
            
            try {
                const response = await fetch('{{ route('draft.analyze') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        allies: this.allies,
                        enemies: this.enemies,
                        bans: this.bans
                    })
                });
                
                const data = await response.json();
                this.results = data.suggestions;
                this.warnings = data.warnings;
            } catch (error) {
                console.error("Analysis failed:", error);
                alert("Something went wrong with the analysis. Please try again.");
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #334155;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #475569;
    }
</style>
@endsection

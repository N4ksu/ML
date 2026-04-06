@extends('layouts.public')

@section('title', 'My Draft History - MLBB Patch Tracker')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h1 class="text-4xl font-black text-white mb-2 tracking-tighter">Draft History</h1>
            <p class="text-gray-400 font-light">Review your previous draft analysis sessions and recommendations.</p>
        </div>
        <a href="{{ route('draft.index') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-bold transition-all shadow-lg shadow-blue-900/20">
            <i class="fas fa-plus mr-2"></i> New Draft
        </a>
    </div>

    <div class="space-y-4">
        @forelse($sessions as $session)
            <div class="glass p-6 rounded-3xl border border-white/5 hover:border-blue-500/30 transition-all group">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex-grow">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest bg-dark px-2 py-1 rounded">
                                {{ $session->created_at->format('M d, Y • H:i') }}
                            </span>
                            <span class="text-gray-700">|</span>
                            <span class="text-blue-400 text-xs font-bold">{{ count($session->ally_picks_json) }} Allies vs {{ count($session->enemy_picks_json) }} Enemies</span>
                        </div>
                        
                        <div class="flex items-center gap-8">
                            <!-- Ally Icons -->
                            <div class="flex -space-x-3">
                                @foreach($session->ally_picks_json as $heroId)
                                    @php $hero = \App\Models\Hero::find($heroId); @endphp
                                    @if($hero)
                                        <div class="w-10 h-10 rounded-full border-2 border-dark overflow-hidden bg-gray-800" title="{{ $hero->name }}">
                                            <img src="{{ $hero->image_url }}" alt="" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <div class="text-gray-700 font-black text-xl italic">VS</div>

                            <!-- Enemy Icons -->
                            <div class="flex -space-x-3">
                                @foreach($session->enemy_picks_json as $heroId)
                                    @php $hero = \App\Models\Hero::find($heroId); @endphp
                                    @if($hero)
                                        <div class="w-10 h-10 rounded-full border-2 border-dark overflow-hidden bg-gray-800" title="{{ $hero->name }}">
                                            <img src="{{ $hero->image_url }}" alt="" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col items-center md:items-end gap-3">
                        <div class="text-center md:text-right">
                            <p class="text-[10px] font-black text-gray-500 uppercase tracking-tighter mb-1">Top Recommendation</p>
                            @php $topSuggestion = $session->result_json['suggestions'][0] ?? null; @endphp
                            @if($topSuggestion)
                                <p class="text-white font-black text-lg">{{ $topSuggestion['hero']['name'] }}</p>
                                <p class="text-cyan-400 text-xs font-bold">Score: {{ $topSuggestion['final_score'] }}</p>
                            @else
                                <p class="text-gray-600 italic text-sm">No analysis</p>
                            @endif
                        </div>
                        
                        <form action="{{ route('draft.results') }}" method="POST">
                            @csrf
                            @foreach($session->ally_picks_json as $i => $id) <input type="hidden" name="allies[{{$i}}]" value="{{$id}}"> @endforeach
                            @foreach($session->enemy_picks_json as $i => $id) <input type="hidden" name="enemies[{{$i}}]" value="{{$id}}"> @endforeach
                            @foreach($session->banned_heroes_json as $i => $id) <input type="hidden" name="bans[{{$i}}]" value="{{$id}}"> @endforeach
                            <button type="submit" class="text-blue-400 hover:text-white text-xs font-black uppercase tracking-widest border border-blue-500/20 px-4 py-2 rounded-xl hover:bg-blue-600 transition-all">
                                View Full Report
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="glass p-20 rounded-3xl text-center">
                <i class="fas fa-history text-gray-800 text-6xl mb-6"></i>
                <h3 class="text-xl font-bold text-gray-400 mb-2">No Draft History Found</h3>
                <p class="text-gray-600 mb-8">Start your first draft session to see your history here.</p>
                <a href="{{ route('draft.index') }}" class="px-8 py-4 bg-blue-600 text-white rounded-2xl font-black shadow-2xl shadow-blue-900/40">
                    CREATE NEW DRAFT
                </a>
            </div>
        @endforelse

        <div class="mt-8">
            {{ $sessions->links() }}
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', __('admin.overview'))

@section('content')
<div class="space-y-8">
    <!-- Header Hero -->
    <div class="bg-primary rounded-3xl p-8 text-white relative overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-1/3 opacity-10 pointer-events-none">
            <span class="material-symbols-outlined text-[200px] -rotate-12 translate-x-20">insights</span>
        </div>
        <div class="relative z-10">
            <h2 class="font-headline text-3xl font-extrabold tracking-tight mb-2">{{ __('student.welcome_user', ['name' => $user->name]) }}</h2>
            <p class="text-white/70 text-sm max-w-md italic">"{{ __('student.academic_advisory') }}: Your current trajectory shows strong potential in technical subjects."</p>
        </div>
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10">
                <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">{{ __('student.academic_standing') }}</p>
                <h4 class="text-xl font-extrabold mt-1">N/A <span class="text-xs font-normal opacity-60">/ {{ $user->classe->users_count ?? '0' }}</span></h4>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10">
                <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">{{ __('admin.average_grade') }}</p>
                <h4 class="text-xl font-extrabold mt-1">{{ number_format($average, 2) }} <span class="text-xs font-normal opacity-60">/ 20</span></h4>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10">
                <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">{{ __('student.mastery_index') }}</p>
                <h4 class="text-xl font-extrabold mt-1">{{ number_format(($average/20)*100, 0) }}%</h4>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Progress & Prediction -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-50">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="font-headline text-lg font-bold text-slate-900">{{ __('student.semester_progress') }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ __('student.growth_trajectory') }}</p>
                    </div>
                </div>
                
                <div class="h-64 flex items-end gap-2 px-4">
                    <!-- Fake Chart for Visual -->
                    @foreach($subjects as $subj)
                        <div class="flex-grow flex flex-col items-center gap-2 group relative">
                            <div class="w-full bg-slate-50 rounded-full h-48 relative overflow-hidden flex flex-col justify-end">
                                <div class="w-full bg-primary/20 rounded-full transition-all duration-1000" style="height: {{ ($subj['moyenne']/20)*100 }}%"></div>
                                <div class="absolute bottom-0 left-0 w-full bg-primary rounded-full transition-all duration-1000 delay-300" style="height: {{ (($subj['moyenne']-1)/20)*100 }}%"></div>
                            </div>
                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-tighter truncate w-full text-center">{{ $subj['nom'] }}</span>
                            
                            <!-- Tooltip -->
                            <div class="absolute -top-12 opacity-0 group-hover:opacity-100 transition-opacity bg-slate-900 text-white text-[10px] py-1 px-2 rounded-lg pointer-events-none whitespace-nowrap">
                                {{ number_format($subj['moyenne'], 2) }} / 20
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 flex items-center gap-6 border-t border-slate-50 pt-6">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-primary"></div>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">{{ __('student.actual') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-primary/20"></div>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">{{ __('student.predicted') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-50">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-headline text-lg font-bold text-slate-900">{{ __('student.latest_grades') }}</h3>
                    <a href="#" class="text-[10px] font-bold text-secondary uppercase tracking-widest">{{ __('student.view_transcript') }}</a>
                </div>
                <div class="space-y-4">
                    @forelse($latestNotes as $note)
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl group hover:bg-white hover:shadow-md hover:shadow-slate-100 transition-all border border-transparent hover:border-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                                    <span class="material-symbols-outlined text-lg">book</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $note->matiere->nom }}</p>
                                    <p class="text-[10px] text-slate-400 font-semibold">{{ $note->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-extrabold {{ $note->valeur >= 10 ? 'text-primary' : 'text-red-500' }}">{{ number_format($note->valeur, 2) }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ __('student.avg_label') }}: {{ number_format($note->moyenne_classe, 2) }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center py-8 text-slate-400 text-sm italic">{{ __('student.no_grades') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- AI Sidebar -->
        <div class="space-y-8">
            <div class="bg-gradient-to-br from-secondary to-blue-600 rounded-3xl p-8 text-white shadow-xl shadow-secondary/20">
                <span class="material-symbols-outlined text-4xl mb-6">auto_awesome</span>
                <h3 class="font-headline text-xl font-bold mb-2">{{ __('student.predictive_suite') }}</h3>
                <p class="text-white/70 text-sm leading-relaxed mb-6">{{ __('student.ai_prediction_text', ['score' => number_format($predicted, 2)]) }}</p>
                <button class="w-full bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white/20 py-3 rounded-xl font-bold text-sm transition-all">
                    {{ __('student.launch_simulator') }}
                </button>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-50">
                <h3 class="font-headline text-lg font-bold text-slate-900 mb-6">{{ __('student.alerts') }}</h3>
                <div class="space-y-6">
                    @if($average < 10 && $average > 0)
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-red-50 text-red-500 flex-shrink-0 flex items-center justify-center mt-1">
                                <span class="material-symbols-outlined text-lg">warning</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900">{{ __('student.at_risk') }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ __('student.at_risk_text') }}</p>
                            </div>
                        </div>
                    @else
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-green-50 text-green-500 flex-shrink-0 flex items-center justify-center mt-1">
                                <span class="material-symbols-outlined text-lg">verified</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900">{{ __('student.good_level') }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ __('student.good_level_text') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

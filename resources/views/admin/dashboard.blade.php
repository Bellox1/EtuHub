@extends('layouts.app')

@section('title', __('admin.overview'))

@section('content')
<div class="space-y-8">
    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-50 flex flex-col gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <span class="material-symbols-outlined">group</span>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('admin.total_students') }}</p>
                <h3 class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['total_students']) }}</h3>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-50 flex flex-col gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <span class="material-symbols-outlined">grade</span>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('admin.average_grade') }}</p>
                <h3 class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['average_grade'], 2) }} / 20</h3>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-50 flex flex-col gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <span class="material-symbols-outlined">cloud_upload</span>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('admin.pending_imports') }}</p>
                <h3 class="text-2xl font-extrabold text-slate-900">{{ $stats['pending_imports'] }}</h3>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-50 flex flex-col gap-4">
            <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                <span class="material-symbols-outlined">verified</span>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('admin.published_results') }}</p>
                <h3 class="text-2xl font-extrabold text-slate-900">{{ $stats['published_results'] }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Import Zone -->
        <div class="lg:col-span-1 bg-white p-8 rounded-3xl shadow-sm border border-slate-50">
            <div class="mb-6">
                <h3 class="font-headline text-lg font-bold text-slate-900">{{ __('admin.update_registry') }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ __('admin.import_instruction') }}</p>
            </div>

            <form action="{{ route('admin.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div class="space-y-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('admin.session_name') }}</label>
                        <input type="text" name="session_name" placeholder="{{ __('admin.session_name_placeholder') }}" class="w-full bg-slate-50 border-none rounded-xl py-3 px-4 text-sm focus:ring-2 focus:ring-primary/20 outline-none" required>
                    </div>
                    
                    <div class="relative group">
                        <input type="file" name="excel_file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required>
                        <div class="border-2 border-dashed border-slate-100 rounded-2xl p-8 flex flex-col items-center justify-center gap-3 group-hover:border-primary/30 group-hover:bg-primary/5 transition-all">
                            <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:text-primary group-hover:bg-white transition-all">
                                <span class="material-symbols-outlined">upload_file</span>
                            </div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ __('admin.excel_drag_drop') }}</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary-container text-white font-headline font-bold py-4 rounded-xl shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">add</span>
                    {{ __('admin.import_button') }}
                </button>
            </form>
        </div>

        <!-- Recent Activity -->
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-50 overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                <div>
                    <h3 class="font-headline text-lg font-bold text-slate-900">{{ __('admin.recent_activity') }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ __('admin.real_time_status') }}</p>
                </div>
                <button class="text-[10px] font-bold text-primary uppercase tracking-widest flex items-center gap-1 hover:underline">
                    {{ __('admin.view_registry') }} <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                            <th class="px-8 py-4">{{ __('admin.student') }}</th>
                            <th class="px-8 py-4">{{ __('admin.course') }}</th>
                            <th class="px-8 py-4">{{ __('admin.grade') }}</th>
                            <th class="px-8 py-4">{{ __('admin.status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentNotes as $note)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500">
                                            {{ strtoupper(substr($note->user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">{{ $note->user->name }}</p>
                                            <p class="text-[10px] text-slate-400 font-semibold">{{ $note->user->identifiant }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-xs font-bold text-slate-600">{{ $note->matiere->nom }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-sm font-extrabold {{ $note->valeur >= 10 ? 'text-primary' : 'text-red-500' }}">
                                        {{ number_format($note->valeur, 2) }}
                                    </span>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $note->statut == 'validated' ? 'bg-green-50 text-green-600' : 'bg-amber-50 text-amber-600' }}">
                                        {{ $note->statut }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-12 text-center text-slate-400 text-sm italic">
                                    {{ __('admin.no_records') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

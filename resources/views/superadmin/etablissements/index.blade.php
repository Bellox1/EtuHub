@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ __('superadmin.title') }}</h1>
            <p class="text-gray-500">{{ __('superadmin.subtitle') }}</p>
        </div>
        <a href="{{ route('superadmin.etablissements.create') }}" class="px-6 py-3 bg-indigo-600 text-white rounded-xl shadow-lg hover:bg-indigo-700 transition-all font-semibold">
            {{ __('superadmin.new') }}
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($etablissements as $etab)
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-xl transition-all group">
            <div class="flex items-center space-x-4 mb-6">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-inner" style="background: linear-gradient(135deg, {{ $etab->couleur_primaire }}, {{ $etab->couleur_secondaire }})">
                    {{ substr($etab->nom, 0, 1) }}
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $etab->nom }}</h3>
                    <p class="text-sm text-gray-500">{{ __('superadmin.users_count', ['count' => $etab->users_count]) }}</p>
                </div>
            </div>

            <div class="space-y-3 pt-4 border-t border-gray-50">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">{{ __('superadmin.unique_id') }}</span>
                    <span class="font-mono font-medium text-gray-900">#ETAB-{{ str_pad($etab->id, 3, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex space-x-2 pt-4">
                    <button class="flex-1 py-2 bg-gray-50 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-100 transition-colors">
                        {{ __('superadmin.edit') }}
                    </button>
                    <button class="px-4 py-2 bg-red-50 text-red-600 rounded-lg text-sm font-medium hover:bg-red-100 transition-colors">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

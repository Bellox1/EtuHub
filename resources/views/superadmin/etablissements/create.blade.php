@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">{{ __('Ajouter un Établissement') }}</h1>
        <p class="text-gray-500">{{ __('Créez une nouvelle institution et son compte administrateur dédié.') }}</p>
    </div>

    <form action="{{ route('superadmin.etablissements.store') }}" method="POST" class="space-y-8">
        @csrf
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mr-3 text-sm">1</span>
                {{ __('Informations Institutionnelles') }}
            </h2>
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Nom de l\'Établissement') }}</label>
                    <input type="text" name="nom" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" placeholder="ex: Université de Technologie">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mr-3 text-sm">2</span>
                {{ __('Compte Administrateur Principal') }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Nom complet') }}</label>
                    <input type="text" name="admin_name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" placeholder="ex: Jean Dupont">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('E-mail professionnel') }}</label>
                    <input type="email" name="admin_email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" placeholder="ex: admin@univ-tech.edu">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Identifiant de Connexion') }}</label>
                    <input type="text" name="admin_identifiant" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" placeholder="ex: ADM-UNIV-01">
                </div>
            </div>
            <p class="mt-4 text-sm text-gray-500">
                <i class="fas fa-info-circle mr-1"></i> {{ __('Le mot de passe par défaut sera "password". L\'administrateur devra le changer à sa première connexion.') }}
            </p>
        </div>

        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('superadmin.etablissements.index') }}" class="px-6 py-3 text-gray-600 font-semibold hover:text-gray-900 transition-colors">
                {{ __('Annuler') }}
            </a>
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white rounded-xl shadow-lg hover:bg-indigo-700 transition-all font-bold">
                {{ __('Finaliser la Création') }}
            </button>
        </div>
    </form>
</div>
@endsection

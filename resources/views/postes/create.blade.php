<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('postes.index') }}" class="text-gray-600 hover:text-gray-900 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                        ➕ Créer un Poste Budgétaire
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Ajout d’un nouveau poste</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Erreurs --}}
            @if($errors->any())
                <div class="mb-6 bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-md animate-fade-in">
                    <h3 class="text-red-800 font-semibold mb-2">Erreurs de validation</h3>
                    <ul class="list-disc list-inside text-red-700 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Carte --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b">
                    <h3 class="text-lg font-bold text-blue-800">
                        Informations du Poste
                    </h3>
                </div>

                <form action="{{ route('postes.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    {{-- Code --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Code</label>
                        <input type="text"
                               name="code"
                               value="{{ old('code') }}"
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500
                               @error('code') border-red-500 @enderror"
                               placeholder="Ex : D001, R001"
                               required>
                        <p class="text-xs text-gray-500 mt-1">Identifiant unique du poste</p>
                    </div>

                    {{-- Libellé --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Libellé</label>
                        <input type="text"
                               name="libelle"
                               value="{{ old('libelle') }}"
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500
                               @error('libelle') border-red-500 @enderror"
                               placeholder="Ex : Salaire, Loyer, Dîmes"
                               required>
                    </div>

                    {{-- Type --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Type</label>
                        <select name="type"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                required>
                            <option value="">-- Choisir --</option>
                            <option value="depense" {{ old('type') == 'depense' ? 'selected' : '' }}>
                                🔻 Dépense
                            </option>
                            <option value="recette" {{ old('type') == 'recette' ? 'selected' : '' }}>
                                🔺 Recette
                            </option>
                        </select>
                    </div>

                    {{-- Actions --}}
                    <div class="flex justify-between pt-4 border-t">
                        <a href="{{ route('postes.index') }}"
                           class="px-6 py-3 border rounded-lg text-gray-700 hover:bg-gray-50">
                            Annuler
                        </a>

                        <button type="submit"
                                class="px-8 py-3 bg-gradient-to-r from-green-500 to-green-600
                                text-white font-bold rounded-lg hover:shadow-lg transition">
                            Enregistrer
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.5s ease-out;
        }
    </style>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('trimestres.recettes.index') }}" class="text-gray-600 hover:text-gray-900 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                        💰 Créer un Trimestre de Recettes
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Sélectionnez la période pour démarrer la saisie</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Formulaire --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden animate-fade-in">
                <div class="bg-gradient-to-r from-emerald-50 to-green-50 px-6 py-4 border-b border-emerald-200">
                    <h3 class="text-lg font-bold text-emerald-800 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Sélection de la Période
                    </h3>
                </div>

                <form action="{{ route('trimestres.recettes.store') }}" method="POST" class="p-8 space-y-6">
                    @csrf

                    {{-- Trimestre --}}
                    <div class="animate-slide-in" style="animation-delay: 0.1s;">
                        <label for="trimestre" class="block text-sm font-bold text-gray-700 mb-3">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Trimestre
                            </span>
                        </label>
                        <select name="trimestre" 
                                id="trimestre"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-150 text-sm @error('trimestre') border-red-500 @enderror" 
                                required>
                            <option value="">-- Choisir un trimestre --</option>
                            <option value="1">📆 Trimestre 1 (Janvier - Mars)</option>
                            <option value="2">📆 Trimestre 2 (Avril - Juin)</option>
                            <option value="3">📆 Trimestre 3 (Juillet - Septembre)</option>
                            <option value="4">📆 Trimestre 4 (Octobre - Décembre)</option>
                        </select>
                        @error('trimestre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Année --}}
                    <div class="animate-slide-in" style="animation-delay: 0.2s;">
                        <label for="annee" class="block text-sm font-bold text-gray-700 mb-3">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Année
                            </span>
                        </label>
                        <select name="annee" 
                                id="annee"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition duration-150 text-sm @error('annee') border-red-500 @enderror" 
                                required>
                            <option value="">-- Choisir une année --</option>
                            @for($i = date('Y'); $i >= 2020; $i--)
                                <option value="{{ $i }}">🗓️ {{ $i }}</option>
                            @endfor
                        </select>
                        @error('annee')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Aperçu de la sélection --}}
                    <div id="preview" class="hidden animate-fade-in bg-gradient-to-r from-emerald-50 to-green-50 border-l-4 border-emerald-500 p-4 rounded-r-lg">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-emerald-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="text-sm text-emerald-700">
                                <p class="font-semibold mb-1">📋 Période sélectionnée :</p>
                                <p id="preview-text" class="font-medium"></p>
                            </div>
                        </div>
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 animate-slide-in" style="animation-delay: 0.3s;">
                        <a href="{{ route('trimestres.recettes.index') }}" 
                           class="inline-flex items-center px-6 py-3 border-2 border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200 transition duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Annuler
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-emerald-500 to-green-600 border border-transparent rounded-lg text-sm font-bold text-white hover:from-emerald-600 hover:to-green-700 focus:outline-none focus:ring-4 focus:ring-emerald-200 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                            Continuer
                        </button>
                    </div>

                </form>
            </div>

            {{-- Info supplémentaire --}}
            <div class="mt-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 p-4 rounded-r-lg shadow-sm animate-fade-in" style="animation-delay: 0.4s;">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="text-sm text-blue-700">
                        <p class="font-semibold mb-1">💡 Information</p>
                        <p>Après avoir sélectionné le trimestre et l'année, vous pourrez saisir les recettes mois par mois pour cette période.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Aperçu de la sélection
        const trimestreSelect = document.getElementById('trimestre');
        const anneeSelect = document.getElementById('annee');
        const preview = document.getElementById('preview');
        const previewText = document.getElementById('preview-text');

        const trimestreLabels = {
            '1': 'Trimestre 1 (Janvier - Mars)',
            '2': 'Trimestre 2 (Avril - Juin)',
            '3': 'Trimestre 3 (Juillet - Septembre)',
            '4': 'Trimestre 4 (Octobre - Décembre)'
        };

        function updatePreview() {
            const trimestre = trimestreSelect.value;
            const annee = anneeSelect.value;

            if (trimestre && annee) {
                previewText.textContent = `${trimestreLabels[trimestre]} - ${annee}`;
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        }

        trimestreSelect.addEventListener('change', updatePreview);
        anneeSelect.addEventListener('change', updatePreview);
    </script>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fade-in 0.5s ease-out;
        }

        @keyframes slide-in {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-slide-in {
            animation: slide-in 0.6s ease-out;
            animation-fill-mode: both;
        }
    </style>
</x-app-layout>
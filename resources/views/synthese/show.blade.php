<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('synthese.index') }}" class="text-gray-600 hover:text-gray-900 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                        📊 Synthèse Financière Annuelle
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Année {{ $annee }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
        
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

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Tableau de bord des totaux --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 animate-fade-in">
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium uppercase">Total Recettes</p>
                            <p class="text-3xl font-bold mt-2">{{ number_format($totalRecettes, 0, ',', ' ') }}</p>
                            <p class="text-green-100 text-xs mt-1">FCFA</p>
                        </div>
                        <div class="bg-green-400 bg-opacity-30 rounded-full p-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-100 text-sm font-medium uppercase">Total Dépenses</p>
                            <p class="text-3xl font-bold mt-2">{{ number_format($totalDepenses, 0, ',', ' ') }}</p>
                            <p class="text-red-100 text-xs mt-1">FCFA</p>
                        </div>
                        <div class="bg-red-400 bg-opacity-30 rounded-full p-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-{{ $solde >= 0 ? 'blue-500' : 'orange-500' }} to-{{ $solde >= 0 ? 'indigo-600' : 'red-600' }} rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-{{ $solde >= 0 ? 'blue' : 'orange' }}-100 text-sm font-medium uppercase">Solde Annuel</p>
                            <p class="text-3xl font-bold mt-2">{{ number_format($solde, 0, ',', ' ') }}</p>
                            <p class="text-{{ $solde >= 0 ? 'blue' : 'orange' }}-100 text-xs mt-1">FCFA</p>
                        </div>
                        <div class="bg-{{ $solde >= 0 ? 'blue' : 'orange' }}-400 bg-opacity-30 rounded-full p-4">
                            @if($solde >= 0)
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @else
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableaux détaillés --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                
                {{-- SYNTHÈSE DES RECETTES --}}
                <div class="bg-white rounded-xl shadow-lg overflow-hidden animate-slide-in" style="animation-delay: 0.1s;">
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-green-200">
                        <h3 class="text-lg font-bold text-green-800 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            SYNTHÈSE DES RECETTES
                        </h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase w-1/5">Code</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase w-2/5">Libellé</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase w-2/5">Total Annuel</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($syntheseRecettes as $recette)
                                <tr class="hover:bg-green-50 transition duration-150">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded bg-green-100 text-green-800 text-xs font-bold">
                                            {{ $recette->posteBudgetaire->code }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-sm text-gray-900 font-medium">{{ $recette->posteBudgetaire->libelle }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                        {{ number_format($recette->total, 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-gray-500 text-sm">
                                        Aucune recette enregistrée
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-green-50">
                                <tr>
                                    <td colspan="2" class="px-4 py-3 text-sm font-bold text-green-900">TOTAL RECETTES</td>
                                    <td class="px-4 py-3 text-right text-sm font-bold text-green-900">
                                        {{ number_format($totalRecettes, 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- SYNTHÈSE DES DÉPENSES --}}
                <div class="bg-white rounded-xl shadow-lg overflow-hidden animate-slide-in" style="animation-delay: 0.2s;">
                    <div class="bg-gradient-to-r from-red-50 to-pink-50 px-6 py-4 border-b border-red-200">
                        <h3 class="text-lg font-bold text-red-800 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            SYNTHÈSE DES DÉPENSES
                        </h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase w-1/5">Code</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase w-2/5">Libellé</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase w-2/5">Total Annuel</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($syntheseDepenses as $depense)
                                <tr class="hover:bg-red-50 transition duration-150">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded bg-red-100 text-red-800 text-xs font-bold">
                                            {{ $depense->posteBudgetaire->code }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-sm text-gray-900 font-medium">{{ $depense->posteBudgetaire->libelle }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                        {{ number_format($depense->total, 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-gray-500 text-sm">
                                        Aucune dépense enregistrée
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-red-50">
                                <tr>
                                    <td colspan="2" class="px-4 py-3 text-sm font-bold text-red-900">TOTAL DÉPENSES</td>
                                    <td class="px-4 py-3 text-right text-sm font-bold text-red-900">
                                        {{ number_format($totalDepenses, 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>

            {{-- Encadré Solde Final --}}
            <div class="mb-8 animate-fade-in" style="animation-delay: 0.3s;">
                <div class="bg-gradient-to-r from-{{ $solde >= 0 ? 'green' : 'red' }}-50 to-{{ $solde >= 0 ? 'emerald' : 'pink' }}-50 border-l-4 border-{{ $solde >= 0 ? 'green' : 'red' }}-500 p-6 rounded-r-lg shadow-lg">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            @if($solde >= 0)
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @else
                            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @endif
                        </div>
                        <div class="ml-6 flex-1">
                            <h4 class="text-2xl font-bold text-{{ $solde >= 0 ? 'green' : 'red' }}-800">
                                RÉSUMÉ GLOBAL {{ $annee }}
                            </h4>
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600 font-medium">Total Recettes</p>
                                    <p class="text-xl font-bold text-green-700">{{ number_format($totalRecettes, 0, ',', ' ') }} FCFA</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 font-medium">Total Dépenses</p>
                                    <p class="text-xl font-bold text-red-700">{{ number_format($totalDepenses, 0, ',', ' ') }} FCFA</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 font-medium">Solde Annuel</p>
                                    <p class="text-xl font-bold text-{{ $solde >= 0 ? 'green' : 'red' }}-700">{{ number_format($solde, 0, ',', ' ') }} FCFA</p>
                                </div>
                            </div>
                            <p class="text-sm text-{{ $solde >= 0 ? 'green' : 'red' }}-600 mt-3">
                                {{ $solde >= 0 ? '✅ Situation financière positive pour l\'année ' . $annee : '⚠️ Attention : déficit constaté pour l\'année ' . $annee }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Boutons d'action --}}
            <div class="no-print flex items-center justify-center space-x-4 bg-white rounded-xl shadow-lg p-6 animate-fade-in" style="animation-delay: 0.4s;">
                <button onclick="window.print()" 
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 border border-transparent rounded-lg text-sm font-bold text-white hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Imprimer
                </button>
                
                <a href="{{ route('synthese.index') }}" 
                   class="inline-flex items-center px-6 py-3 border-2 border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200 transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Retour
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
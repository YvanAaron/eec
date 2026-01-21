<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('bilans.index') }}" class="text-gray-600 hover:text-gray-900 transition duration-150 no-print">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                        📊 Bilan de {{ DateTime::createFromFormat('!m', $bilan->mois)->format('F') }} {{ $bilan->annee }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Rapport financier détaillé</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 no-print">
                <a href="{{ route('bilans.edit', $bilan) }}" 
                   class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-lg transition duration-150 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Modifier
                </a>
                <button onclick="window.print()" 
                        class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold rounded-lg transition duration-150 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Imprimer
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- En-tête du rapport --}}
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl shadow-2xl p-8 mb-8 text-white print:bg-white print:text-gray-900 print:border-4 print:border-gray-900">
                <div class="text-center">
                    <h1 class="text-4xl font-bold mb-2">EEC Mont des Oliviers</h1>
                    <p class="text-xl opacity-90">Ngaoundéré, Cameroun</p>
                    <div class="mt-6 inline-block bg-white bg-opacity-20 backdrop-blur-sm rounded-xl px-8 py-4 print:bg-gray-100">
                        <p class="text-sm font-medium opacity-90 print:text-gray-700">BILAN FINANCIER MENSUEL</p>
                        <h2 class="text-3xl font-bold mt-1">
                            {{ DateTime::createFromFormat('!m', $bilan->mois)->format('F') }} {{ $bilan->annee }}
                        </h2>
                    </div>
                </div>
            </div>

            {{-- Statistiques principales --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 no-print">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium uppercase">Recettes</p>
                            <p class="text-3xl font-bold text-green-600 mt-2">{{ number_format($bilan->totalRecettes(), 0, ',', ' ') }}</p>
                            <p class="text-xs text-gray-500 mt-1">FCFA</p>
                        </div>
                        <div class="bg-green-100 rounded-full p-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium uppercase">Dépenses</p>
                            <p class="text-3xl font-bold text-red-600 mt-2">{{ number_format($bilan->totalDepenses(), 0, ',', ' ') }}</p>
                            <p class="text-xs text-gray-500 mt-1">FCFA</p>
                        </div>
                        <div class="bg-red-100 rounded-full p-4">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-{{ $bilan->solde() >= 0 ? 'blue' : 'orange' }}-500 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium uppercase">Solde</p>
                            <p class="text-3xl font-bold text-{{ $bilan->solde() >= 0 ? 'blue' : 'orange' }}-600 mt-2">
                                {{ number_format(abs($bilan->solde()), 0, ',', ' ') }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">FCFA</p>
                        </div>
                        <div class="bg-{{ $bilan->solde() >= 0 ? 'blue' : 'orange' }}-100 rounded-full p-4">
                            <svg class="w-8 h-8 text-{{ $bilan->solde() >= 0 ? 'blue' : 'orange' }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium uppercase">Taux d'épargne</p>
                            <p class="text-3xl font-bold text-purple-600 mt-2">
                                {{ $bilan->totalRecettes() > 0 ? number_format(($bilan->solde() / $bilan->totalRecettes()) * 100, 1) : '0' }}%
                            </p>
                            <p class="text-xs text-gray-500 mt-1">du budget</p>
                        </div>
                        <div class="bg-purple-100 rounded-full p-4">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                {{-- RECETTES DÉTAILLÉES --}}
                <div class="bg-white rounded-xl shadow-xl overflow-hidden print:shadow-none print:border-2 print:border-gray-300">
                    <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4 print:bg-green-100">
                        <h3 class="text-xl font-bold text-white flex items-center print:text-green-900">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            RECETTES
                        </h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 print:bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Code</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Libellé</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Montant</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($bilan->recettes()->get() as $ligne)
                                <tr class="hover:bg-green-50 print:hover:bg-white">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded bg-green-100 text-green-800 text-xs font-bold print:border print:border-green-800">
                                            {{ $ligne->posteBudgetaire->code }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-sm text-gray-900 font-medium">{{ $ligne->posteBudgetaire->libelle }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-sm text-gray-600">{{ $ligne->date->format('d/m/Y') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-sm font-bold text-green-700">{{ number_format($ligne->montant, 0, ',', ' ') }}</span>
                                        <span class="text-xs text-gray-500 ml-1">FCFA</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                        Aucune recette enregistrée
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-green-50 print:bg-green-100">
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-sm font-bold text-green-900 uppercase">TOTAL RECETTES</td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-lg font-bold text-green-900">{{ number_format($bilan->totalRecettes(), 0, ',', ' ') }}</span>
                                        <span class="text-sm text-green-700 ml-1">FCFA</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- DÉPENSES DÉTAILLÉES --}}
                <div class="bg-white rounded-xl shadow-xl overflow-hidden print:shadow-none print:border-2 print:border-gray-300">
                    <div class="bg-gradient-to-r from-red-500 to-pink-600 px-6 py-4 print:bg-red-100">
                        <h3 class="text-xl font-bold text-white flex items-center print:text-red-900">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            DÉPENSES
                        </h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 print:bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Code</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Libellé</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Montant</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($bilan->depenses()->get() as $ligne)
                                <tr class="hover:bg-red-50 print:hover:bg-white">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded bg-red-100 text-red-800 text-xs font-bold print:border print:border-red-800">
                                            {{ $ligne->posteBudgetaire->code }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-sm text-gray-900 font-medium">{{ $ligne->posteBudgetaire->libelle }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-sm text-gray-600">{{ $ligne->date->format('d/m/Y') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-sm font-bold text-red-700">{{ number_format($ligne->montant, 0, ',', ' ') }}</span>
                                        <span class="text-xs text-gray-500 ml-1">FCFA</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                        Aucune dépense enregistrée
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-red-50 print:bg-red-100">
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-sm font-bold text-red-900 uppercase">TOTAL DÉPENSES</td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="text-lg font-bold text-red-900">{{ number_format($bilan->totalDepenses(), 0, ',', ' ') }}</span>
                                        <span class="text-sm text-red-700 ml-1">FCFA</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>

            {{-- Bilan Final --}}
            <div class="mt-8 bg-gradient-to-r from-{{ $bilan->solde() >= 0 ? 'blue' : 'orange' }}-500 to-{{ $bilan->solde() >= 0 ? 'indigo' : 'red' }}-600 rounded-2xl shadow-2xl p-8 text-white print:bg-white print:text-gray-900 print:border-4 print:border-{{ $bilan->solde() >= 0 ? 'blue' : 'orange' }}-500">
                <div class="text-center">
                    <p class="text-xl font-medium opacity-90 mb-2 print:text-gray-700 print:opacity-100">SOLDE FINAL</p>
                    <p class="text-5xl font-bold mb-2 print:text-{{ $bilan->solde() >= 0 ? 'blue' : 'orange' }}-700">
                        {{ number_format(abs($bilan->solde()), 0, ',', ' ') }} FCFA
                    </p>
                    <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 backdrop-blur-sm rounded-full print:bg-{{ $bilan->solde() >= 0 ? 'blue' : 'orange' }}-100">
                        @if($bilan->solde() >= 0)
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="font-medium print:text-blue-900">Excédent budgétaire</span>
                        @else
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="font-medium print:text-orange-900">Déficit budgétaire</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Footer pour impression --}}
            <div class="hidden print:block mt-8 pt-6 border-t-2 border-gray-300">
                <div class="flex justify-between text-sm text-gray-600">
                    <div>
                        <p class="font-bold">EEC Mont des Oliviers</p>
                        <p>Ngaoundéré, Cameroun</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold">Date d'impression</p>
                        <p>{{ now()->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        @media print {
            body {
                background: white;
            }
            .no-print {
                display: none !important;
            }
            .print\:bg-white {
                background-color: white !important;
            }
            .print\:text-gray-900 {
                color: #111827 !important;
            }
            .print\:border-4 {
                border-width: 4px !important;
            }
            .print\:border-gray-900 {
                border-color: #111827 !important;
            }
            .print\:bg-gray-100 {
                background-color: #f3f4f6 !important;
            }
            .print\:border {
                border-width: 1px !important;
            }
            .print\:shadow-none {
                box-shadow: none !important;
            }
            .print\:border-2 {
                border-width: 2px !important;
            }
            .print\:border-gray-300 {
                border-color: #d1d5db !important;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</x-app-layout>
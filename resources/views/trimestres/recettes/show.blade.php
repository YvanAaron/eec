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
                        💰 Gestion Trimestrielle des Recettes
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Trimestre {{ $trimestre }} - {{ $annee }} ({{ implode(', ', $mois) }})</p>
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
        }
    </style>

    <div class="py-8">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">

            @php
                $totalPrev = 0; $totalM1 = 0; $totalM2 = 0; $totalM3 = 0;
                foreach($recettes as $rec) {
                    $totalPrev += $rec->prevision;
                    $totalM1 += $rec->mois_1;
                    $totalM2 += $rec->mois_2;
                    $totalM3 += $rec->mois_3;
                }
                $totalRealise = $totalM1 + $totalM2 + $totalM3;
                $pourcentageGlobal = $totalPrev > 0 ? ($totalRealise / $totalPrev) * 100 : 0;
            @endphp

            {{-- Cartes récapitulatives --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 animate-fade-in">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium uppercase">Prévision</p>
                            <p class="text-2xl font-bold mt-2">{{ number_format($totalPrev, 0, ',', ' ') }}</p>
                            <p class="text-blue-100 text-xs mt-1">FCFA</p>
                        </div>
                        <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-emerald-100 text-sm font-medium uppercase">Total Réalisé</p>
                            <p class="text-2xl font-bold mt-2">{{ number_format($totalRealise, 0, ',', ' ') }}</p>
                            <p class="text-emerald-100 text-xs mt-1">FCFA</p>
                        </div>
                        <div class="bg-emerald-400 bg-opacity-30 rounded-full p-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-{{ $totalRealise >= $totalPrev ? 'green' : 'orange' }}-500 to-{{ $totalRealise >= $totalPrev ? 'emerald' : 'red' }}-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-{{ $totalRealise >= $totalPrev ? 'green' : 'orange' }}-100 text-sm font-medium uppercase">Écart</p>
                            <p class="text-2xl font-bold mt-2">{{ number_format($totalRealise - $totalPrev, 0, ',', ' ') }}</p>
                            <p class="text-{{ $totalRealise >= $totalPrev ? 'green' : 'orange' }}-100 text-xs mt-1">FCFA</p>
                        </div>
                        <div class="bg-{{ $totalRealise >= $totalPrev ? 'green' : 'orange' }}-400 bg-opacity-30 rounded-full p-3">
                            @if($totalRealise >= $totalPrev)
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-indigo-500 to-pink-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-indigo-100 text-sm font-medium uppercase">Taux Réalisation</p>
                            <p class="text-2xl font-bold mt-2">{{ number_format($pourcentageGlobal, 1) }}%</p>
                            <p class="text-indigo-100 text-xs mt-1">de l'objectif</p>
                        </div>
                        <div class="bg-indigo-400 bg-opacity-30 rounded-full p-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tableau détaillé --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8 animate-slide-in">
                <div class="bg-gradient-to-r from-emerald-50 to-green-50 px-6 py-4 border-b border-emerald-200">
                    <h3 class="text-lg font-bold text-emerald-800 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Détail des Recettes
                    </h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Code</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase">Nom</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-gray-700 uppercase">Prévision</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-emerald-700 uppercase">{{ $mois[0] }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-emerald-700 uppercase">{{ $mois[1] }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-emerald-700 uppercase">{{ $mois[2] }}</th>
                                <th class="px-4 py-3 text-right text-xs font-bold text-green-700 uppercase">Total Réalisé</th>
                                <th class="px-4 py-3 text-center text-xs font-bold text-blue-700 uppercase">%</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recettes as $rec)
                            <tr class="hover:bg-emerald-50 transition duration-150">
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2 py-1 rounded bg-emerald-100 text-emerald-800 text-xs font-bold">
                                        {{ $rec->code }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm text-gray-900 font-medium">{{ $rec->nom }}</span>
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                    {{ number_format($rec->prevision, 0, ',', ' ') }}
                                </td>
                                <td class="px-4 py-3 text-right text-sm text-emerald-900 font-medium bg-emerald-50">
                                    {{ number_format($rec->mois_1, 0, ',', ' ') }}
                                </td>
                                <td class="px-4 py-3 text-right text-sm text-emerald-900 font-medium bg-emerald-50">
                                    {{ number_format($rec->mois_2, 0, ',', ' ') }}
                                </td>
                                <td class="px-4 py-3 text-right text-sm text-emerald-900 font-medium bg-emerald-50">
                                    {{ number_format($rec->mois_3, 0, ',', ' ') }}
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-bold text-green-700">
                                    {{ number_format($rec->totalRealise(), 0, ',', ' ') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold
                                        @if($rec->pourcentage() >= 100) bg-green-100 text-green-800
                                        @elseif($rec->pourcentage() >= 80) bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ number_format($rec->pourcentage(), 1) }}%
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gradient-to-r from-emerald-100 to-green-100">
                            <tr>
                                <td colspan="2" class="px-4 py-4 text-sm font-bold text-emerald-900">TOTAUX</td>
                                <td class="px-4 py-4 text-right text-sm font-bold text-emerald-900">{{ number_format($totalPrev, 0, ',', ' ') }}</td>
                                <td class="px-4 py-4 text-right text-sm font-bold text-emerald-900">{{ number_format($totalM1, 0, ',', ' ') }}</td>
                                <td class="px-4 py-4 text-right text-sm font-bold text-emerald-900">{{ number_format($totalM2, 0, ',', ' ') }}</td>
                                <td class="px-4 py-4 text-right text-sm font-bold text-emerald-900">{{ number_format($totalM3, 0, ',', ' ') }}</td>
                                <td class="px-4 py-4 text-right text-sm font-bold text-green-900">{{ number_format($totalRealise, 0, ',', ' ') }}</td>
                                <td class="px-4 py-4 text-center text-sm font-bold text-blue-900">{{ number_format($pourcentageGlobal, 1) }}%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Boutons d'action --}}
            <div class="no-print flex items-center justify-center space-x-4 bg-white rounded-xl shadow-lg p-6 animate-fade-in">
                <button onclick="window.print()" 
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 border border-transparent rounded-lg text-sm font-bold text-white hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Imprimer
                </button>
                
                <a href="{{ route('trimestres.recettes.edit', [$trimestre, $annee]) }}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 border border-transparent rounded-lg text-sm font-bold text-white hover:from-amber-600 hover:to-orange-600 focus:outline-none focus:ring-4 focus:ring-amber-200 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Modifier
                </a>
                
                <a href="{{ route('trimestres.recettes.index') }}" 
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
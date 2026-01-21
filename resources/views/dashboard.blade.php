<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }} - Année {{ $anneeActuelle }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- Total Postes -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-500">Postes Budgétaires</h4>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_postes'] }}</p>
                                <p class="text-xs text-green-600">{{ $stats['postes_actifs'] }} actifs</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bilans Année -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-500">Bilans {{ $anneeActuelle }}</h4>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['bilans_annee'] }}/12</p>
                                <p class="text-xs text-gray-600">mois créés</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Travaux -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-500">Gestion Travaux</h4>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['annees_travaux'] }}</p>
                                <p class="text-xs text-gray-600">années</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Solde Mois Actuel -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-{{ $bilanStats && $bilanStats['solde'] >= 0 ? 'green' : 'red' }}-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-500">Solde Mois Actuel</h4>
                                @if($bilanStats)
                                    <p class="text-2xl font-semibold text-{{ $bilanStats['solde'] >= 0 ? 'green' : 'red' }}-600">
                                        {{ number_format($bilanStats['solde'], 0, ',', ' ') }}
                                    </p>
                                    <p class="text-xs text-gray-600">FCFA</p>
                                @else
                                    <p class="text-sm text-gray-500">Aucun bilan</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bilan du Mois Actuel -->
            @if($bilanStats)
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        Bilan du Mois Actuel ({{ \DateTime::createFromFormat('!m', $moisActuel)->format('F') }} {{ $anneeActuelle }})
                    </h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-gray-600">Recettes</p>
                            <p class="text-2xl font-bold text-green-600">{{ number_format($bilanStats['recettes'], 0, ',', ' ') }}</p>
                            <p class="text-xs text-gray-500">FCFA</p>
                        </div>
                        <div class="text-center p-4 bg-red-50 rounded-lg">
                            <p class="text-sm text-gray-600">Dépenses</p>
                            <p class="text-2xl font-bold text-red-600">{{ number_format($bilanStats['depenses'], 0, ',', ' ') }}</p>
                            <p class="text-xs text-gray-500">FCFA</p>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-gray-600">Solde</p>
                            <p class="text-2xl font-bold text-{{ $bilanStats['solde'] >= 0 ? 'green' : 'red' }}-600">
                                {{ number_format($bilanStats['solde'], 0, ',', ' ') }}
                            </p>
                            <p class="text-xs text-gray-500">FCFA</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Travaux Année Actuelle -->
            @if($travauxStats)
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Travaux {{ $anneeActuelle }}</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-gray-600">Entrées</p>
                            <p class="text-2xl font-bold text-green-600">{{ number_format($travauxStats['entrees'], 0, ',', ' ') }}</p>
                            <p class="text-xs text-gray-500">FCFA</p>
                        </div>
                        <div class="text-center p-4 bg-red-50 rounded-lg">
                            <p class="text-sm text-gray-600">Sorties</p>
                            <p class="text-2xl font-bold text-red-600">{{ number_format($travauxStats['sorties'], 0, ',', ' ') }}</p>
                            <p class="text-xs text-gray-500">FCFA</p>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-gray-600">Solde</p>
                            <p class="text-2xl font-bold text-{{ $travauxStats['solde'] >= 0 ? 'green' : 'red' }}-600">
                                {{ number_format($travauxStats['solde'], 0, ',', ' ') }}
                            </p>
                            <p class="text-xs text-gray-500">FCFA</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Graphique Évolution -->
            @if(count($evolutionMois) > 0)
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Évolution sur 6 mois</h3>
                    <canvas id="evolutionChart" height="80"></canvas>
                </div>
            </div>
            @endif

            <!-- Top 5 Dépenses et Recettes -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Top Dépenses -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Top 5 Dépenses {{ $anneeActuelle }}</h3>
                        <div class="space-y-3">
                            @forelse($topDepenses as $dep)
                            <div class="flex justify-between items-center p-3 bg-red-50 rounded">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $dep->posteBudgetaire->libelle }}</p>
                                    <p class="text-xs text-gray-500">{{ $dep->posteBudgetaire->code }}</p>
                                </div>
                                <p class="text-lg font-bold text-red-600">{{ number_format($dep->total, 0, ',', ' ') }}</p>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center">Aucune donnée</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Top Recettes -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Top 5 Recettes {{ $anneeActuelle }}</h3>
                        <div class="space-y-3">
                            @forelse($topRecettes as $rec)
                            <div class="flex justify-between items-center p-3 bg-green-50 rounded">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $rec->posteBudgetaire->libelle }}</p>
                                    <p class="text-xs text-gray-500">{{ $rec->posteBudgetaire->code }}</p>
                                </div>
                                <p class="text-lg font-bold text-green-600">{{ number_format($rec->total, 0, ',', ' ') }}</p>
                            </div>
                            @empty
                            <p class="text-gray-500 text-center">Aucune donnée</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @if(count($evolutionMois) > 0)
    <script>
        const ctx = document.getElementById('evolutionChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($evolutionMois, 'nom')) !!},
                datasets: [
                    {
                        label: 'Recettes',
                        data: {!! json_encode(array_column($evolutionMois, 'recettes')) !!},
                        borderColor: 'rgb(34, 197, 94)',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.3
                    },
                    {
                        label: 'Dépenses',
                        data: {!! json_encode(array_column($evolutionMois, 'depenses')) !!},
                        borderColor: 'rgb(239, 68, 68)',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
    </script>
    @endif
</x-app-layout>
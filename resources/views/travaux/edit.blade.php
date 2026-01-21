<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('travaux.index') }}" class="text-gray-600 hover:text-gray-900 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                        🏗️ Gestion des Travaux - Année {{ $travaux->annee }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Gestion des entrées et sorties financières</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Message de succès --}}
            @if(session('success'))
                <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-md animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('travaux.update', $travaux) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Tableau de bord des totaux --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm font-medium uppercase">Total Entrées</p>
                                <p class="text-3xl font-bold mt-2" id="total-entrees-display">0</p>
                                <p class="text-green-100 text-xs mt-1">FCFA</p>
                            </div>
                            <div class="bg-green-400 bg-opacity-30 rounded-full p-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-red-100 text-sm font-medium uppercase">Total Sorties</p>
                                <p class="text-3xl font-bold mt-2" id="total-sorties-display">0</p>
                                <p class="text-red-100 text-xs mt-1">FCFA</p>
                            </div>
                            <div class="bg-red-400 bg-opacity-30 rounded-full p-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm font-medium uppercase">Solde</p>
                                <p class="text-3xl font-bold mt-2" id="solde-display">0</p>
                                <p class="text-blue-100 text-xs mt-1">FCFA</p>
                            </div>
                            <div class="bg-blue-400 bg-opacity-30 rounded-full p-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    
                    {{-- ENTRÉES --}}
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-green-200 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-green-800 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                ENTRÉES
                            </h3>
                            <button type="button" class="inline-flex items-center px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-lg transition duration-150 shadow-sm" onclick="ajouterLigne('entree')">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Ajouter
                            </button>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Libellé</th>
                                        <th class="px-3 py-3 text-right text-xs font-bold text-gray-700 uppercase">Montant</th>
                                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase w-12"></th>
                                    </tr>
                                </thead>
                                <tbody id="entrees-tbody" class="bg-white divide-y divide-gray-200">
                                    @foreach($travaux->entrees()->orderBy('date')->get() as $ligne)
                                    <tr class="hover:bg-green-50 transition duration-150">
                                        <td class="px-3 py-2">
                                            <input type="date" class="w-full px-2 py-1 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-green-500 focus:border-green-500 date-input" 
                                                   value="{{ $ligne->date->format('Y-m-d') }}" 
                                                   onchange="updateLigne(this, 'entree')">
                                        </td>
                                        <td class="px-3 py-2">
                                            <input type="text" class="w-full px-2 py-1 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-green-500 focus:border-green-500 libelle-input" 
                                                   value="{{ $ligne->libelle }}" 
                                                   onchange="updateLigne(this, 'entree')">
                                            <input type="hidden" name="lignes[]" value="entree|{{ $ligne->date->format('Y-m-d') }}|{{ $ligne->libelle }}|{{ $ligne->montant }}">
                                        </td>
                                        <td class="px-3 py-2">
                                            <input type="number" class="w-full px-2 py-1 border border-gray-300 rounded text-right text-xs font-semibold entree-input focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                                                   value="{{ $ligne->montant }}" min="0" step="0.01" 
                                                   onchange="updateLigne(this, 'entree')">
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <button type="button" class="inline-flex items-center justify-center w-7 h-7 bg-red-100 hover:bg-red-200 text-red-600 rounded transition duration-150" onclick="supprimerLigne(this)">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-green-50">
                                    <tr>
                                        <td colspan="2" class="px-3 py-3 text-xs font-bold text-green-900">TOTAL ENTRÉES</td>
                                        <td colspan="2" class="px-3 py-3 text-right text-xs font-bold text-green-900">
                                            <span id="total-entrees">0</span> FCFA
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- SORTIES --}}
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-red-50 to-pink-50 px-6 py-4 border-b border-red-200 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-red-800 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                SORTIES
                            </h3>
                            <button type="button" class="inline-flex items-center px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-lg transition duration-150 shadow-sm" onclick="ajouterLigne('sortie')">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Ajouter
                            </button>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase">Libellé</th>
                                        <th class="px-3 py-3 text-right text-xs font-bold text-gray-700 uppercase">Montant</th>
                                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase w-12"></th>
                                    </tr>
                                </thead>
                                <tbody id="sorties-tbody" class="bg-white divide-y divide-gray-200">
                                    @foreach($travaux->sorties()->orderBy('date')->get() as $ligne)
                                    <tr class="hover:bg-red-50 transition duration-150">
                                        <td class="px-3 py-2">
                                            <input type="date" class="w-full px-2 py-1 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-red-500 focus:border-red-500 date-input" 
                                                   value="{{ $ligne->date->format('Y-m-d') }}" 
                                                   onchange="updateLigne(this, 'sortie')">
                                        </td>
                                        <td class="px-3 py-2">
                                            <input type="text" class="w-full px-2 py-1 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-red-500 focus:border-red-500 libelle-input" 
                                                   value="{{ $ligne->libelle }}" 
                                                   onchange="updateLigne(this, 'sortie')">
                                            <input type="hidden" name="lignes[]" value="sortie|{{ $ligne->date->format('Y-m-d') }}|{{ $ligne->libelle }}|{{ $ligne->montant }}">
                                        </td>
                                        <td class="px-3 py-2">
                                            <input type="number" class="w-full px-2 py-1 border border-gray-300 rounded text-right text-xs font-semibold sortie-input focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                                   value="{{ $ligne->montant }}" min="0" step="0.01" 
                                                   onchange="updateLigne(this, 'sortie')">
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <button type="button" class="inline-flex items-center justify-center w-7 h-7 bg-red-100 hover:bg-red-200 text-red-600 rounded transition duration-150" onclick="supprimerLigne(this)">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-red-50">
                                    <tr>
                                        <td colspan="2" class="px-3 py-3 text-xs font-bold text-red-900">TOTAL SORTIES</td>
                                        <td colspan="2" class="px-3 py-3 text-right text-xs font-bold text-red-900">
                                            <span id="total-sorties">0</span> FCFA
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>

                {{-- Boutons d'action --}}
                <div class="mt-8 flex items-center justify-between space-x-4 bg-white rounded-xl shadow-lg p-6">
                    <a href="{{ route('travaux.index') }}" 
                       class="inline-flex items-center px-6 py-3 border-2 border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour
                    </a>
                    <button 
                        type="submit" 
                        class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-500 to-blue-600 border border-transparent rounded-lg text-sm font-bold text-white hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        Enregistrer les modifications
                    </button>
                </div>

            </form>

        </div>
    </div>

    <script>
        function ajouterLigne(type) {
            const tbody = document.getElementById(type + 's-tbody');
            const colorClass = type === 'entree' ? 'green' : 'red';
            
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-' + colorClass + '-50 transition duration-150';
            tr.innerHTML = `
                <td class="px-3 py-2">
                    <input type="date" class="w-full px-2 py-1 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-${colorClass}-500 focus:border-${colorClass}-500 date-input" value="${new Date().toISOString().split('T')[0]}" onchange="updateLigne(this, '${type}')">
                </td>
                <td class="px-3 py-2">
                    <input type="text" class="w-full px-2 py-1 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-${colorClass}-500 focus:border-${colorClass}-500 libelle-input" placeholder="Libellé" onchange="updateLigne(this, '${type}')">
                    <input type="hidden" name="lignes[]" value="">
                </td>
                <td class="px-3 py-2">
                    <input type="number" class="w-full px-2 py-1 border border-gray-300 rounded text-right text-xs font-semibold focus:ring-2 focus:ring-${colorClass}-500 focus:border-${colorClass}-500 ${type}-input" value="0" min="0" step="0.01" onchange="updateLigne(this, '${type}')">
                </td>
                <td class="px-3 py-2 text-center">
                    <button type="button" class="inline-flex items-center justify-center w-7 h-7 bg-red-100 hover:bg-red-200 text-red-600 rounded transition duration-150" onclick="supprimerLigne(this)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            calculerTotaux();
        }

        function updateLigne(input, type) {
            const tr = input.closest('tr');
            const date = tr.querySelector('.date-input')?.value || tr.querySelectorAll('input[type="date"]')[0].value;
            const libelle = tr.querySelector('.libelle-input')?.value || tr.querySelectorAll('input[type="text"]')[0].value;
            const montant = tr.querySelector(`.${type}-input`).value;
            
            const hidden = tr.querySelector('input[type="hidden"]');
            hidden.value = `${type}|${date}|${libelle}|${montant}`;
            
            calculerTotaux();
        }

        function supprimerLigne(btn) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette ligne ?')) {
                btn.closest('tr').remove();
                calculerTotaux();
            }
        }

        function calculerTotaux() {
            let totalEntrees = 0;
            let totalSorties = 0;

            document.querySelectorAll('.entree-input').forEach(input => {
                totalEntrees += parseFloat(input.value) || 0;
            });

            document.querySelectorAll('.sortie-input').forEach(input => {
                totalSorties += parseFloat(input.value) || 0;
            });

            const solde = totalEntrees - totalSorties;

            document.getElementById('total-entrees').textContent = totalEntrees.toLocaleString('fr-FR');
            document.getElementById('total-sorties').textContent = totalSorties.toLocaleString('fr-FR');
            
            document.getElementById('total-entrees-display').textContent = totalEntrees.toLocaleString('fr-FR');
            document.getElementById('total-sorties-display').textContent = totalSorties.toLocaleString('fr-FR');
            document.getElementById('solde-display').textContent = solde.toLocaleString('fr-FR');
        }

        document.addEventListener('DOMContentLoaded', function() {
            calculerTotaux();
        });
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
    </style>
</x-app-layout>
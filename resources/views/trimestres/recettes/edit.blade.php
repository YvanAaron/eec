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
                        💰 Recettes - Trimestre {{ $trimestre }} {{ $annee }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Mois : {{ implode(', ', $mois) }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('trimestres.recettes.update', [$trimestre, $annee]) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Bouton ajouter --}}
                <div class="mb-6 flex justify-end">
                    <button type="button" 
                            onclick="ajouterLigne()"
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-green-600 border border-transparent rounded-lg text-sm font-bold text-white hover:from-emerald-600 hover:to-green-700 focus:outline-none focus:ring-4 focus:ring-emerald-200 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter une ligne
                    </button>
                </div>

                {{-- Tableau principal --}}
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
                    <div class="bg-gradient-to-r from-emerald-50 to-green-50 px-6 py-4 border-b border-emerald-200">
                        <h3 class="text-lg font-bold text-emerald-800 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Saisie des Recettes
                        </h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase" style="width: 10%">Code</th>
                                    <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase" style="width: 22%">Nom</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold text-gray-700 uppercase" style="width: 12%">Prévision</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold text-emerald-700 uppercase" style="width: 12%">{{ $mois[0] }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold text-emerald-700 uppercase" style="width: 12%">{{ $mois[1] }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold text-emerald-700 uppercase" style="width: 12%">{{ $mois[2] }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold text-green-700 uppercase" style="width: 10%">Total</th>
                                    <th class="px-3 py-3 text-center text-xs font-bold text-blue-700 uppercase" style="width: 8%">%</th>
                                    <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase" style="width: 3%"></th>
                                </tr>
                            </thead>
                            <tbody id="tbody" class="bg-white divide-y divide-gray-200">
                                @foreach($recettes as $rec)
                                <tr class="hover:bg-emerald-50 transition duration-150">
                                    <td class="px-3 py-2">
                                        <input type="text" 
                                               class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-50 text-xs font-bold text-gray-700" 
                                               value="{{ $rec->code }}" 
                                               readonly>
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="text" 
                                               class="w-full px-2 py-1.5 border border-gray-300 rounded bg-gray-50 text-xs text-gray-900" 
                                               value="{{ $rec->nom }}" 
                                               readonly>
                                        <input type="hidden" name="lignes[]" value="{{ $rec->code }}|{{ $rec->nom }}|{{ $rec->prevision }}|{{ $rec->mois_1 }}|{{ $rec->mois_2 }}|{{ $rec->mois_3 }}">
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="number" 
                                               class="w-full px-2 py-1.5 border border-gray-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-right text-xs font-semibold prevision-input" 
                                               value="{{ $rec->prevision }}" 
                                               min="0" 
                                               step="0.01" 
                                               onchange="updateLigne(this)">
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="number" 
                                               class="w-full px-2 py-1.5 border border-emerald-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-right text-xs font-semibold mois-input bg-emerald-50" 
                                               value="{{ $rec->mois_1 }}" 
                                               min="0" 
                                               step="0.01" 
                                               onchange="updateLigne(this)">
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="number" 
                                               class="w-full px-2 py-1.5 border border-emerald-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-right text-xs font-semibold mois-input bg-emerald-50" 
                                               value="{{ $rec->mois_2 }}" 
                                               min="0" 
                                               step="0.01" 
                                               onchange="updateLigne(this)">
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="number" 
                                               class="w-full px-2 py-1.5 border border-emerald-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-right text-xs font-semibold mois-input bg-emerald-50" 
                                               value="{{ $rec->mois_3 }}" 
                                               min="0" 
                                               step="0.01" 
                                               onchange="updateLigne(this)">
                                    </td>
                                    <td class="px-3 py-2 text-right text-xs font-bold text-green-700 total-cell">
                                        {{ number_format($rec->totalRealise(), 0, ',', ' ') }}
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold pourcent-cell
                                            @if($rec->pourcentage() >= 100) bg-green-100 text-green-800
                                            @elseif($rec->pourcentage() >= 80) bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ number_format($rec->pourcentage(), 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <button type="button" 
                                                class="inline-flex items-center justify-center w-7 h-7 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition duration-150" 
                                                onclick="supprimerLigne(this)">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gradient-to-r from-emerald-100 to-green-100">
                                <tr>
                                    <td colspan="2" class="px-3 py-3 text-sm font-bold text-emerald-900">TOTAUX</td>
                                    <td class="px-3 py-3 text-right text-sm font-bold text-emerald-900"><span id="total-prevision">0</span></td>
                                    <td class="px-3 py-3 text-right text-sm font-bold text-emerald-900"><span id="total-mois1">0</span></td>
                                    <td class="px-3 py-3 text-right text-sm font-bold text-emerald-900"><span id="total-mois2">0</span></td>
                                    <td class="px-3 py-3 text-right text-sm font-bold text-emerald-900"><span id="total-mois3">0</span></td>
                                    <td class="px-3 py-3 text-right text-sm font-bold text-green-900"><span id="total-realise">0</span></td>
                                    <td class="px-3 py-3 text-center text-sm font-bold text-blue-900"><span id="total-pourcent">0%</span></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Boutons d'action --}}
                <div class="flex items-center justify-between space-x-4 bg-white rounded-xl shadow-lg p-6">
                    <a href="{{ route('trimestres.recettes.index') }}" 
                       class="inline-flex items-center px-6 py-3 border-2 border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-emerald-500 to-green-600 border border-transparent rounded-lg text-sm font-bold text-white hover:from-emerald-600 hover:to-green-700 focus:outline-none focus:ring-4 focus:ring-emerald-200 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        Enregistrer
                    </button>
                </div>

            </form>

        </div>
    </div>

    <script>
        function ajouterLigne() {
            const tbody = document.getElementById('tbody');
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-emerald-50 transition duration-150';
            tr.innerHTML = `
                <td class="px-3 py-2">
                    <input type="text" class="w-full px-2 py-1.5 border border-gray-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-xs font-bold code-input" placeholder="Code">
                </td>
                <td class="px-3 py-2">
                    <input type="text" class="w-full px-2 py-1.5 border border-gray-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-xs nom-input" placeholder="Nom">
                    <input type="hidden" name="lignes[]" value="">
                </td>
                <td class="px-3 py-2">
                    <input type="number" class="w-full px-2 py-1.5 border border-gray-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-right text-xs font-semibold prevision-input" value="0" min="0" step="0.01" onchange="updateLigne(this)">
                </td>
                <td class="px-3 py-2">
                    <input type="number" class="w-full px-2 py-1.5 border border-emerald-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-right text-xs font-semibold mois-input bg-emerald-50" value="0" min="0" step="0.01" onchange="updateLigne(this)">
                </td>
                <td class="px-3 py-2">
                    <input type="number" class="w-full px-2 py-1.5 border border-emerald-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-right text-xs font-semibold mois-input bg-emerald-50" value="0" min="0" step="0.01" onchange="updateLigne(this)">
                </td>
                <td class="px-3 py-2">
                    <input type="number" class="w-full px-2 py-1.5 border border-emerald-300 rounded focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-right text-xs font-semibold mois-input bg-emerald-50" value="0" min="0" step="0.01" onchange="updateLigne(this)">
                </td>
                <td class="px-3 py-2 text-right text-xs font-bold text-green-700 total-cell">0</td>
                <td class="px-3 py-2 text-center">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 pourcent-cell">0%</span>
                </td>
                <td class="px-3 py-2 text-center">
                    <button type="button" class="inline-flex items-center justify-center w-7 h-7 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition duration-150" onclick="supprimerLigne(this)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        }

        function updateLigne(input) {
            const tr = input.closest('tr');
            const code = tr.querySelector('.code-input')?.value || tr.querySelectorAll('input')[0].value;
            const nom = tr.querySelector('.nom-input')?.value || tr.querySelectorAll('input')[1].value;
            const prevision = parseFloat(tr.querySelector('.prevision-input').value) || 0;
            const moisInputs = tr.querySelectorAll('.mois-input');
            const mois1 = parseFloat(moisInputs[0].value) || 0;
            const mois2 = parseFloat(moisInputs[1].value) || 0;
            const mois3 = parseFloat(moisInputs[2].value) || 0;
            
            const total = mois1 + mois2 + mois3;
            const pourcent = prevision > 0 ? (total / prevision) * 100 : 0;
            
            tr.querySelector('.total-cell').textContent = total.toLocaleString('fr-FR');
            
            const pCell = tr.querySelector('.pourcent-cell');
            pCell.textContent = pourcent.toFixed(1) + '%';
            pCell.className = 'inline-flex items-center px-2 py-1 rounded-full text-xs font-bold pourcent-cell';
            // Pour les recettes: vert si >= 100%, jaune si >= 80%, rouge si < 80%
            if (pourcent >= 100) {
                pCell.classList.add('bg-green-100', 'text-green-800');
            } else if (pourcent >= 80) {
                pCell.classList.add('bg-yellow-100', 'text-yellow-800');
            } else {
                pCell.classList.add('bg-red-100', 'text-red-800');
            }
            
            const hidden = tr.querySelector('input[type="hidden"]');
            hidden.value = `${code}|${nom}|${prevision}|${mois1}|${mois2}|${mois3}`;
            
            calculerTotaux();
        }

        function supprimerLigne(btn) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette ligne ?')) {
                btn.closest('tr').remove();
                calculerTotaux();
            }
        }

        function calculerTotaux() {
            let totalPrevision = 0, totalMois1 = 0, totalMois2 = 0, totalMois3 = 0;
            
            document.querySelectorAll('#tbody tr').forEach(tr => {
                totalPrevision += parseFloat(tr.querySelector('.prevision-input').value) || 0;
                const moisInputs = tr.querySelectorAll('.mois-input');
                totalMois1 += parseFloat(moisInputs[0].value) || 0;
                totalMois2 += parseFloat(moisInputs[1].value) || 0;
                totalMois3 += parseFloat(moisInputs[2].value) || 0;
            });
            
            const totalRealise = totalMois1 + totalMois2 + totalMois3;
            const totalPourcent = totalPrevision > 0 ? (totalRealise / totalPrevision) * 100 : 0;
            
            document.getElementById('total-prevision').textContent = totalPrevision.toLocaleString('fr-FR');
            document.getElementById('total-mois1').textContent = totalMois1.toLocaleString('fr-FR');
            document.getElementById('total-mois2').textContent = totalMois2.toLocaleString('fr-FR');
            document.getElementById('total-mois3').textContent = totalMois3.toLocaleString('fr-FR');
            document.getElementById('total-realise').textContent = totalRealise.toLocaleString('fr-FR');
            document.getElementById('total-pourcent').textContent = totalPourcent.toFixed(1) + '%';
        }

        // Calcul initial
        document.addEventListener('DOMContentLoaded', function() {
            calculerTotaux();
        });
    </script>
</x-app-layout>
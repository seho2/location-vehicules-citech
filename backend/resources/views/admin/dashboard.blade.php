@extends('layouts.admin')

@section('title', 'Tableau de bord')

@php
    $heure = (int) date('G');
    $salutation = $heure < 12 ? 'Bonjour' : ($heure < 18 ? 'Bon après-midi' : 'Bonsoir');
    $prenomAdmin = auth()->user()->prenom ?: (auth()->user()->nom ?: 'Admin');
    $dateJour = ucfirst(now()->locale('fr')->translatedFormat('l j F Y'));
@endphp

@section('content')
    {{-- Banniere de bienvenue --}}
    <div class="reveal relative overflow-hidden rounded-3xl mb-7 p-7 sm:p-9 text-white shadow-[0_20px_50px_rgba(21,114,232,.35)]"
         style="background: linear-gradient(120deg, #1572e8 0%, #4a6cf7 45%, #6861ce 100%);">
        <span class="absolute -right-10 -top-16 w-64 h-64 rounded-full bg-white/10 animate-pulse pointer-events-none"></span>
        <span class="absolute right-24 -bottom-24 w-56 h-56 rounded-full bg-white/10 animate-pulse pointer-events-none" style="animation-delay: -1.5s;"></span>
        <span class="absolute -left-12 bottom-0 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></span>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <p class="text-white/75 text-sm font-semibold tracking-wide">{{ $dateJour }}</p>
                <h1 class="!text-white !text-3xl sm:!text-4xl !font-extrabold mt-1 mb-2">{{ $salutation }}, {{ $prenomAdmin }} 👋</h1>
                <p class="text-white/85 text-[15px] max-w-xl">
                    @if ($stats['demandes_en_attente'] > 0)
                        Vous avez <strong>{{ $stats['demandes_en_attente'] }}</strong> demande{{ $stats['demandes_en_attente'] > 1 ? 's' : '' }} en attente de traitement.
                    @else
                        Aucune demande en attente. Votre flotte est bien gérée.
                    @endif
                </p>
                <div class="flex flex-wrap gap-3 mt-6">
                    <a href="{{ route('admin.locations.index') }}"
                       class="inline-flex items-center gap-2 bg-white text-[#1572e8] font-bold text-sm px-5 py-3 rounded-xl shadow-lg hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                        <i class="fa-solid fa-file-signature"></i> Voir les demandes
                    </a>
                    <a href="{{ route('admin.vehicules.create') }}"
                       class="inline-flex items-center gap-2 bg-white/15 border border-white/30 text-white font-bold text-sm px-5 py-3 rounded-xl hover:bg-white/25 hover:-translate-y-1 transition-all duration-300">
                        <i class="fa-solid fa-plus"></i> Ajouter une voiture
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <div class="hidden sm:flex w-24 h-24 rounded-2xl bg-white/15 border border-white/25 backdrop-blur items-center justify-center text-4xl shadow-inner">
                    <i class="fa-solid fa-car-side animate-bounce" style="animation-duration: 2.4s;"></i>
                </div>
                <div class="bg-white/15 border border-white/25 backdrop-blur rounded-2xl px-5 py-4">
                    <div class="text-[11px] uppercase tracking-widest text-white/70 font-bold">Clients inscrits</div>
                    <div class="text-3xl font-extrabold" data-counter="{{ $stats['total_clients'] }}">0</div>
                    <div class="text-xs text-white/75 mt-0.5">{{ $stats['total_locations'] }} location{{ $stats['total_locations'] > 1 ? 's' : '' }} au total</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes de statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
        <div class="stat-card reveal" style="--glow: rgba(21,114,232,.12);">
            <div class="flex items-center gap-4">
                <span class="icon-bubble bubble-primary"><i class="fa-solid fa-car"></i></span>
                <div>
                    <div class="stat-label">Voitures au total</div>
                    <div class="stat-value" data-counter="{{ $stats['total_vehicules'] }}">0</div>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[12.5px] text-slate-500">
                <span><i class="fa-solid fa-circle text-[7px] text-[#31ce36] mr-1.5 align-middle"></i>{{ $stats['vehicules_disponibles'] }} disponible{{ $stats['vehicules_disponibles'] > 1 ? 's' : '' }}</span>
                <span>{{ $stats['vehicules_loues'] }} loué{{ $stats['vehicules_loues'] > 1 ? 's' : '' }}</span>
            </div>
        </div>

        <div class="stat-card reveal" style="--glow: rgba(49,206,54,.14);">
            <div class="flex items-center gap-4">
                <span class="icon-bubble bubble-success"><i class="fa-solid fa-circle-check"></i></span>
                <div>
                    <div class="stat-label">Voitures disponibles</div>
                    <div class="stat-value" data-counter="{{ $stats['vehicules_disponibles'] }}">0</div>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center justify-between text-[12.5px] text-slate-500 mb-1.5">
                    <span>Prêtes à louer</span>
                    <span class="font-bold text-slate-700">{{ $stats['total_vehicules'] > 0 ? round($stats['vehicules_disponibles'] / $stats['total_vehicules'] * 100) : 0 }}%</span>
                </div>
                <div class="progress"><span data-progress="{{ $stats['total_vehicules'] > 0 ? round($stats['vehicules_disponibles'] / $stats['total_vehicules'] * 100) : 0 }}"></span></div>
            </div>
        </div>

        <div class="stat-card reveal" style="--glow: rgba(255,173,70,.18);">
            <div class="flex items-center gap-4">
                <span class="icon-bubble bubble-warning"><i class="fa-solid fa-hourglass-half"></i></span>
                <div>
                    <div class="stat-label">Demandes en attente</div>
                    <div class="stat-value" data-counter="{{ $stats['demandes_en_attente'] }}">0</div>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[12.5px] text-slate-500">
                <span>À traiter rapidement</span>
                <a href="{{ route('admin.locations.index', ['statut' => 'en_attente']) }}" class="font-bold text-[#1572e8] hover:underline">Ouvrir <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
            </div>
        </div>

        <div class="stat-card reveal" style="--glow: rgba(104,97,206,.16);">
            <div class="flex items-center gap-4">
                <span class="icon-bubble bubble-secondary"><i class="fa-solid fa-key"></i></span>
                <div>
                    <div class="stat-label">Locations en cours</div>
                    <div class="stat-value" data-counter="{{ $stats['locations_en_cours'] }}">0</div>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center justify-between text-[12.5px] text-slate-500 mb-1.5">
                    <span>Taux d'occupation</span>
                    <span class="font-bold text-slate-700">{{ $stats['taux_occupation'] }}%</span>
                </div>
                <div class="progress"><span data-progress="{{ $stats['taux_occupation'] }}" style="background: linear-gradient(90deg,#6861ce,#9b8cff);"></span></div>
            </div>
        </div>
    </div>

    {{-- Graphiques --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-7">
        <div class="carte reveal xl:col-span-2 !mb-0">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-5">
                <div>
                    <h2 class="!text-[17px] !mb-0.5">Demandes par mois</h2>
                    <p class="text-[12.5px] text-slate-500 m-0">Évolution sur les 6 derniers mois</p>
                </div>
                <span class="inline-flex items-center gap-2 text-xs font-bold text-[#1572e8] bg-[#e8f1fe] px-3 py-1.5 rounded-full">
                    <i class="fa-solid fa-chart-column"></i> Activité
                </span>
            </div>
            <div class="relative" style="height: 280px;">
                <canvas id="chartMois"></canvas>
            </div>
        </div>

        <div class="carte reveal !mb-0">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-5">
                <div>
                    <h2 class="!text-[17px] !mb-0.5">Répartition des statuts</h2>
                    <p class="text-[12.5px] text-slate-500 m-0">Toutes les demandes</p>
                </div>
            </div>
            <div class="relative" style="height: 230px;">
                <canvas id="chartStatuts"></canvas>
            </div>
        </div>
    </div>

    {{-- Dernieres demandes + revenus --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <div class="carte reveal xl:col-span-2 !mb-0">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
                <div>
                    <h2 class="!text-[17px] !mb-0.5">Dernières demandes en attente</h2>
                    <p class="text-[12.5px] text-slate-500 m-0">Les 5 demandes les plus récentes</p>
                </div>
                <a href="{{ route('admin.locations.index') }}" class="text-[13px] font-bold text-[#1572e8] hover:underline">Tout voir <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
            </div>

            @if ($dernieresDemandes->isEmpty())
                <div class="flex flex-col items-center justify-center py-10 text-center">
                    <span class="w-16 h-16 rounded-full bg-[#e8f1fe] text-[#1572e8] grid place-items-center text-2xl mb-3">
                        <i class="fa-regular fa-face-smile"></i>
                    </span>
                    <p class="vide !p-0">Aucune demande en attente pour le moment.</p>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>Client</th>
                            <th>Voiture</th>
                            <th>Dates</th>
                            <th>Montant</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($dernieresDemandes as $location)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-9 h-9 rounded-full bg-[#eef2ff] text-[#6861ce] grid place-items-center text-xs font-extrabold shrink-0">
                                            {{ mb_strtoupper(mb_substr($location->user->prenom ?: $location->user->nom, 0, 1).mb_substr($location->user->nom ?: '', 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-slate-800">{{ $location->user->nom_complet }}</span>
                                    </div>
                                </td>
                                <td>{{ $location->vehicule->nom_complet }}</td>
                                <td class="whitespace-nowrap">{{ $location->date_debut->format('d/m/Y') }} <span class="text-slate-400">au</span> {{ $location->date_fin->format('d/m/Y') }}</td>
                                <td class="font-bold text-slate-800 whitespace-nowrap">{{ number_format((float) $location->montant_total, 0, ',', ' ') }} FCFA</td>
                                <td><a class="btn btn-petit" href="{{ route('admin.locations.show', $location) }}">Voir</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-5">
            <div class="reveal relative overflow-hidden rounded-[18px] p-6 text-white shadow-[0_16px_36px_rgba(49,206,54,.25)]"
                 style="background: linear-gradient(135deg, #1fa92b 0%, #31ce36 60%, #6fe27a 100%);">
                <span class="absolute -right-8 -bottom-10 w-40 h-40 rounded-full bg-white/10 pointer-events-none"></span>
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-11 h-11 rounded-full bg-white/20 grid place-items-center text-lg"><i class="fa-solid fa-sack-dollar"></i></span>
                    <div class="text-[12.5px] font-bold uppercase tracking-wider text-white/85">Revenus locatifs</div>
                </div>
                <div class="text-[32px] font-extrabold leading-tight" data-counter="{{ (int) $stats['revenus'] }}">0</div>
                <div class="text-sm text-white/85 mt-1">FCFA <span class="text-white/70">(demandes validées, en cours et terminées)</span></div>
            </div>

            <div class="carte reveal !mb-0 flex-1">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="!text-[17px] !mb-0">Nouveaux clients</h2>
                    <a href="{{ route('admin.clients.index') }}" class="text-[13px] font-bold text-[#1572e8] hover:underline">Tout voir</a>
                </div>
                @if ($derniersClients->isEmpty())
                    <p class="vide">Aucun client inscrit.</p>
                @else
                    <div class="flex flex-col gap-3">
                        @foreach ($derniersClients as $client)
                            <a href="{{ route('admin.clients.show', $client) }}"
                               class="flex items-center gap-3 p-2.5 -mx-1 rounded-xl hover:bg-[#f4f8ff] transition-colors duration-200 group">
                                <span class="w-10 h-10 rounded-full bg-gradient-to-br from-[#1572e8] to-[#6861ce] text-white grid place-items-center text-xs font-extrabold shrink-0">
                                    {{ mb_strtoupper(mb_substr($client->prenom ?: $client->nom, 0, 1).mb_substr($client->nom ?: '', 0, 1)) }}
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[13.5px] font-bold text-slate-800 truncate">{{ $client->nom_complet }}</span>
                                    <span class="block text-xs text-slate-500 truncate">{{ $client->email }}</span>
                                </span>
                                <span class="text-[11px] font-bold text-[#6861ce] bg-[#efedff] rounded-full px-2.5 py-1 whitespace-nowrap">{{ $client->locations_count }} loc.</span>
                                <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 group-hover:text-[#1572e8] group-hover:translate-x-1 transition-all"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') { return; }
            Chart.defaults.font.family = "'Public Sans', system-ui, sans-serif";
            Chart.defaults.color = '#7d8ba1';

            var canvasMois = document.getElementById('chartMois');
            if (canvasMois) {
                var ctx = canvasMois.getContext('2d');
                var degrade = ctx.createLinearGradient(0, 0, 0, 280);
                degrade.addColorStop(0, 'rgba(21, 114, 232, .85)');
                degrade.addColorStop(1, 'rgba(104, 97, 206, .35)');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($chartMois['labels']),
                        datasets: [{
                            label: 'Demandes',
                            data: @json($chartMois['valeurs']),
                            backgroundColor: degrade,
                            hoverBackgroundColor: '#1572e8',
                            borderRadius: 10,
                            borderSkipped: false,
                            maxBarThickness: 46
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 1200, easing: 'easeOutQuart' },
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, border: { display: false }, ticks: { font: { weight: '600' } } },
                            y: { beginAtZero: true, ticks: { precision: 0, stepSize: 1 }, grid: { color: '#eef1f7' }, border: { display: false } }
                        }
                    }
                });
            }

            var canvasStatuts = document.getElementById('chartStatuts');
            if (canvasStatuts) {
                new Chart(canvasStatuts.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: @json($chartStatuts['labels']),
                        datasets: [{
                            data: @json($chartStatuts['valeurs']),
                            backgroundColor: ['#ffad46', '#31ce36', '#f25961', '#48abf7', '#9aa8bd', '#c4b5fd'],
                            borderWidth: 3,
                            borderColor: '#ffffff',
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '64%',
                        animation: { animateRotate: true, duration: 1300 },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, pointStyle: 'circle', padding: 14, font: { size: 12, weight: '600' } }
                            }
                        }
                    }
                });
            }
        })();
    </script>
@endpush

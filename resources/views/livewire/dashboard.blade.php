<div>
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
            <p class="text-muted">Bienvenue, {{ auth()->user()->name }}</p>
        </div>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row g-3 mb-4">
        <!-- Total Factures -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Factures</p>
                            <h3 class="mb-0">{{ $stats['total_factures'] }}</h3>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-file-earmark-text" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total HT -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total HT</p>
                            <h3 class="mb-0">{{ number_format($stats['total_ht'], 2) }} DH</h3>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-cash-stack" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total TTC -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total TTC</p>
                            <h3 class="mb-0">{{ number_format($stats['total_ttc'], 2) }} DH</h3>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-wallet2" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Factures ce mois -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Ce mois</p>
                            <h3 class="mb-0">{{ $stats['factures_mois'] }}</h3>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-calendar-month" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations Client Sage -->
    @if(auth()->user()->isClient() && auth()->user()->sageClient)
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-building"></i> Informations Société</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Raison sociale :</strong> {{ auth()->user()->sageClient->CT_Intitule }}</p>
                                <p><strong>Adresse :</strong> {{ auth()->user()->sageClient->CT_Adresse }}</p>
                                <p><strong>Code postal :</strong> {{ auth()->user()->sageClient->CT_CodePostal }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Ville :</strong> {{ auth()->user()->sageClient->CT_Ville }}</p>
                                <p><strong>Email :</strong> {{ auth()->user()->sageClient->CT_Email }}</p>
                                <p><strong>Téléphone :</strong> {{ auth()->user()->sageClient->CT_Telephone }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Dernières factures -->
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Dernières Factures</h5>
                    <a href="{{ route('factures.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tout <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($recentFactures->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>N° Facture</th>
                                        @if(auth()->user()->isAdmin())
                                            <th>Client</th>
                                        @endif
                                        <th>Date</th>
                                        <th>Montant HT</th>
                                        <th>Montant TTC</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentFactures as $facture)
                                        <tr>
                                            <td><strong>{{ $facture->DO_Piece }}</strong></td>
                                            @if(auth()->user()->isAdmin())
                                                <td>{{ $facture->client->CT_Intitule ?? 'N/A' }}</td>
                                            @endif
                                            <td>{{ $facture->DO_Date->format('d/m/Y') }}</td>
                                            <td>{{ number_format($facture->DO_TotalHT, 2) }} DH</td>
                                            <td><strong>{{ number_format($facture->DO_TotalTTC, 2) }} DH</strong></td>
                                            <td>
                                                <a href="{{ route('factures.show', $facture->DO_Piece) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> Voir
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">Aucune facture disponible</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

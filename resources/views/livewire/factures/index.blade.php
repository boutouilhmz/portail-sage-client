<div>
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-file-earmark-text"></i> Mes Factures</h2>
            <p class="text-muted">Consultez et téléchargez vos factures</p>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input 
                            type="text" 
                            class="form-control" 
                            placeholder="Rechercher par N° facture ou référence..."
                            wire:model.live="search"
                        >
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="perPage">
                        <option value="10">10 par page</option>
                        <option value="25">25 par page</option>
                        <option value="50">50 par page</option>
                        <option value="100">100 par page</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des factures -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($factures->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>N° Facture</th>
                                @if(auth()->user()->isAdmin())
                                    <th>Client</th>
                                @endif
                                <th>Date</th>
                                <th>Référence</th>
                                <th class="text-end">Montant HT</th>
                                <th class="text-end">Montant TTC</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($factures as $facture)
                                <tr>
                                    <td><strong>{{ $facture->DO_Piece }}</strong></td>
                                    @if(auth()->user()->isAdmin())
                                        <td>{{ $facture->client->CT_Intitule ?? 'N/A' }}</td>
                                    @endif
                                    <td>{{ $facture->DO_Date->format('d/m/Y') }}</td>
                                    <td>{{ $facture->DO_Ref }}</td>
                                    <td class="text-end">{{ number_format($facture->DO_TotalHT, 2) }} DH</td>
                                    <td class="text-end"><strong>{{ number_format($facture->DO_TotalTTC, 2) }} DH</strong></td>
                                    <td class="text-center">
                                        <a href="{{ route('factures.show', $facture->DO_Piece) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Voir
                                        </a>
                                        <a href="#" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-file-pdf"></i> PDF
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white">
                    {{ $factures->links() }}
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                    <p class="mt-2">Aucune facture trouvée</p>
                </div>
            @endif
        </div>
    </div>
</div>

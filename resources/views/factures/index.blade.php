@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Factures</h4>

    <!-- Recherche -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste -->
    <div class="card">
        <div class="card-body">
            @if($factures->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>N° Facture</th>
                        @if(auth()->user()->isAdmin())
                        <th>Client</th>
                        @endif
                        <th>Date</th>
                        <th>Référence</th>
                        <th>Montant TTC</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($factures as $facture)
                    <tr>
                        <td>{{ $facture->DO_Piece }}</td>
                        @if(auth()->user()->isAdmin())
                        <td>{{ $facture->client->CT_Intitule ?? 'N/A' }}</td>
                        @endif
                        <td>{{ $facture->DO_Date->format('d/m/Y') }}</td>
                        <td>{{ $facture->DO_Ref }}</td>
                        <td>{{ number_format($facture->DO_TotalTTC, 2) }} DH</td>
                        <td>
                            <a href="{{ route('factures.show', $facture->DO_Piece) }}" class="btn btn-sm btn-primary">Voir</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $factures->links() }}
            @else
            <p class="text-center">Aucune facture trouvée</p>
            @endif
        </div>
    </div>
</div>
@endsection

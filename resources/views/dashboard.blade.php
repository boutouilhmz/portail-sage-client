@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Dashboard</h4>

    <!-- Stats simples -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Factures</h6>
                    <h2>{{ $stats['total_factures'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total HT</h6>
                    <h2>{{ number_format($stats['total_ht'], 2) }} DH</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total TTC</h6>
                    <h2>{{ number_format($stats['total_ttc'], 2) }} DH</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Ce mois</h6>
                    <h2>{{ $stats['factures_mois'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Info client Sage -->
    @if(auth()->user()->isClient() && auth()->user()->sageClient)
    <div class="card mb-4">
        <div class="card-header">
            <h5>Informations Société</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Raison sociale:</strong> {{ auth()->user()->sageClient->CT_Intitule }}</p>
                    <p><strong>Adresse:</strong> {{ auth()->user()->sageClient->CT_Adresse }}</p>
                    <p><strong>Ville:</strong> {{ auth()->user()->sageClient->CT_Ville }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Email:</strong> {{ auth()->user()->sageClient->CT_Email }}</p>
                    <p><strong>Téléphone:</strong> {{ auth()->user()->sageClient->CT_Telephone }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Dernières factures -->
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5>Dernières Factures</h5>
            <a href="{{ route('factures.index') }}" class="btn btn-sm btn-primary">Voir tout</a>
        </div>
        <div class="card-body">
            @if($recentFactures->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>N° Facture</th>
                        @if(auth()->user()->isAdmin())
                        <th>Client</th>
                        @endif
                        <th>Date</th>
                        <th>Montant TTC</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentFactures as $facture)
                    <tr>
                        <td>{{ $facture->DO_Piece }}</td>
                        @if(auth()->user()->isAdmin())
                        <td>{{ $facture->client->CT_Intitule ?? 'N/A' }}</td>
                        @endif
                        <td>{{ $facture->DO_Date->format('d/m/Y') }}</td>
                        <td>{{ number_format($facture->DO_TotalTTC, 2) }} DH</td>
                        <td>
                            <a href="{{ route('factures.show', $facture->DO_Piece) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="text-center text-muted">Aucune facture disponible</p>
            @endif
        </div>
    </div>
</div>
@endsection
